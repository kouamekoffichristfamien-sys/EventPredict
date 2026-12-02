<?php

namespace App\Services;

use App\Models\Evenement;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;

/**
 * Client du service Python/Flask (cahier des charges §5.3).
 * Seul le backend Laravel appelle ce service, en HTTP/JSON.
 *
 * Valeurs par défaut documentées lorsqu'une donnée est inconnue :
 *  - prix_moyen_fcfa : moyenne des prix des catégories de billets ;
 *  - jours_promo     : 0 ;
 *  - artiste_populaire : 0 (faux).
 */
class PredictionService
{
    /**
     * Demande une estimation au service Flask.
     *
     * @return array{nombre_estime:int, valeur_brute:float, modele:string, version:?string,
     *               capacite:int, prix_moyen:float, jours_promo:int}
     */
    public function estimer(Evenement $evenement): array
    {
        $prixMoyen = $evenement->prix_moyen_fcfa !== null
            ? (float) $evenement->prix_moyen_fcfa
            : (float) $evenement->categoriesBillets()->avg('prix');

        if ($prixMoyen <= 0) {
            throw ValidationException::withMessages([
                'id_evenement' => 'Renseignez le prix moyen de l’événement ou créez au moins une catégorie de billets payante.',
            ]);
        }

        $joursPromo = (int) ($evenement->jours_promo ?? 0);

        $charge = [
            'type' => $evenement->type_evenement,
            'ville' => $evenement->ville,
            'date' => $evenement->date_debut->format('Y-m-d'),
            'capacite' => (int) $evenement->capacite,
            'prix_moyen_fcfa' => $prixMoyen,
            'artiste_populaire' => $evenement->artiste_populaire ? 1 : 0,
            'jours_promo' => $joursPromo,
        ];

        try {
            $reponse = Http::acceptJson()
                ->timeout((int) config('services.flask.timeout', 10))
                ->post(rtrim(config('services.flask.url'), '/') . '/predict', $charge);
        } catch (\Throwable $e) {
            throw ValidationException::withMessages([
                'id_evenement' => 'Le service de prédiction est injoignable. Vérifiez que le service Flask est démarré.',
            ]);
        }

        if (!$reponse->successful() || !is_numeric($reponse->json('prediction'))) {
            throw ValidationException::withMessages([
                'id_evenement' => 'Le service de prédiction a renvoyé une réponse invalide.',
            ]);
        }

        $brute = (float) $reponse->json('prediction');

        // Valeur affichée : entière, non négative, bornée par la capacité.
        $affichee = (int) max(0, min((int) $evenement->capacite, round($brute)));

        return [
            'nombre_estime' => $affichee,
            'valeur_brute' => $brute,
            'modele' => (string) ($reponse->json('modele') ?? 'inconnu'),
            'version' => $reponse->json('version'),
            'capacite' => (int) $evenement->capacite,
            'prix_moyen' => $prixMoyen,
            'jours_promo' => $joursPromo,
        ];
    }
}
