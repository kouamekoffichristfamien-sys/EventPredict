<?php

namespace App\Http\Controllers;

use App\Models\CategorieBillet;
use App\Models\Evenement;
use App\Services\JournalAuditService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;

class CategorieBilletController extends Controller
{
    /**
     * Champs conservés dans le journal d'audit.
     */
    private function champsAudit(): array
    {
        return [
            'id_categorie',
            'id_evenement',
            'nom_categorie',
            'description',
            'prix',
            'quantite_totale',
            'quantite_reservee',
            'quantite_vendue',
            'date_creation',
        ];
    }

    /**
     * Afficher les catégories accessibles à l'utilisateur.
     */
    public function index(): View
    {
        $user = request()->user();

        $query = CategorieBillet::with('evenement');

        $estAdmin = $user->roles()
            ->where('libelle_role', 'administrateur')
            ->exists();

        if (!$estAdmin) {
            $query->whereHas('evenement', function ($q) use ($user) {
                $q->where(function ($sousQuery) use ($user) {
                    $sousQuery->where('statut', 'publie')
                        ->orWhere('id_organisateur', $user->id);
                });
            });
        }

        $categories = $query->orderByDesc('id_categorie')
            ->paginate(10);

        return view('categories_billets.index', [
            'items' => $categories,
            'categories' => $categories,
        ]);
    }

    /**
     * Afficher le formulaire de création.
     */
    public function create(): View
    {
        $user = request()->user();

        $estAdmin = $user->roles()
            ->where('libelle_role', 'administrateur')
            ->exists();

        $evenements = Evenement::query()
            ->when(!$estAdmin, function ($query) use ($user) {
                $query->where('id_organisateur', $user->id);
            })
            ->whereIn('statut', ['brouillon', 'publie'])
            ->orderBy('titre')
            ->get();

        return view('categories_billets.create', compact('evenements'));
    }

    /**
     * Enregistrer une catégorie.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id_evenement' => ['required', 'integer', 'exists:evenement,id_evenement'],
            'nom_categorie' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:255'],
            'prix' => ['required', 'numeric', 'min:0'],
            'quantite_totale' => ['required', 'integer', 'min:1'],
        ]);

        $evenement = Evenement::findOrFail($data['id_evenement']);

        $this->verifierAccesEvenement($evenement);

        if (in_array($evenement->statut, ['annule', 'termine'], true)) {
            return back()->withInput()->withErrors([
                'id_evenement' => 'Impossible d’ajouter une catégorie à un événement annulé ou terminé.',
            ]);
        }

        $erreur = DB::transaction(function () use ($data) {
            // Verrouiller l'événement pour éviter les dépassements simultanés.
            $evenement = Evenement::whereKey($data['id_evenement'])
                ->lockForUpdate()
                ->firstOrFail();

            // Vérifier à nouveau le statut dans la transaction.
            if (in_array($evenement->statut, ['annule', 'termine'], true)) {
                return 'Impossible d’ajouter une catégorie à un événement annulé ou terminé.';
            }

            $dejaAlloue = (int) $evenement->categoriesBillets()
                ->sum('quantite_totale');

            if ($dejaAlloue + (int) $data['quantite_totale'] > $evenement->capacite) {
                $reste = max(0, $evenement->capacite - $dejaAlloue);

                return "La somme des quantités des catégories ne peut pas dépasser la capacité de l’événement ({$evenement->capacite}). Il reste {$reste} place(s) à répartir.";
            }

            $categorie = CategorieBillet::create([
                'id_evenement' => $data['id_evenement'],
                'nom_categorie' => $data['nom_categorie'],
                'description' => $data['description'] ?? null,
                'prix' => $data['prix'],
                'quantite_totale' => $data['quantite_totale'],
                'quantite_reservee' => 0,
                'quantite_vendue' => 0,
                'date_creation' => now(),
            ]);

            // Journaliser la création.
            JournalAuditService::creation(
                'categorie_billet',
                (int) $categorie->id_categorie,
                $categorie->fresh()->only($this->champsAudit()),
                "Création de la catégorie de billets : {$categorie->nom_categorie}"
            );

            return null;
        }, 3);

        if ($erreur !== null) {
            return back()->withInput()->withErrors([
                'quantite_totale' => $erreur,
            ]);
        }

        return redirect()
            ->route('categories-billets.index')
            ->with('success', 'Catégorie créée avec succès.');
    }

    /**
     * Afficher les détails d'une catégorie.
     */
    public function show(CategorieBillet $categorieBillet): View
    {
        $categorieBillet->load('evenement');

        $this->verifierAccesEvenement($categorieBillet->evenement);

        return view('categories_billets.show', [
            'categorie' => $categorieBillet,
        ]);
    }

    /**
     * Afficher le formulaire de modification.
     */
    public function edit(CategorieBillet $categorieBillet): View
    {
        $evenementActuel = $categorieBillet->evenement;

        $this->verifierAccesEvenement($evenementActuel);

        $user = request()->user();

        $estAdmin = $user->roles()
            ->where('libelle_role', 'administrateur')
            ->exists();

        $evenements = Evenement::query()
            ->when(!$estAdmin, function ($query) use ($user) {
                $query->where('id_organisateur', $user->id);
            })
            ->whereIn('statut', ['brouillon', 'publie'])
            ->orderBy('titre')
            ->get();

        return view('categories_billets.edit', [
            'categorie' => $categorieBillet,
            'evenements' => $evenements,
        ]);
    }

