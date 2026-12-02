# Service Flask EventPredict (prédiction des billets vendus)

Contenu du dossier :

| Fichier | Rôle |
|---|---|
| `app.py` | service Flask (`POST /predict`, `GET /health`) |
| `modele_billetterie.joblib` | modèle sauvegardé (pipeline complet + métadonnées) |
| `metriques_modele.json` | performances du modèle retenu et comparaison |
| `entrainer_modele.py` | réentraîne le modèle **sans Jupyter** (mêmes règles que le notebook) |
| `EventPredict_modele_IA.ipynb` | notebook d'exploration, d'entraînement et de test |
| `49_culture_billetterie.csv` | données d'entraînement et de test |
| `test_app.py` | 10 tests du service |

## 1. Choisir le Python à utiliser

Le plus simple et le plus sûr : **le Python de ton Jupyter** (il contient déjà pandas, scikit-learn et joblib,
et c'est lui qui a entraîné le modèle). Pour le connaître, dans une cellule du notebook :

```python
import sys; print(sys.executable)
```

Dans les commandes ci-dessous, remplace `python` par ce chemin entre guillemets
(ex. `"C:\Users\LENOVO\anaconda3\python.exe"`).

Il faut seulement ajouter Flask s'il manque : `python -m pip install flask`
(connexion Internet nécessaire). Pour un environnement neuf : `python -m pip install -r requirements.txt`.

## 2. Régénérer le modèle avec TON scikit-learn (recommandé, une fois)

```bash
python entrainer_modele.py
```

Il réécrit `modele_billetterie.joblib` et `metriques_modele.json`. Résultat attendu :
modèle retenu **Régression linéaire (taux)**, MAE ≈ 835 billets, R² ≈ 0,931.
(Relancer le notebook dans ce dossier fait la même chose.)

## 3. Tester puis lancer

```bash
python -m unittest test_app -v     # 10 tests
python app.py                      # http://127.0.0.1:5000
```

Test d'appel :

```bash
curl -X POST http://127.0.0.1:5000/predict -H "Content-Type: application/json" -d "{\"type\":\"concert\",\"ville\":\"Abidjan\",\"date\":\"2026-12-20\",\"capacite\":500,\"prix_moyen_fcfa\":5000,\"artiste_populaire\":1,\"jours_promo\":14}"
```

Réponse attendue (valeur brute) : `{"modele":"regression_lineaire_taux","prediction":350.95...,"version":"1.0"}`

Variables facultatives : `MODELE_PATH`, `FLASK_HOST` (défaut `127.0.0.1`), `FLASK_PORT` (défaut `5000`).
Le service n'écoute qu'en local : seul Laravel, sur la même machine, doit l'appeler.

## Contrat avec Laravel

`POST /predict` — corps JSON :

| Champ | Règle |
|---|---|
| `type` | texte (casse/espaces ignorés) ; connus : concert, conférence, festival, match, spectacle humour |
| `ville` | texte ; connues : Abidjan, Bouaké, Daloa, San-Pédro, Yamoussoukro |
| `date` | `AAAA-MM-JJ` |
| `capacite` | entier > 0 |
| `prix_moyen_fcfa` | nombre > 0 |
| `artiste_populaire` | 0 ou 1 |
| `jours_promo` | entier ≥ 0 |

Réponse 200 : `{"prediction": 350.95, "modele": "regression_lineaire_taux", "version": "1.0"}`

- `prediction` est la valeur **brute** ; Laravel l'arrondit, la borne entre 0 et la capacité et garde la valeur brute.
- `type` ou `ville` inconnus : la prédiction est faite, avec un champ `"avertissements": [...]` en plus.
- Erreurs : **400** (JSON invalide), **422** (`{"erreur": "...", "details": {"champ": "raison"}}`), 404/405/500 en JSON.
- `GET /health` : état, métriques, version de scikit-learn du modèle, types et villes connus.

## Côté Laravel

`.env` : `FLASK_URL=http://127.0.0.1:5000`. Test rapide dans `php artisan tinker` :

```php
$e = App\Models\Evenement::first();
app(App\Services\PredictionService::class)->estimer($e);
```

## Dépannage

- **« Impossible de charger le modèle »** : version de scikit-learn différente → `python entrainer_modele.py`.
- **`pip` : Connection timed out / Failed to resolve** : problème de connexion ; réessayer sur un autre réseau
  ou utiliser le Python de Jupyter qui a déjà presque tout.
- **Laravel : « service injoignable »** : `python app.py` doit tourner et `FLASK_URL` doit correspondre au port.
