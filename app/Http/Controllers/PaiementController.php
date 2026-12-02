<?php

namespace App\Http\Controllers;

use App\Models\Billet;
use App\Models\Commande;
use App\Models\Paiement;
use App\Services\JournalAuditService;
use App\Services\StockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Paiements SIMULÉS (cahier des charges §4.4).
 *
 * - Statuts : en_attente, reussi, echoue.
 * - Chaque tentative crée une ligne dans paiement.
 * - La commande est payée uniquement après un paiement réussi.
 * - Les billets utilisables sont créés uniquement après ce succès.
 * - En cas d'échec, la commande reste en attente.
 */
class PaiementController extends Controller
{
    public function __construct(private StockService $stock)
    {
    }

    /**
     * Champs non sensibles conservés dans le journal d'audit.
     */
    private function champsAudit(Paiement $paiement): array
    {
        return [
            'id_paiement' => $paiement->id_paiement,
            'id_commande' => $paiement->id_commande,
            'date_paiement' => $paiement->date_paiement,
            'montant' => $paiement->montant,
            'mode_paiement' => $paiement->mode_paiement,
            'statut_paiement' => $paiement->statut_paiement,
        ];
    }

    public function index(): View
    {
        $this->requireRole('administrateur');

        $paiements = Paiement::with('commande')
            ->orderByDesc('id_paiement')
            ->paginate(10);

        return view('paiements.index', [
            'items' => $paiements,
            'paiements' => $paiements,
        ]);
    }

    /**
     * La commande doit appartenir au client connecté.
     */
    private function verifierAccesClient(Commande $commande): void
    {
        $user = Auth::user();

        abort_unless($user !== null, 401);

        abort_unless(
            $this->isClient(),
            403,
            'Seuls les clients peuvent effectuer ce paiement.'
        );

        abort_unless(
            (int) $commande->id_client === (int) $user->id,
            403,
            'Vous ne pouvez pas payer la commande d’un autre client.'
        );
    }

    public function create(Commande $commande): View|RedirectResponse
    {
        $this->verifierAccesClient($commande);

        // Libérer immédiatement une réservation périmée.
        $expiree = DB::transaction(function () use ($commande) {
            $verrouillee = Commande::whereKey($commande->id_commande)
                ->lockForUpdate()
                ->firstOrFail();

            return $this->stock->expirerSiNecessaire($verrouillee);
        }, 3);

        if ($expiree) {
            return redirect()
                ->route('mes-commandes.index')
                ->with(
                    'error',
                    'La réservation a expiré (15 minutes). Les billets ont été libérés.'
                );
        }

        $commande->refresh()->load(
            'lignes.categorieBillet.evenement',
            'paiement'
        );

        if ($commande->statut_commande !== 'en_attente') {
            return redirect()
                ->route('mes-commandes.index')
                ->with('error', 'Cette commande ne peut pas être payée.');
        }

        if ($commande->lignes->isEmpty() || $commande->montant_total <= 0) {
            return redirect()
                ->route('mes-commandes.index')
                ->with('error', 'Ajoutez au moins un billet avant de payer.');
        }

        // Dernière tentative pour afficher son état.
        $paiement = $commande->paiement;

        return view('paiements.create', compact('commande', 'paiement'));
    }

