<?php

namespace App\Http\Controllers;

use App\Models\Evenement;
use App\Models\Prediction;
use App\Services\JournalAuditService;
use App\Services\PredictionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Prédictions IA (cahier des charges §5).
 *
 * Les estimations sont produites par le service Python/Flask :
 * elles ne sont plus saisies à la main.
 *
 * La valeur affichée (nombre_estime) est un entier >= 0
 * borné par la capacité ; la valeur brute du modèle est conservée
 * pour l'évaluation.
 *
 * Une prédiction est une estimation, pas une garantie.
 */
class PredictionController extends Controller
{
    public function __construct(private PredictionService $service)
    {
    }

    /**
     * Retourner les informations d'une prédiction
     * à enregistrer dans le journal d'audit.
     */
    private function champsAudit(Prediction $prediction): array
    {
        return [
            'id_prediction' => $prediction->id_prediction,
            'id_evenement' => $prediction->id_evenement,
            'date_prediction' => $prediction->date_prediction,
            'nombre_estime' => $prediction->nombre_estime,
            'valeur_brute' => $prediction->valeur_brute,
            'modele_utilise' => $prediction->modele_utilise,
            'version_modele' => $prediction->version_modele,
            'capacite_utilisee' => $prediction->capacite_utilisee,
            'prix_moyen_utilise' => $prediction->prix_moyen_utilise,
            'jours_promo_utilises' => $prediction->jours_promo_utilises,
        ];
    }

    /**
     * Récupérer les prédictions accessibles selon le rôle.
     *
     * Administrateur : toutes les prédictions.
     * Organisateur : uniquement les prédictions de ses événements.
     */
    private function scopePredictions()
    {
        $query = Prediction::with('evenement');

        if (!$this->isAdmin()) {
            $this->requireRole('organisateur');

            $query->whereHas(
                'evenement',
                fn ($q) => $q->where('id_organisateur', Auth::id())
            );
        }

        return $query;
    }

    /**
     * Vérifier que l'utilisateur peut accéder à une prédiction.
     */
    private function authorizePrediction(Prediction $prediction): void
    {
        $prediction->loadMissing('evenement');

        abort_unless(
            $this->isAdmin() ||
            ($this->isOrganizer() && $this->ownsEvent($prediction->evenement)),
            403
        );
    }

    /**
     * Retourner les événements accessibles pour les prédictions.
     */
    private function evenementsAutorises()
    {
        return Evenement::when(
            !$this->isAdmin(),
            fn ($q) => $q->where('id_organisateur', Auth::id())
        )
            ->whereIn('statut', ['brouillon', 'publie'])
            ->orderBy('titre')
            ->get();
    }

    /**
     * Afficher la liste des prédictions.
     */
    public function index(): View
    {
        $predictions = $this->scopePredictions()
            ->orderByDesc('date_prediction')
            ->paginate(10);

        return view('predictions.index', [
            'items' => $predictions,
            'predictions' => $predictions,
        ]);
    }

    /**
     * Afficher le formulaire de création.
     */
    public function create(): View
    {
        $this->requireRole('administrateur', 'organisateur');

        $evenements = $this->evenementsAutorises();

        return view('predictions.create', compact('evenements'));
    }

    /**
     * Générer une prédiction via le service Flask
     * pour l'événement choisi.
     */
    public function store(Request $request): RedirectResponse
    {
        $this->requireRole('administrateur', 'organisateur');

        $data = $request->validate([
            'id_evenement' => [
                'required',
                'exists:evenement,id_evenement',
            ],
        ]);

        $evenement = Evenement::findOrFail($data['id_evenement']);

        // Vérifier que l'utilisateur possède les droits sur l'événement.
        abort_unless(
            $this->isAdmin() ||
            ($this->isOrganizer() && $this->ownsEvent($evenement)),
            403
        );

        if (in_array($evenement->statut, ['annule', 'termine'], true)) {
            return back()->withInput()->withErrors([
                'id_evenement' => 'Aucune prédiction pour un événement annulé ou terminé.',
            ]);
        }

        // Générer l'estimation via le service Python/Flask.
        $resultat = $this->service->estimer($evenement);

        DB::transaction(function () use ($evenement, $resultat, &$prediction) {

            $prediction = Prediction::create([
                'id_evenement' => $evenement->id_evenement,
                'date_prediction' => now(),
                'nombre_estime' => $resultat['nombre_estime'],
                'valeur_brute' => $resultat['valeur_brute'],
                'modele_utilise' => $resultat['modele'],
                'version_modele' => $resultat['version'],
                'capacite_utilisee' => $resultat['capacite'],
                'prix_moyen_utilise' => $resultat['prix_moyen'],
                'jours_promo_utilises' => $resultat['jours_promo'],
            ]);

            // Enregistrer la création dans le journal d'audit.
            JournalAuditService::creation(
                'predictions',
                (int) $prediction->id_prediction,
                $this->champsAudit($prediction),
                'Génération d’une prédiction IA pour l’événement #' .
                    $evenement->id_evenement . '.'
            );
        });

        return redirect()
            ->route('predictions.show', $prediction->id_prediction)
            ->with(
                'success',
                'Prédiction générée : estimation de ' .
                $resultat['nombre_estime'] .
                ' billet(s). Il s’agit d’une estimation, non d’une garantie de ventes.'
            );
    }

