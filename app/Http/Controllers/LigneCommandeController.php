<?php

namespace App\Http\Controllers;

use App\Models\CategorieBillet;
use App\Models\Commande;
use App\Models\LigneCommande;
use App\Services\JournalAuditService;
use App\Services\StockService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LigneCommandeController extends Controller
{
    public function __construct(private StockService $stock)
    {
    }

    /**
     * Champs conservés dans le journal d'audit.
     */
    private function champsAudit(LigneCommande $ligne): array
    {
        return [
            'id_ligne' => $ligne->id_ligne,
            'id_commande' => $ligne->id_commande,
            'id_categorie' => $ligne->id_categorie,
            'quantite' => $ligne->quantite,
            'prix_unitaire' => $ligne->prix_unitaire,
        ];
    }

    public function index(Request $request): View
    {
        $lignes = LigneCommande::with([
            'commande',
            'categorieBillet',
        ])
            ->when($request->filled('id_commande'), function ($query) use ($request) {
                $query->where('id_commande', $request->id_commande);
            })
            ->paginate(10);

        return view('lignes_commandes.index', [
            'items' => $lignes,
            'lignes' => $lignes,
        ]);
    }

    public function create(Request $request, Commande $commande): View
    {
        $this->verifierAcces($commande);
        $this->verifierCommandeModifiable($commande);

        // Récupérer les catégories de tous les événements publiés.
        $categories = CategorieBillet::with('evenement')
            ->whereHas('evenement', function ($q) {
                $q->where('statut', 'publie')
                    ->where('date_fin', '>', now());
            })
            ->orderBy('id_evenement')
            ->orderBy('id_categorie')
            ->get()
            ->filter(fn ($categorie) => $categorie->quantite_disponible > 0)
            ->values();

        return view('lignes_commandes.create', compact(
            'commande',
            'categories'
        ));
    }

    public function show(LigneCommande $ligneCommande): View
    {
        $this->requireRole('administrateur');

        $ligneCommande->load([
            'commande',
            'categorieBillet',
        ]);

        return view('lignes_commandes.show', [
            'ligne' => $ligneCommande,
        ]);
    }

    /**
     * Le client connecté doit être propriétaire de la commande.
     */
    private function verifierAcces(Commande $commande): void
    {
        $user = Auth::user();

        abort_unless($user !== null, 401);

        if (
            !$this->isClient()
            || (int) $commande->id_client !== (int) $user->id
        ) {
            abort(403, 'Vous ne pouvez pas modifier cette commande.');
        }
    }

    /**
     * Une commande ne peut plus être modifiée si :
     * - elle n'est plus en attente ;
     * - sa réservation a expiré ;
     * - un paiement a déjà réussi.
     */
    private function verifierCommandeModifiable(Commande $commande): void
    {
        if ($commande->statut_commande !== 'en_attente') {
            abort(403, 'Cette commande ne peut plus être modifiée.');
        }

        if ($commande->estExpiree()) {
            abort(403, 'La réservation de cette commande a expiré.');
        }

        if (
            $commande->paiements()
                ->where('statut_paiement', 'reussi')
                ->exists()
        ) {
            abort(
                403,
                'Cette commande est déjà payée. Elle ne peut plus être modifiée.'
            );
        }
    }

    /**
     * Ajoute plusieurs catégories de billets, éventuellement issues
     * de plusieurs événements, dans une seule commande.
     */
    public function store(Request $request, Commande $commande): RedirectResponse
    {
        // Le formulaire transmet : billets[id_categorie] = quantité.
        $data = $request->validate([
            'billets' => ['required', 'array', 'min:1'],
            'billets.*' => ['required', 'integer', 'min:0', 'max:50'],
        ]);

        // Vérifier que les clés correspondent à des identifiants valides.
        foreach (array_keys($data['billets']) as $idCategorie) {
            if (
                !ctype_digit((string) $idCategorie)
                || (int) $idCategorie < 1
            ) {
                throw ValidationException::withMessages([
                    'billets' => 'Une catégorie sélectionnée est invalide.',
                ]);
            }
        }

        // Ne conserver que les catégories avec une quantité supérieure à zéro.
        $selection = collect($data['billets'])
            ->map(fn ($quantite) => (int) $quantite)
            ->filter(fn ($quantite) => $quantite > 0);

        if ($selection->isEmpty()) {
            throw ValidationException::withMessages([
                'billets' => 'Veuillez sélectionner au moins un billet.',
            ]);
        }

        $idCommande = $commande->id_commande;

        $issue = DB::transaction(function () use (
            $idCommande,
            $selection
        ) {
            // Verrouiller la commande pour éviter les modifications simultanées.
            $commande = Commande::whereKey($idCommande)
                ->lockForUpdate()
                ->firstOrFail();

            $this->verifierAcces($commande);

            // Expirer la commande si sa réservation a dépassé 15 minutes.
            if ($this->stock->expirerSiNecessaire($commande)) {
                return 'expiree';
            }

            $this->verifierCommandeModifiable($commande);

            // Récupérer toutes les catégories sélectionnées.
            // L'ordre des identifiants limite les risques de deadlocks.
            $categories = CategorieBillet::whereIn(
                'id_categorie',
                $selection->keys()
            )
                ->orderBy('id_categorie')
                ->get();

            // Refuser toute catégorie inexistante ou identifiant falsifié.
            if ($categories->count() !== $selection->count()) {
                throw ValidationException::withMessages([
                    'billets' => 'Une ou plusieurs catégories sélectionnées sont introuvables.',
                ]);
            }

            foreach ($categories as $categorie) {
                $quantite = (int) $selection[$categorie->id_categorie];

                // Réserver le stock de manière atomique.
                $categorie = $this->stock->reserver(
                    $commande,
                    (int) $categorie->id_categorie,
                    $quantite
                );

                // Chercher une ligne existante pour cette catégorie.
                $ligne = LigneCommande::where(
                    'id_commande',
                    $commande->id_commande
                )
                    ->where('id_categorie', $categorie->id_categorie)
                    ->lockForUpdate()
                    ->first();

                if ($ligne) {
                    // Sauvegarder les anciennes valeurs.
                    $anciennesValeurs = $this->champsAudit($ligne);

                    // Ajouter la quantité sans modifier le prix historique.
                    $ligne->quantite += $quantite;
                    $ligne->save();

                    JournalAuditService::modification(
                        'ligne_commande',
                        (int) $ligne->id_ligne,
                        $anciennesValeurs,
                        $this->champsAudit($ligne),
                        'Quantité modifiée dans la commande #'
                            . $commande->id_commande
                    );
                } else {
                    // Créer une nouvelle ligne avec le prix actuel.
                    $ligne = LigneCommande::create([
                        'id_commande' => $commande->id_commande,
                        'id_categorie' => $categorie->id_categorie,
                        'quantite' => $quantite,
                        'prix_unitaire' => $categorie->prix,
                    ]);

                    JournalAuditService::creation(
                        'ligne_commande',
                        (int) $ligne->id_ligne,
                        $this->champsAudit($ligne),
                        'Ajout d’une catégorie de billets à la commande #'
                            . $commande->id_commande
                    );
                }
            }

            // Démarrer la réservation de 15 minutes à la première sélection.
            if ($commande->date_expiration === null) {
                $commande->date_expiration = now()->addMinutes(
                    StockService::DUREE_RESERVATION_MINUTES
                );
            }

            // Recalculer le montant total à partir des lignes enregistrées.
            $commande->montant_total = $commande->lignes()
                ->sum(DB::raw('quantite * prix_unitaire'));

            $commande->save();

            return 'ok';
        }, 3);

        if ($issue === 'expiree') {
            return redirect()
                ->route('mes-commandes.index')
                ->with(
                    'error',
                    'La réservation de cette commande a expiré. Les billets ont été libérés.'
                );
        }

        return redirect()
            ->route('mes-commandes.show', $idCommande)
            ->with(
                'success',
                'Tous les billets sélectionnés ont été réservés. Vous disposez de '
                    . StockService::DUREE_RESERVATION_MINUTES
                    . ' minutes pour effectuer le paiement.'
            );
    }

    /**
     * Supprime une ligne de commande et libère son stock.
     */
    public function destroy(
        Commande $commande,
        LigneCommande $ligneCommande
    ): RedirectResponse {
        $idCommande = $commande->id_commande;

        DB::transaction(function () use (
            $idCommande,
            $ligneCommande
        ) {
            // Verrouiller la commande.
            $commande = Commande::whereKey($idCommande)
                ->lockForUpdate()
                ->firstOrFail();

            $this->verifierAcces($commande);
            $this->verifierCommandeModifiable($commande);

            abort_unless(
                (int) $ligneCommande->id_commande === (int) $commande->id_commande,
                404,
                'Cette ligne ne fait pas partie de cette commande.'
            );

            // Recharger la ligne.
            $ligneCommande = LigneCommande::whereKey(
                $ligneCommande->id_ligne
            )->firstOrFail();

            if ($ligneCommande->billets()->exists()) {
                abort(
                    403,
                    'Cette ligne possède déjà des billets et ne peut pas être supprimée.'
                );
            }

            // Sauvegarder les anciennes valeurs avant suppression.
            $anciennesValeurs = $this->champsAudit($ligneCommande);

            // Libérer le stock réservé par cette ligne.
            $this->stock->libererQuantite(
                $ligneCommande->id_categorie,
                $ligneCommande->quantite
            );

            // Enregistrer la suppression dans le journal d'audit.
            JournalAuditService::suppression(
                'ligne_commande',
                (int) $ligneCommande->id_ligne,
                $anciennesValeurs,
                'Suppression d’une ligne de la commande #'
                    . $commande->id_commande
            );

            $ligneCommande->delete();

            // Recalculer le montant total.
            $commande->montant_total = $commande->lignes()
                ->sum(DB::raw('quantite * prix_unitaire'));

            // Plus aucune réservation : réinitialiser la date d'expiration.
            if (!$commande->lignes()->exists()) {
                $commande->date_expiration = null;
            }

            $commande->save();
        }, 3);

        return redirect()
            ->route('mes-commandes.show', $idCommande)
            ->with(
                'success',
                'Ligne supprimée de la commande. Les billets réservés ont été libérés.'
            );
    }
}