    public function store(Request $request, Commande $commande): RedirectResponse
    {
        $this->verifierAccesClient($commande);

        // Résultat de la simulation.
        $data = $request->validate([
            'resultat_simule' => ['nullable', 'in:reussi,echoue'],
        ]);

        $resultatSimule = $data['resultat_simule'] ?? 'reussi';
        $idCommande = $commande->id_commande;

        $issue = DB::transaction(function () use (
            $idCommande,
            $resultatSimule
        ) {
            $commande = Commande::whereKey($idCommande)
                ->lockForUpdate()
                ->firstOrFail();

            $this->verifierAccesClient($commande);

            // Expiration de la réservation.
            if ($this->stock->expirerSiNecessaire($commande)) {
                return 'expiree';
            }

            if ($commande->statut_commande !== 'en_attente') {
                abort(422, 'Cette commande ne peut plus être payée.');
            }

            if (
                $commande->paiements()
                    ->where('statut_paiement', 'reussi')
                    ->exists()
            ) {
                abort(422, 'Cette commande a déjà été payée.');
            }

            $lignes = $commande->lignes()->get();

            if ($lignes->isEmpty()) {
                abort(422, 'Cette commande ne contient aucun billet à payer.');
            }

            // Recalcul du montant côté serveur.
            $montant = (float) $lignes->sum(
                fn ($ligne) =>
                    (float) $ligne->quantite * (float) $ligne->prix_unitaire
            );

            // Les billets gratuits sont autorisés.
            if ($montant < 0) {
                abort(422, 'Le montant de la commande est invalide.');
            }

            // Chaque tentative crée une nouvelle ligne.
            $paiement = Paiement::create([
                'id_commande' => $commande->id_commande,
                'date_paiement' => now(),
                'montant' => $montant,
                'mode_paiement' => 'simulation',
                'statut_paiement' => 'en_attente',
                'reference_paiement' => (string) Str::uuid(),
            ]);

            /*
             * CAS 1 : PAIEMENT ÉCHOUÉ
             */
            if ($resultatSimule === 'echoue') {
                $paiement->statut_paiement = 'echoue';
                $paiement->date_paiement = now();
                $paiement->save();

                JournalAuditService::creation(
                    'paiement',
                    (int) $paiement->id_paiement,
                    $this->champsAudit($paiement),
                    'Tentative de paiement échouée pour la commande #'
                        . $commande->id_commande
                );

                // La commande reste en attente.
                // La réservation est conservée jusqu'à son expiration.
                return 'echoue';
            }

            /*
             * CAS 2 : PAIEMENT RÉUSSI
             */
            $paiement->statut_paiement = 'reussi';
            $paiement->date_paiement = now();
            $paiement->save();

            JournalAuditService::creation(
                'paiement',
                (int) $paiement->id_paiement,
                $this->champsAudit($paiement),
                'Paiement réussi pour la commande #'
                    . $commande->id_commande
            );

            // Mise à jour de la commande.
            $commande->montant_total = $montant;
            $commande->statut_commande = 'payee';
            $commande->save();

            // Transformation du stock réservé en stock vendu.
            $this->stock->confirmerVente($commande);

            // Génération des billets utilisables, une seule fois par ligne.
            foreach ($lignes as $ligne) {
                $manquants = max(
                    0,
                    (int) $ligne->quantite - $ligne->billets()->count()
                );

                for ($i = 0; $i < $manquants; $i++) {
                    Billet::create([
                        'id_ligne' => $ligne->id_ligne,
                        'code_unique' => (string) Str::uuid(),

                        // Jeton opaque : aucune donnée personnelle dans le QR.
                        'qr_token' => Str::random(64),

                        'date_generation' => now(),
                        'statut_billet' => 'valide',
                    ]);
                }
            }

            return 'reussi';
        }, 3);

        return match ($issue) {
            'expiree' => redirect()
                ->route('mes-commandes.index')
                ->with(
                    'error',
                    'La réservation a expiré (15 minutes). Les billets ont été libérés.'
                ),

            'echoue' => redirect()
                ->route('paiements.create', $idCommande)
                ->with(
                    'error',
                    'Le paiement simulé a échoué. Vous pouvez réessayer avant l’expiration de la réservation.'
                ),

            default => redirect()
                ->route('mes-commandes.show', $idCommande)
                ->with(
                    'success',
                    'Paiement simulé réussi. Vos billets ont été générés.'
                ),
        };
    }

    public function show(Paiement $paiement): View
    {
        $this->requireRole('administrateur');

        $paiement->load('commande');

        return view('paiements.show', compact('paiement'));
    }
}
