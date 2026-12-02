<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use App\Models\User;
use App\Services\StockService;
use App\Services\JournalAuditService;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Database\QueryException;

class CommandeController extends Controller
{
    public function __construct(private StockService $stock)
    {
    }

    /**
     * Champs conservés dans le journal d'audit.
     */
    private function champsAudit(): array
    {
        return [
            'id_commande',
            'id_client',
            'date_commande',
            'date_expiration',
            'montant_total',
            'statut_commande',
        ];
    }

    /**
     * Vérifie si l'utilisateur connecté possède un rôle.
     */
    private function possedeRole(string $role): bool
    {
        $user = Auth::user();

        return $user instanceof User
            && $user->roles()
                ->where('libelle_role', $role)
                ->exists();
    }

    /**
     * Détermine le rôle utilisé par ce contrôleur.
     * Priorité : administrateur > organisateur > client.
     */
    private function rolePrincipal(): ?string
    {
        if ($this->possedeRole('administrateur')) {
            return 'administrateur';
        }

        if ($this->possedeRole('organisateur')) {
            return 'organisateur';
        }

        if ($this->possedeRole('client')) {
            return 'client';
        }

        return null;
    }

    /**
     * Vérifie les droits d'accès à une commande.
     */
    private function verifierAcces(Commande $commande): void
    {
        $user = Auth::user();
        $role = $this->rolePrincipal();

        abort_unless($user instanceof User, 403);

        // L'administrateur peut consulter toutes les commandes.
        if ($role === 'administrateur') {
            return;
        }

        // Le client ne peut consulter que ses propres commandes.
        if ($role === 'client') {
            abort_unless(
                (int) $commande->id_client === (int) $user->id,
                403,
                'Vous ne pouvez pas accéder à cette commande.'
            );

            return;
        }

        // L'organisateur ne peut consulter que les commandes
        // contenant au moins une ligne liée à l'un de ses événements.
        if ($role === 'organisateur') {
            $accesAutorise = $commande->lignes()
                ->whereHas('categorieBillet.evenement', function ($query) use ($user) {
                    $query->where('id_organisateur', $user->id);
                })
                ->exists();

            abort_unless(
                $accesAutorise,
                403,
                'Vous ne pouvez pas accéder à cette commande.'
            );

            return;
        }

        abort(403, 'Accès non autorisé.');
    }

    /**
     * Affiche les commandes accessibles à l'utilisateur.
     */
    public function index(): View
    {
        $user = Auth::user();
        $role = $this->rolePrincipal();

        abort_unless($user instanceof User, 403);

        $query = Commande::query();

        if ($role === 'administrateur') {

            // L'administrateur voit toutes les commandes.
            $query->with([
                'client',
                'lignes.categorieBillet.evenement',
                'paiement',
            ]);

        } elseif ($role === 'organisateur') {

            // L'organisateur voit uniquement les commandes
            // contenant des billets de ses propres événements.
            $query->whereHas('lignes.categorieBillet.evenement', function ($q) use ($user) {
                $q->where('id_organisateur', $user->id);
            });

            // On limite également les lignes chargées
            // aux événements de cet organisateur.
            $query->with([
                'lignes' => function ($q) use ($user) {
                    $q->whereHas('categorieBillet.evenement', function ($subQuery) use ($user) {
                        $subQuery->where('id_organisateur', $user->id);
                    });
                },
                'lignes.categorieBillet.evenement',
            ]);

        } elseif ($role === 'client') {

            // Le client voit uniquement ses commandes.
            $query->where('id_client', $user->id)
                ->with([
                    'lignes.categorieBillet.evenement',
                    'paiement',
                ]);

        } else {
            abort(403, 'Accès non autorisé.');
        }

        $commandes = $query
            ->orderByDesc('date_commande')
            ->paginate(10);

        if ($role === 'client') {
            return view('mes-commandes.index', compact('commandes'));
        }

        return view('commandes.index', compact('commandes'));
    }

