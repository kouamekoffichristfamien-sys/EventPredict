<?php

namespace App\Http\Controllers;

use App\Models\Evenement;
use App\Models\User;
use App\Services\StockService;
use App\Services\JournalAuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class EvenementController extends Controller
{
    public function __construct(private StockService $stock)
    {
    }

    /**
     * Règles de validation communes (création / modification).
     * Les données IA sont facultatives.
     */
    private function regles(): array
    {
        return [
            'id_organisateur' => ['nullable', 'integer', 'exists:users,id'],
            'titre' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
            'type_evenement' => ['required', 'string', 'max:80'],
            'ville' => ['required', 'string', 'max:120'],
            'lieu' => ['required', 'string', 'max:180'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'date_debut' => ['required', 'date'],
            'date_fin' => ['required', 'date', 'after:date_debut'],
            'capacite' => ['required', 'integer', 'min:1'],
            'artiste_populaire' => ['sometimes', 'boolean'],
            'prix_moyen_fcfa' => ['nullable', 'numeric', 'min:0'],
            'jours_promo' => ['nullable', 'integer', 'min:0', 'max:3650'],
        ];
    }

    /**
     * Champs conservés dans le journal d'audit.
     */
    private function champsAudit(): array
    {
        return [
            'id_evenement',
            'id_organisateur',
            'titre',
            'description',
            'type_evenement',
            'ville',
            'lieu',
            'image',
            'date_debut',
            'date_fin',
            'capacite',
            'artiste_populaire',
            'prix_moyen_fcfa',
            'jours_promo',
            'statut',
        ];
    }

    /**
     * Consulter, rechercher et filtrer les événements.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $query = Evenement::with('organisateur');

        $estAdmin = $user && $this->isAdmin();
        $estOrganisateur = $user && $this->isOrganizer();

        if (!$estAdmin) {
            $query->where(function ($q) use ($user, $estOrganisateur) {
                $q->where('statut', 'publie');

                if ($estOrganisateur) {
                    $q->orWhere('id_organisateur', $user->id);
                }
            });
        }

        $recherche = trim((string) $request->input('q', ''));

        if ($recherche !== '') {
            $query->where(function ($q) use ($recherche) {
                $q->where('titre', 'like', "%{$recherche}%")
                    ->orWhere('description', 'like', "%{$recherche}%")
                    ->orWhere('lieu', 'like', "%{$recherche}%");
            });
        }

        if ($request->filled('ville')) {
            $query->where('ville', $request->string('ville'));
        }

        if ($request->filled('type')) {
            $query->where('type_evenement', $request->string('type'));
        }

        if ($request->filled('date_debut')) {
            $query->whereDate('date_debut', '>=', $request->date('date_debut'));
        }

        if ($request->filled('date_fin')) {
            $query->whereDate('date_debut', '<=', $request->date('date_fin'));
        }

        if (
            ($estAdmin || $estOrganisateur)
            && $request->filled('statut')
            && in_array($request->input('statut'), [
                'brouillon',
                'publie',
                'annule',
                'termine',
            ], true)
        ) {
            $query->where('statut', $request->input('statut'));
        }

        $evenements = $query
            ->orderByDesc('date_creation')
            ->paginate(10)
            ->withQueryString();

        $villes = Evenement::where('statut', 'publie')
            ->distinct()
            ->orderBy('ville')
            ->pluck('ville');

        $types = Evenement::where('statut', 'publie')
            ->distinct()
            ->orderBy('type_evenement')
            ->pluck('type_evenement');

        return view('evenements.index', [
            'items' => $evenements,
            'evenements' => $evenements,
            'villes' => $villes,
            'types' => $types,
        ]);
    }

    public function create(): View
    {
        $organisateurs = $this->isAdmin()
            ? $this->listeOrganisateurs()
            : collect();

        return view('evenements.create', compact('organisateurs'));
    }

    /**
     * Créer un événement.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->regles());
        $user = $request->user();

        if ($this->isAdmin()) {
            $organisateurId = $data['id_organisateur'] ?? null;

            if (!$organisateurId) {
                return back()->withInput()->withErrors([
                    'id_organisateur' => 'Veuillez choisir un organisateur.',
                ]);
            }

            if (!$this->estOrganisateurActif((int) $organisateurId)) {
                return back()->withInput()->withErrors([
                    'id_organisateur' => 'Le compte sélectionné doit être un organisateur actif.',
                ]);
            }
        } else {
            $organisateurId = $user->id;
        }

        $data['id_organisateur'] = $organisateurId;
        $data['statut'] = 'brouillon';
        $data['artiste_populaire'] = $request->boolean('artiste_populaire');
        $data['date_creation'] = now();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('evenements', 'public');
        } else {
            unset($data['image']);
        }

        $evenement = DB::transaction(function () use ($data) {
            $evenement = Evenement::create($data);

            JournalAuditService::creation(
                'evenement',
                (int) $evenement->id_evenement,
                $evenement->fresh()->only($this->champsAudit()),
                "Création de l'événement : {$evenement->titre}"
            );

            return $evenement;
        });

        return redirect()
            ->route('evenements.index')
            ->with('success', 'Événement créé en brouillon.');
    }

    /**
     * Consulter un événement.
     */
    public function show(Evenement $evenement): View
    {
        $user = request()->user();

        if ($evenement->statut !== 'publie') {
            abort_unless($user, 403);

            $autorise = $this->isAdmin()
                || ($this->isOrganizer() && $this->ownsEvent($evenement))
                || ($this->isAgent() && $this->eventIsAssigned($evenement->id_evenement));

            abort_unless($autorise, 403);
        }

        $evenement->load(['organisateur', 'categoriesBillets']);

        return view('evenements.show', compact('evenement'));
    }

    /**
     * Afficher le formulaire de modification.
     */
    public function edit(Evenement $evenement): View
    {
        $this->verifierDroitModification($evenement);

        abort_if(
            in_array($evenement->statut, ['annule', 'termine'], true),
            403,
            'Un événement annulé ou terminé ne peut plus être modifié.'
        );

        $organisateurs = $this->isAdmin()
            ? $this->listeOrganisateurs()
            : collect();

        return view('evenements.edit', compact('evenement', 'organisateurs'));
    }

    /**
     * Modifier un événement : publier, annuler ou mettre à jour ses informations.
     */
    public function update(Request $request, Evenement $evenement): RedirectResponse
    {
        $this->verifierDroitModification($evenement);

        abort_if(
            in_array($evenement->statut, ['annule', 'termine'], true),
            403,
            'Un événement annulé ou terminé ne peut plus être modifié.'
        );

        $regles = $this->regles();
        $regles['statut'] = ['sometimes', 'in:brouillon,publie,annule,termine'];

        $data = $request->validate($regles);

        $estAdmin = $this->isAdmin();
        $nouveauStatut = $evenement->statut;
        $nouvelOrganisateur = null;

        if ($estAdmin) {
            if (!empty($data['id_organisateur'])) {
                if (!$this->estOrganisateurActif((int) $data['id_organisateur'])) {
                    return back()->withInput()->withErrors([
                        'id_organisateur' => 'Le compte sélectionné doit être un organisateur actif.',
                    ]);
                }

                $nouvelOrganisateur = (int) $data['id_organisateur'];
            }

            $nouveauStatut = $data['statut'] ?? $evenement->statut;

            if ($evenement->statut === 'publie' && $nouveauStatut === 'brouillon') {
                return back()->withInput()->withErrors([
                    'statut' => 'Un événement publié ne peut plus revenir en brouillon.',
                ]);
            }
        } else {
            unset($data['id_organisateur']);

            if (isset($data['statut'])) {
                $nouveauStatut = $data['statut'];

                $transitionAutorisee =
                    $nouveauStatut === $evenement->statut
                    || ($evenement->statut === 'brouillon' && $nouveauStatut === 'publie')
                    || ($evenement->statut === 'publie' && $nouveauStatut === 'annule');

                if (!$transitionAutorisee) {
                    return back()->withInput()->withErrors([
                        'statut' => 'Cette transition de statut n’est pas autorisée.',
                    ]);
                }
            }
        }

        $ancienStatut = $evenement->statut;

        $erreur = DB::transaction(function () use (
            $request,
            $evenement,
            $data,
            $nouveauStatut,
            $ancienStatut,
            $nouvelOrganisateur
        ) {
            $evenement = Evenement::whereKey($evenement->id_evenement)
                ->lockForUpdate()
                ->firstOrFail();

            // Sauvegarder les anciennes valeurs avant modification.
            $anciennesValeurs = $evenement->only($this->champsAudit());

            $alloue = (int) $evenement->categoriesBillets()->sum('quantite_totale');

            if ((int) $data['capacite'] < $alloue) {
                return "La capacité ne peut pas être inférieure à la somme des quantités des catégories de billets ({$alloue}).";
            }

            $engage = (int) $evenement->categoriesBillets()
                ->selectRaw('COALESCE(SUM(quantite_reservee + quantite_vendue), 0) as total')
                ->value('total');

            if ((int) $data['capacite'] < $engage) {
                return "La capacité ne peut pas être inférieure aux {$engage} billet(s) déjà réservés ou vendus.";
            }

            unset($data['statut'], $data['image'], $data['id_organisateur']);

            $data['artiste_populaire'] = $request->boolean('artiste_populaire');

            if ($request->hasFile('image')) {
                $ancienneImage = $evenement->image;
                $data['image'] = $request->file('image')->store('evenements', 'public');

                // La suppression de l'ancienne image intervient après validation.
                if ($ancienneImage) {
                    Storage::disk('public')->delete($ancienneImage);
                }
            }

            $evenement->fill($data);

            if ($nouvelOrganisateur !== null) {
                $evenement->id_organisateur = $nouvelOrganisateur;
            }

            $evenement->statut = $nouveauStatut;
            $evenement->save();

            // Récupérer les nouvelles valeurs après modification.
            $evenement->refresh();
            $nouvellesValeurs = $evenement->only($this->champsAudit());

            // Journaliser la modification.
            JournalAuditService::modification(
                'evenement',
                (int) $evenement->id_evenement,
                $anciennesValeurs,
                $nouvellesValeurs,
                "Modification de l'événement : {$evenement->titre}"
            );

            // Annulation : réservations libérées et billets invalidés.
            if ($nouveauStatut === 'annule' && $ancienStatut !== 'annule') {
                $this->stock->annulerEvenement($evenement);
            }

            return null;
        }, 3);

        if ($erreur !== null) {
            return back()->withInput()->withErrors([
                'capacite' => $erreur,
            ]);
        }

        $message = 'Événement modifié avec succès.';

        if ($nouveauStatut === 'annule' && $ancienStatut !== 'annule') {
            $message = 'Événement annulé. Les billets ont été invalidés et les réservations libérées. '
                . 'Aucun remboursement automatique n’est effectué : informez les clients et traitez '
                . 'les remboursements manuellement.';
        }

        return redirect()
            ->route('evenements.index')
            ->with('success', $message);
    }

    /**
     * Supprimer un événement.
     * Un organisateur ne peut supprimer que son propre brouillon.
     */
    public function destroy(Evenement $evenement): RedirectResponse
    {
        if (!$this->isAdmin()) {
            abort_unless(
                $this->isOrganizer()
                    && $this->ownsEvent($evenement)
                    && $evenement->statut === 'brouillon',
                403,
                'Vous ne pouvez supprimer que vos propres brouillons.'
            );
        }

        if ($evenement->categoriesBillets()->exists()) {
            return back()->with(
                'error',
                'Cet événement possède des catégories de billets. Annulez-le plutôt que de le supprimer.'
            );
        }

        try {
            DB::transaction(function () use ($evenement) {
                $evenement = Evenement::whereKey($evenement->id_evenement)
                    ->lockForUpdate()
                    ->firstOrFail();

                $image = $evenement->image;

                // Sauvegarder les données avant suppression.
                $anciennesValeurs = $evenement->only($this->champsAudit());

                JournalAuditService::suppression(
                    'evenement',
                    (int) $evenement->id_evenement,
                    $anciennesValeurs,
                    "Suppression de l'événement : {$evenement->titre}"
                );

                $evenement->delete();

                if ($image) {
                    Storage::disk('public')->delete($image);
                }
            });
        } catch (\Illuminate\Database\QueryException $e) {
            return back()->with(
                'error',
                'Impossible de supprimer cet événement car il est lié à d’autres données.'
            );
        }

        return redirect()
            ->route('evenements.index')
            ->with('success', 'Événement supprimé avec succès.');
    }

    /**
     * Vérifier les droits de modification.
     */
    private function verifierDroitModification(Evenement $evenement): void
    {
        abort_unless(
            $this->isAdmin() || ($this->isOrganizer() && $this->ownsEvent($evenement)),
            403,
            'Vous n’êtes pas autorisé à modifier cet événement.'
        );
    }

    /**
     * Liste des organisateurs actifs.
     */
    private function listeOrganisateurs()
    {
        return User::where('statut_compte', 'actif')
            ->whereHas('roles', fn ($q) => $q->where('libelle_role', 'organisateur'))
            ->orderBy('nom')
            ->get();
    }

    /**
     * Vérifier qu'un utilisateur est un organisateur actif.
     */
    private function estOrganisateurActif(int $idUtilisateur): bool
    {
        return User::where('id', $idUtilisateur)
            ->where('statut_compte', 'actif')
            ->whereHas('roles', fn ($q) => $q->where('libelle_role', 'organisateur'))
            ->exists();
    }
}
