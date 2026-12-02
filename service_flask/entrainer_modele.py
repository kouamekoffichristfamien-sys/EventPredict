"""
Réentraîne le modèle EventPredict SANS ouvrir Jupyter et écrit :
    modele_billetterie.joblib   (utilisé par app.py)
    metriques_modele.json

Même démarche que le notebook EventPredict_modele_IA.ipynb :
séparation chronologique 80/20, 4 candidats (régression linéaire / Random Forest,
cible directe / taux de remplissage), choix par la MAE de test, puis
réentraînement du modèle retenu sur toutes les données.

À lancer avec le Python qui exécutera app.py (même version de scikit-learn) :
    python entrainer_modele.py
"""
import datetime as dt
import json
from pathlib import Path

import joblib
import numpy as np
import pandas as pd
import sklearn
from sklearn.base import clone
from sklearn.compose import ColumnTransformer
from sklearn.ensemble import RandomForestRegressor
from sklearn.linear_model import LinearRegression
from sklearn.metrics import mean_absolute_error, mean_squared_error, r2_score
from sklearn.model_selection import TimeSeriesSplit
from sklearn.pipeline import Pipeline
from sklearn.preprocessing import OneHotEncoder

DOSSIER = Path(__file__).resolve().parent
FICHIER_CSV = DOSSIER / "49_culture_billetterie.csv"
FICHIER_MODELE = DOSSIER / "modele_billetterie.joblib"
FICHIER_METRIQUES = DOSSIER / "metriques_modele.json"
SEED = 42

CAT = ["type", "ville"]
NUM = ["capacite", "prix_moyen_fcfa", "artiste_populaire", "jours_promo", "mois", "jour_semaine", "week_end"]
FEATURES = CAT + NUM

CANDIDATS = {
    "Régression linéaire (directe)": ("direct", LinearRegression()),
    "Random Forest (directe)": ("direct", RandomForestRegressor(n_estimators=300, min_samples_leaf=3, random_state=SEED, n_jobs=-1)),
    "Régression linéaire (taux)": ("taux", LinearRegression()),
    "Random Forest (taux)": ("taux", RandomForestRegressor(n_estimators=300, min_samples_leaf=3, random_state=SEED, n_jobs=-1)),
}
NOMS_COURTS = {
    "Régression linéaire (directe)": "regression_lineaire_directe",
    "Random Forest (directe)": "random_forest_directe",
    "Régression linéaire (taux)": "regression_lineaire_taux",
    "Random Forest (taux)": "random_forest_taux",
}


def ajouter_variables_date(d):
    d = d.copy()
    d["date"] = pd.to_datetime(d["date"])
    d["mois"] = d["date"].dt.month
    d["jour_semaine"] = d["date"].dt.dayofweek
    d["week_end"] = (d["jour_semaine"] >= 5).astype(int)
    return d


def construire_pipeline(modele):
    preparation = ColumnTransformer([
        ("cat", OneHotEncoder(handle_unknown="ignore"), CAT),
        ("num", "passthrough", NUM),
    ])
    return Pipeline([("preparation", preparation), ("modele", modele)])


def entrainer_et_predire(cible, modele, apprentissage, validation):
    y = apprentissage["billets_vendus"] / apprentissage["capacite"] if cible == "taux" else apprentissage["billets_vendus"]
    pipe = construire_pipeline(clone(modele)).fit(apprentissage[FEATURES], y)
    brut = pipe.predict(validation[FEATURES])
    if cible == "taux":
        brut = brut * validation["capacite"].to_numpy()
    return pipe, brut


def borner(valeurs, capacite):
    return np.clip(np.round(valeurs), 0, capacite)