    /**
     * Affiche le formulaire de création d'une commande.
     */
    public function create(): View
    {
        $role = $this->rolePrincipal();

        if ($role === 'administrateur') {

            $clients = User::whereHas('roles', function ($query) {
                $query->where('libelle_role', 'client');
            })->get();

            return view('commandes.create', compact('clients'));
        }

        if ($role === 'client') {
            return view('mes-commandes.create');
        }

        abort(403, 'Vous ne pouvez pas créer une commande.');
    }

    /**
     * Enregistre une nouvelle commande.
     */
    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $role = $this->rolePrincipal();

        abort_unless($user instanceof User, 403);

        if (!in_array($role, ['administrateur', 'client'], true)) {
            abort(403, 'Vous ne pouvez pas créer une commande.');
        }

        if ($role === 'administrateur') {

            $validated = $request->validate([
                'id_client' => ['required', 'exists:users,id'],
            ]);

            // L'utilisateur sélectionné doit réellement être un client actif.
            $client = User::where('id', $validated['id_client'])
                ->where('statut_compte', 'actif')
                ->whereHas('roles', function ($query) {
                    $query->where('libelle_role', 'client');
                })
                ->first();

            if (!$client) {
                return back()
                    ->withErrors([
                        'id_client' => 'L’utilisateur sélectionné n’est pas un client actif.',
                    ])
                    ->withInput();
            }

            $idClient = $client->id;

        } else {

            // Le client ne peut pas choisir un autre id_client.
            $idClient = $user->id;
        }

        // La date d'expiration n'est jamais saisie par l'utilisateur.
        // Elle démarre à la première réservation de billets.
        $commande = DB::transaction(function () use ($idClient) {

            $commande = Commande::create([
                'id_client' => $idClient,
                'date_commande' => now(),
                'date_expiration' => null,
                'montant_total' => 0,
                'statut_commande' => 'en_attente',
            ]);

            // Le service ne journalise que les actions des administrateurs
            // et organisateurs. La création par un client est donc ignorée.
            JournalAuditService::creation(
                'commande',
                (int) $commande->id_commande,
                $commande->fresh()->only($this->champsAudit()),
                "Création de la commande #{$commande->id_commande}"
            );

            return $commande;
        });

        if ($role === 'administrateur') {
            return redirect()
                ->route('commandes.show', $commande->id_commande)
                ->with('success', 'Commande créée avec succès.');
        }

