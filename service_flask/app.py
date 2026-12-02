"""
Service Flask EventPredict : prédiction du nombre de billets vendus.

Appelé uniquement par le backend Laravel (HTTP/JSON). Il charge le modèle
sauvegardé par le notebook (modele_billetterie.joblib) ; aucun entraînement
n'a lieu ici.

    POST /predict   -> {"prediction": <valeur brute>, "modele": "...", "version": "..."}
    GET  /health    -> état du service et du modèle
"""
import datetime as dt
import os
from pathlib import Path

import joblib
import pandas as pd
from flask import Flask, jsonify, request

CHEMIN_MODELE = Path(os.environ.get("MODELE_PATH", Path(__file__).with_name("modele_billetterie.joblib")))

app = Flask(__name__)
app.json.ensure_ascii = False  # accents lisibles dans les réponses JSON

if not CHEMIN_MODELE.exists():
    raise SystemExit(
        f"Modèle introuvable : {CHEMIN_MODELE}\n"
        "Copiez modele_billetterie.joblib (généré par le notebook) à côté de app.py "
        "ou définissez la variable d'environnement MODELE_PATH."
    )

try:
    PAQUET = joblib.load(CHEMIN_MODELE)
except Exception as e:  # fichier créé avec une autre version de scikit-learn, corrompu...
    raise SystemExit(
        f"Impossible de charger le modèle ({type(e).__name__} : {e}).\n"
        "Cause probable : version de scikit-learn différente de celle qui a créé le fichier.\n"
        "Solution : lancez  python entrainer_modele.py  avec ce même Python, puis relancez le service."
    )

PIPELINE = PAQUET["pipeline"]
VARIABLES = PAQUET["variables"]
CIBLE = PAQUET["cible"]  # "taux" (prédiction = taux x capacité) ou "direct"

# Correspondance insensible à la casse avec les modalités connues du modèle.
TYPES = {t.lower(): t for t in PAQUET["types_connus"]}
VILLES = {v.lower(): v for v in PAQUET["villes_connues"]}

CHAMPS_REQUIS = ["type", "ville", "date", "capacite", "prix_moyen_fcfa", "artiste_populaire", "jours_promo"]


class ErreurValidation(Exception):
    def __init__(self, details: dict):
        self.details = details


def _nombre(valeur, nom, erreurs, *, entier=False, minimum=None, strictement_positif=False):
    """Convertit en nombre ; refuse booléens, chaînes vides et valeurs non finies."""
    if isinstance(valeur, bool) or valeur is None or (isinstance(valeur, str) and not valeur.strip()):
        erreurs[nom] = "doit être un nombre"
        return None
    try:
        x = float(valeur)
    except (TypeError, ValueError):
        erreurs[nom] = "doit être un nombre"
        return None
    if x != x or x in (float("inf"), float("-inf")):
        erreurs[nom] = "doit être un nombre fini"
        return None
    if entier:
        if x != int(x):
            erreurs[nom] = "doit être un entier"
            return None
        x = int(x)
    if strictement_positif and x <= 0:
        erreurs[nom] = "doit être strictement positif"
        return None
    if minimum is not None and x < minimum:
        erreurs[nom] = f"doit être supérieur ou égal à {minimum}"
        return None
    return x