def main():
    if not FICHIER_CSV.exists():
        raise SystemExit(f"Fichier de données introuvable : {FICHIER_CSV}")

    df = pd.read_csv(FICHIER_CSV, encoding="utf-8-sig", parse_dates=["date"])
    df = ajouter_variables_date(df).sort_values("date").reset_index(drop=True)

    n_train = int(len(df) * 0.8)
    while n_train < len(df) and df.loc[n_train - 1, "date"] == df.loc[n_train, "date"]:
        n_train += 1
    train, test = df.iloc[:n_train].copy(), df.iloc[n_train:].copy()
    assert train["date"].max() < test["date"].min(), "fuite temporelle"

    print(f"Entraînement : {len(train)} événements | Test : {len(test)} événements")
    print(f"scikit-learn {sklearn.__version__}, pandas {pd.__version__}\n")

    resultats = {}
    for nom, (cible, modele) in CANDIDATS.items():
        _, brut = entrainer_et_predire(cible, modele, train, test)
        reel = test["billets_vendus"]
        resultats[nom] = {
            "MAE": mean_absolute_error(reel, brut),
            "RMSE": mean_squared_error(reel, brut) ** 0.5,
            "R²": r2_score(reel, brut),
            "MAE (valeur affichée)": mean_absolute_error(reel, borner(brut, test["capacite"])),
        }
        print(f"{nom:34s} MAE={resultats[nom]['MAE']:8.1f}  RMSE={resultats[nom]['RMSE']:8.1f}  R²={resultats[nom]['R²']:.3f}")

    # Validation croisée chronologique (confirmation du classement)
    cv = {}
    for nom, (cible, modele) in CANDIDATS.items():
        maes = []
        for i_app, i_val in TimeSeriesSplit(n_splits=5).split(df):
            _, brut = entrainer_et_predire(cible, modele, df.iloc[i_app], df.iloc[i_val])
            maes.append(mean_absolute_error(df.iloc[i_val]["billets_vendus"], brut))
        cv[nom] = {"MAE moyenne": float(np.mean(maes)), "écart-type": float(np.std(maes))}

    meilleur = min(resultats, key=lambda n: resultats[n]["MAE"])
    cible, modele = CANDIDATS[meilleur]
    print(f"\nModèle retenu : {meilleur}")

    # Réentraînement sur toutes les données avant sauvegarde
    pipeline_final, _ = entrainer_et_predire(cible, modele, df, df.head(1))
    metriques_test = {k: float(v) for k, v in resultats[meilleur].items()}

    paquet = {
        "pipeline": pipeline_final,
        "cible": cible,
        "modele": NOMS_COURTS[meilleur],
        "version": "1.0",
        "variables": FEATURES,
        "types_connus": sorted(df["type"].unique().tolist()),
        "villes_connues": sorted(df["ville"].unique().tolist()),
        "metriques_test": metriques_test,
        "date_entrainement": dt.datetime.now().isoformat(timespec="seconds"),
        "version_sklearn": sklearn.__version__,
    }
    joblib.dump(paquet, FICHIER_MODELE)

    rapport = {
        "modele": paquet["modele"], "version": paquet["version"], "cible_apprise": cible,
        "nb_evenements_total": int(len(df)),
        "nb_evenements_entrainement_evaluation": int(len(train)),
        "nb_evenements_test": int(len(test)),
        "periode_test": [str(test["date"].min().date()), str(test["date"].max().date())],
        "metriques_test": metriques_test,
        "comparaison_test": {k: {m: round(float(x), 4) for m, x in v.items()} for k, v in resultats.items()},
        "validation_croisee_mae": {k: {m: round(x, 2) for m, x in v.items()} for k, v in cv.items()},
        "version_sklearn": sklearn.__version__,
        "date_entrainement": paquet["date_entrainement"],
    }
    FICHIER_METRIQUES.write_text(json.dumps(rapport, ensure_ascii=False, indent=2), encoding="utf-8")

    print(f"\nMAE test = {metriques_test['MAE']:.0f} billets | R² = {metriques_test['R²']:.3f}")
    print(f"Fichiers écrits : {FICHIER_MODELE.name}, {FICHIER_METRIQUES.name}")


if __name__ == "__main__":
    main()