    /**
     * Modifier une catégorie.
     * Une catégorie ne peut pas être déplacée vers un autre événement.
     */
    public function update(
        Request $request,
        CategorieBillet $categorieBillet
    ): RedirectResponse {
        $categorieBillet->load('evenement');

        $this->verifierAccesEvenement($categorieBillet->evenement);

        $data = $request->validate([
            'nom_categorie' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:255'],
            'prix' => ['required', 'numeric', 'min:0'],
            'quantite_totale' => ['required', 'integer', 'min:1'],
        ]);

        if (in_array($categorieBillet->evenement->statut, ['annule', 'termine'], true)) {
            return back()->withInput()->withErrors([
                'nom_categorie' => 'Cet événement ne peut plus recevoir de modifications de catégories.',
            ]);
        }

        $erreur = DB::transaction(function () use ($categorieBillet, $data) {
            $evenement = Evenement::whereKey($categorieBillet->id_evenement)
                ->lockForUpdate()
                ->firstOrFail();

            $categorie = CategorieBillet::whereKey($categorieBillet->id_categorie)
                ->lockForUpdate()
                ->firstOrFail();

            // Vérifier le statut après verrouillage.
            if (in_array($evenement->statut, ['annule', 'termine'], true)) {
                return 'Cet événement ne peut plus recevoir de modifications de catégories.';
            }

            // Sauvegarder les anciennes valeurs avant modification.
            $anciennesValeurs = $categorie->only($this->champsAudit());

            // Ne jamais descendre sous les quantités déjà engagées.
            $engage = (int) $categorie->quantite_reservee
                + (int) $categorie->quantite_vendue;

            if ((int) $data['quantite_totale'] < $engage) {
                return "La quantité totale ne peut pas être inférieure aux {$engage} billet(s) déjà réservés ou vendus.";
            }

            // La somme des catégories doit rester inférieure à la capacité.
            $autres = (int) $evenement->categoriesBillets()
                ->where('id_categorie', '!=', $categorie->id_categorie)
                ->sum('quantite_totale');

            if ($autres + (int) $data['quantite_totale'] > $evenement->capacite) {
                $reste = max(0, $evenement->capacite - $autres);

                return "La somme des quantités des catégories ne peut pas dépasser la capacité de l’événement ({$evenement->capacite}). Maximum pour cette catégorie : {$reste}.";
            }

            $categorie->update($data);

            // Récupérer les nouvelles valeurs après modification.
            $categorie->refresh();

            $nouvellesValeurs = $categorie->only($this->champsAudit());

            // Journaliser la modification.
            JournalAuditService::modification(
                'categorie_billet',
                (int) $categorie->id_categorie,
                $anciennesValeurs,
                $nouvellesValeurs,
                "Modification de la catégorie de billets : {$categorie->nom_categorie}"
            );

            return null;
        }, 3);

        if ($erreur !== null) {
            return back()->withInput()->withErrors([
                'quantite_totale' => $erreur,
            ]);
        }

        return redirect()
            ->route('categories-billets.index')
            ->with('success', 'Catégorie modifiée avec succès.');
    }

    /**
     * Supprimer une catégorie non utilisée.
     */
    public function destroy(
        CategorieBillet $categorieBillet
    ): RedirectResponse {
        $categorieBillet->load('evenement');

        $this->verifierAccesEvenement($categorieBillet->evenement);

        try {
            $erreur = DB::transaction(function () use ($categorieBillet) {
                // Verrouiller d'abord l'événement.
                Evenement::whereKey($categorieBillet->id_evenement)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Verrouiller ensuite la catégorie.
                $categorie = CategorieBillet::whereKey($categorieBillet->id_categorie)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Vérifier les commandes au moment de la suppression.
                if ($categorie->lignesCommande()->exists()) {
                    return 'Cette catégorie est déjà utilisée dans des commandes et ne peut pas être supprimée.';
                }

                // Sauvegarder les données avant suppression.
                $anciennesValeurs = $categorie->only($this->champsAudit());

                // Journaliser avant la suppression.
                JournalAuditService::suppression(
                    'categorie_billet',
                    (int) $categorie->id_categorie,
                    $anciennesValeurs,
                    "Suppression de la catégorie de billets : {$categorie->nom_categorie}"
                );

                $categorie->delete();

                return null;
            }, 3);

            if ($erreur !== null) {
                return back()->with('error', $erreur);
            }
        } catch (QueryException $e) {
            return back()->with(
                'error',
                'Impossible de supprimer cette catégorie car elle est liée à d’autres données.'
            );
        }

        return redirect()
            ->route('categories-billets.index')
            ->with('success', 'Catégorie supprimée avec succès.');
    }

    /**
     * Vérifier que l'utilisateur est administrateur ou propriétaire
     * organisateur de l'événement.
     */
    private function verifierAccesEvenement(Evenement $evenement): void
    {
        $user = request()->user();

        $estAdmin = $user->roles()
            ->where('libelle_role', 'administrateur')
            ->exists();

        $estOrganisateur = $user->roles()
            ->where('libelle_role', 'organisateur')
            ->exists();

        $estProprietaire = $evenement->id_organisateur == $user->id;

        abort_unless(
            $estAdmin || ($estOrganisateur && $estProprietaire),
            403,
            'Vous n’êtes pas autorisé à gérer les catégories de cet événement.'
        );
    }
}