        return redirect()
            ->route('commandes.lignes.create', $commande->id_commande)
            ->with('success', 'Commande créée. Sélectionnez les billets des événements de votre choix.');
    }

    /**
     * Affiche les détails d'une commande.
     */
    public function show(Commande $commande): View
    {
        $this->verifierAcces($commande);

        $role = $this->rolePrincipal();
        $user = Auth::user();

        if ($role === 'organisateur') {

            // L'organisateur ne récupère que les lignes
            // correspondant à ses propres événements.
            $commande->load([
                'lignes' => function ($query) use ($user) {
                    $query->whereHas('categorieBillet.evenement', function ($subQuery) use ($user) {
                        $subQuery->where('id_organisateur', $user->id);
                    });
                },
                'lignes.categorieBillet.evenement',
            ]);

            return view('commandes.show', compact('commande'));
        }

        // Administrateur et client autorisés à voir
        // toutes les informations de leur commande.
        $commande->load([
            'client',
            'lignes.categorieBillet.evenement',
            'paiement',
        ]);

        if ($role === 'client') {
            return view('mes-commandes.show', compact('commande'));
        }

        return view('commandes.show', compact('commande'));
    }

    /**
     * Affiche le formulaire de modification.
     * Réservé à l'administrateur.
     */
    public function edit(Commande $commande): View
    {
        abort_unless($this->possedeRole('administrateur'), 403);

        $commande->load([
            'client',
            'lignes',
            'paiement',
        ]);

        return view('commandes.edit', compact('commande'));
    }

    /**
     * Met à jour le statut d'une commande (administrateur).
     *
     * Seules les transitions « en_attente » -> echec | expiree | annulee
     * sont possibles. Elles libèrent les billets réservés.
     * Le statut « payee » est défini uniquement par le paiement.
     */
    public function update(
        Request $request,
        Commande $commande
    ): RedirectResponse {
        abort_unless($this->possedeRole('administrateur'), 403);

        $validated = $request->validate([
            'statut_commande' => [
                'required',
                'in:en_attente,payee,echec,expiree,annulee,partiellement_annulee',
            ],
        ]);

        $nouveau = $validated['statut_commande'];

        $erreur = DB::transaction(function () use ($commande, $nouveau) {

            $commande = Commande::whereKey($commande->id_commande)
                ->lockForUpdate()
                ->firstOrFail();

            if ($nouveau === $commande->statut_commande) {
                return null;
            }

            if ($commande->statut_commande !== 'en_attente') {
                return 'Seule une commande en attente peut changer de statut. Les commandes payées ou clôturées sont conservées pour l’historique.';
            }

            if (!in_array($nouveau, ['echec', 'expiree', 'annulee'], true)) {
                return 'Transition de statut non autorisée. Le statut « payée » est défini uniquement par le paiement.';
            }

            // Sauvegarder les anciennes valeurs avant modification.
            $anciennesValeurs = $commande->only($this->champsAudit());

            // Libérer les billets réservés par la commande.
            $this->stock->libererCommande($commande);

            $commande->statut_commande = $nouveau;
            $commande->save();

            // Récupérer les nouvelles valeurs après modification.
            $commande->refresh();

            $nouvellesValeurs = $commande->only($this->champsAudit());

            // Journaliser le changement de statut.
            JournalAuditService::modification(
                'commande',
                (int) $commande->id_commande,
                $anciennesValeurs,
                $nouvellesValeurs,
                "Changement du statut de la commande #{$commande->id_commande} : {$anciennesValeurs['statut_commande']} → {$nouveau}"
            );

            return null;
        }, 3);

        if ($erreur !== null) {
            return back()->withErrors([
                'statut_commande' => $erreur,
            ]);
        }

        return redirect()
            ->route('commandes.show', $commande->id_commande)
            ->with('success', 'Commande mise à jour avec succès.');
    }

    /**
     * Supprime une commande vide (administrateur).
     */
    public function destroy(Commande $commande): RedirectResponse
    {
        abort_unless($this->possedeRole('administrateur'), 403);

        try {

            $erreur = DB::transaction(function () use ($commande) {

                // Verrouiller la commande avant les vérifications.
                $commande = Commande::whereKey($commande->id_commande)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Une commande contenant des lignes ou un paiement
                // doit être conservée pour l'historique.
                if (
                    $commande->lignes()->exists()
                    || $commande->paiements()->exists()
                ) {
                    return 'Impossible de supprimer cette commande : elle possède des lignes ou un paiement (historique conservé).';
                }

                // Sauvegarder les données avant suppression.
                $anciennesValeurs = $commande->only($this->champsAudit());

                // Journaliser avant la suppression.
                JournalAuditService::suppression(
                    'commande',
                    (int) $commande->id_commande,
                    $anciennesValeurs,
                    "Suppression de la commande #{$commande->id_commande}"
                );

                $commande->delete();

                return null;
            }, 3);

            if ($erreur !== null) {
                return back()->with('error', $erreur);
            }

        } catch (QueryException $e) {

            return back()->with(
                'error',
                'Impossible de supprimer cette commande car elle est liée à d’autres données.'
            );
        }

        return redirect()
            ->route('commandes.index')
            ->with('success', 'Commande supprimée avec succès.');
    }
}