    /**
     * Afficher les détails d'une prédiction.
     */
    public function show(Prediction $prediction): View
    {
        $this->authorizePrediction($prediction);

        return view('predictions.show', compact('prediction'));
    }

    /**
     * Afficher le formulaire de régénération.
     */
    public function edit(Prediction $prediction): View
    {
        $this->authorizePrediction($prediction);

        $evenements = $this->evenementsAutorises();

        return view('predictions.edit', compact(
            'prediction',
            'evenements'
        ));
    }

    /**
     * Régénérer une prédiction avec les données actuelles de l'événement.
     *
     * Aucune valeur n'est saisie manuellement afin de ne pas falsifier
     * les estimations.
     */
    public function update(
        Request $request,
        Prediction $prediction
    ): RedirectResponse {

        $this->authorizePrediction($prediction);

        $evenement = $prediction->evenement;

        if (in_array($evenement->statut, ['annule', 'termine'], true)) {
            return back()->withErrors([
                'id_evenement' => 'Aucune prédiction pour un événement annulé ou terminé.',
            ]);
        }

        // Générer la nouvelle estimation via le service Flask.
        $resultat = $this->service->estimer($evenement);

        $predictionId = $prediction->id_prediction;

        DB::transaction(function () use (
            $predictionId,
            $resultat
        ) {

            // Verrouiller la prédiction pendant sa modification.
            $prediction = Prediction::whereKey($predictionId)
                ->lockForUpdate()
                ->firstOrFail();

            // Conserver les anciennes valeurs.
            $anciennesValeurs = $this->champsAudit($prediction);

            $prediction->update([
                'date_prediction' => now(),
                'nombre_estime' => $resultat['nombre_estime'],
                'valeur_brute' => $resultat['valeur_brute'],
                'modele_utilise' => $resultat['modele'],
                'version_modele' => $resultat['version'],
                'capacite_utilisee' => $resultat['capacite'],
                'prix_moyen_utilise' => $resultat['prix_moyen'],
                'jours_promo_utilises' => $resultat['jours_promo'],
            ]);

            // Récupérer les nouvelles valeurs.
            $nouvellesValeurs = $this->champsAudit($prediction);

            // Enregistrer la régénération dans le journal d'audit.
            JournalAuditService::modification(
                'predictions',
                (int) $prediction->id_prediction,
                $anciennesValeurs,
                $nouvellesValeurs,
                'Régénération d’une prédiction IA pour l’événement #' .
                    $prediction->id_evenement . '.'
            );
        });

        return redirect()
            ->route('predictions.show', $predictionId)
            ->with('success', 'Prédiction régénérée.');
    }

    /**
     * Supprimer une prédiction.
     * Administrateur uniquement.
     */
    public function destroy(Prediction $prediction): RedirectResponse
    {
        $this->requireRole('administrateur');

        DB::transaction(function () use ($prediction) {

            // Verrouiller la prédiction pendant la suppression.
            $prediction = Prediction::whereKey($prediction->id_prediction)
                ->lockForUpdate()
                ->firstOrFail();

            // Conserver les informations avant suppression.
            $anciennesValeurs = $this->champsAudit($prediction);

            // Enregistrer la suppression avant de supprimer la prédiction.
            JournalAuditService::suppression(
                'predictions',
                (int) $prediction->id_prediction,
                $anciennesValeurs,
                'Suppression d’une prédiction IA.'
            );

            $prediction->delete();
        });

        return redirect()
            ->route('predictions.index')
            ->with('success', 'Prédiction supprimée.');
    }
}