def valider(charge) -> tuple[dict, list]:
    """Valide et normalise le JSON reçu. Retourne (valeurs propres, avertissements)."""
    if not isinstance(charge, dict):
        raise ErreurValidation({"corps": "un objet JSON est attendu"})

    erreurs, avertissements = {}, []

    for champ in CHAMPS_REQUIS:
        if champ not in charge or charge[champ] is None:
            erreurs[champ] = "champ obligatoire"
    if erreurs:
        raise ErreurValidation(erreurs)

    type_evt = str(charge["type"]).strip()
    ville = str(charge["ville"]).strip()
    if not type_evt:
        erreurs["type"] = "ne doit pas être vide"
    if not ville:
        erreurs["ville"] = "ne doit pas être vide"

    # Date ISO (AAAA-MM-JJ, éventuellement suivie d'une heure).
    date = None
    try:
        date = dt.datetime.fromisoformat(str(charge["date"]).strip()[:19]).date()
    except ValueError:
        erreurs["date"] = "format attendu AAAA-MM-JJ"

    capacite = _nombre(charge["capacite"], "capacite", erreurs, entier=True, strictement_positif=True)
    prix = _nombre(charge["prix_moyen_fcfa"], "prix_moyen_fcfa", erreurs, strictement_positif=True)
    promo = _nombre(charge["jours_promo"], "jours_promo", erreurs, entier=True, minimum=0)

    artiste = charge["artiste_populaire"]
    if isinstance(artiste, bool):
        artiste = int(artiste)
    elif artiste in (0, 1, "0", "1"):
        artiste = int(artiste)
    else:
        erreurs["artiste_populaire"] = "doit valoir 0 ou 1"

    if erreurs:
        raise ErreurValidation(erreurs)

    # Modalités inconnues : acceptées (le modèle les ignore) mais signalées.
    if type_evt.lower() in TYPES:
        type_evt = TYPES[type_evt.lower()]
    else:
        avertissements.append(f"type « {type_evt} » inconnu du modèle : précision réduite")
    if ville.lower() in VILLES:
        ville = VILLES[ville.lower()]
    else:
        avertissements.append(f"ville « {ville} » inconnue du modèle : précision réduite")

    return {
        "type": type_evt, "ville": ville, "date": date, "capacite": capacite,
        "prix_moyen_fcfa": prix, "artiste_populaire": artiste, "jours_promo": promo,
    }, avertissements


def predire(valeurs: dict) -> float:
    """Valeur BRUTE (nombre de billets). L'arrondi et le bornage sont faits par Laravel."""
    date = pd.Timestamp(valeurs["date"])
    ligne = pd.DataFrame([{
        **valeurs,
        "mois": date.month,
        "jour_semaine": date.dayofweek,
        "week_end": int(date.dayofweek >= 5),
    }])
    brut = float(PIPELINE.predict(ligne[VARIABLES])[0])
    if CIBLE == "taux":
        brut *= valeurs["capacite"]
    return brut


@app.post("/predict")
def route_predict():
    charge = request.get_json(silent=True)
    if charge is None:
        return jsonify(erreur="Corps JSON invalide ou absent.", details={"corps": "JSON attendu"}), 400

    try:
        valeurs, avertissements = valider(charge)
    except ErreurValidation as e:
        return jsonify(erreur="Données invalides.", details=e.details), 422

    reponse = {
        "prediction": predire(valeurs),
        "modele": PAQUET["modele"],
        "version": PAQUET["version"],
    }
    if avertissements:
        reponse["avertissements"] = avertissements
    return jsonify(reponse)


@app.get("/health")
def route_health():
    return jsonify(
        statut="ok",
        modele=PAQUET["modele"],
        version=PAQUET["version"],
        metriques_test=PAQUET["metriques_test"],
        date_entrainement=PAQUET["date_entrainement"],
        version_sklearn_modele=PAQUET.get("version_sklearn"),
        types_connus=PAQUET["types_connus"],
        villes_connues=PAQUET["villes_connues"],
    )


@app.errorhandler(404)
def non_trouve(_):
    return jsonify(erreur="Route inconnue."), 404


@app.errorhandler(405)
def methode_interdite(_):
    return jsonify(erreur="Méthode non autorisée."), 405


@app.errorhandler(500)
def erreur_interne(_):
    return jsonify(erreur="Erreur interne du service de prédiction."), 500


if __name__ == "__main__":
    # 127.0.0.1 : le service n'est joignable que depuis la machine (Laravel l'appelle en local).
    app.run(host=os.environ.get("FLASK_HOST", "127.0.0.1"), port=int(os.environ.get("FLASK_PORT", 5000)))
