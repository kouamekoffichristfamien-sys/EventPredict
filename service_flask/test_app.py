"""Tests du service : python -m unittest test_app -v"""
import unittest

from app import app

VALIDE = {"type": "concert", "ville": "Abidjan", "date": "2026-12-20",
          "capacite": 500, "prix_moyen_fcfa": 5000, "artiste_populaire": 1, "jours_promo": 14}


class TestService(unittest.TestCase):
    def setUp(self):
        self.client = app.test_client()

    def post(self, **modif):
        charge = {**VALIDE, **modif}
        for k in [k for k, v in charge.items() if v == "__absent__"]:
            del charge[k]
        return self.client.post("/predict", json=charge)

    def test_health(self):
        r = self.client.get("/health")
        self.assertEqual(r.status_code, 200)
        self.assertEqual(r.get_json()["statut"], "ok")
        self.assertIn("concert", r.get_json()["types_connus"])

    def test_contrat_laravel(self):
        r = self.post()
        self.assertEqual(r.status_code, 200)
        j = r.get_json()
        self.assertEqual(set(j) & {"prediction", "modele", "version"}, {"prediction", "modele", "version"})
        self.assertIsInstance(j["prediction"], float)
        self.assertEqual(round(j["prediction"]), 351)  # même résultat que le notebook

    def test_coherence_metier(self):
        fort = self.post(artiste_populaire=1, jours_promo=55, prix_moyen_fcfa=2000).get_json()["prediction"]
        faible = self.post(artiste_populaire=0, jours_promo=3, prix_moyen_fcfa=50000).get_json()["prediction"]
        self.assertGreater(fort, faible)

    def test_casse_et_espaces_ignores(self):
        a = self.post().get_json()["prediction"]
        b = self.post(type=" CONCERT ", ville="abidjan").get_json()
        self.assertAlmostEqual(a, b["prediction"])
        self.assertNotIn("avertissements", b)

    def test_modalite_inconnue_avertissement(self):
        r = self.post(ville="Korhogo")
        self.assertEqual(r.status_code, 200)
        self.assertIn("avertissements", r.get_json())

    def test_champ_manquant(self):
        r = self.post(capacite="__absent__")
        self.assertEqual(r.status_code, 422)
        self.assertIn("capacite", r.get_json()["details"])

    def test_valeurs_invalides(self):
        for modif, champ in [
            ({"capacite": 0}, "capacite"), ({"capacite": -5}, "capacite"), ({"capacite": 10.5}, "capacite"),
            ({"capacite": "abc"}, "capacite"), ({"prix_moyen_fcfa": 0}, "prix_moyen_fcfa"),
            ({"jours_promo": -1}, "jours_promo"), ({"artiste_populaire": 2}, "artiste_populaire"),
            ({"date": "20/12/2026"}, "date"), ({"type": "  "}, "type"), ({"capacite": True}, "capacite"),
        ]:
            with self.subTest(modif=modif):
                r = self.post(**modif)
                self.assertEqual(r.status_code, 422)
                self.assertIn(champ, r.get_json()["details"])

    def test_json_invalide(self):
        r = self.client.post("/predict", data="pas du json", content_type="application/json")
        self.assertEqual(r.status_code, 400)

    def test_corps_non_objet(self):
        r = self.client.post("/predict", json=[1, 2, 3])
        self.assertEqual(r.status_code, 422)

    def test_get_interdit(self):
        self.assertEqual(self.client.get("/predict").status_code, 405)


if __name__ == "__main__":
    unittest.main()
