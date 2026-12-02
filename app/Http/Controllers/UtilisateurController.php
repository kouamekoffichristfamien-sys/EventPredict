<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use App\Services\JournalAuditService;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UtilisateurController extends Controller
{
    /**
     * Retourne les informations d'un utilisateur à enregistrer
     * dans le journal d'audit.
     *
     * Le mot de passe est volontairement exclu.
     */
    private function champsAudit(User $utilisateur): array
    {
        return [
            'id_utilisateur' => $utilisateur->id,
            'nom' => $utilisateur->nom,
            'prenom' => $utilisateur->prenom,
            'email' => $utilisateur->email,
            'telephone' => $utilisateur->telephone,
            'statut_compte' => $utilisateur->statut_compte,
            'roles' => $utilisateur->roles()
                ->pluck('libelle_role')
                ->toArray(),
        ];
    }

    /**
     * Retourne les rôles autorisés pour la création d'un compte.
     */
    private function rolesAutorisables()
    {
        return Role::whereIn('libelle_role', [
            'administrateur',
            'organisateur',
            'agent_controle',
        ])->orderBy('libelle_role')->get();
    }

    /**
     * Afficher la liste des utilisateurs.
     */
    public function index(): View
    {
        $this->requireRole('administrateur');

        $utilisateurs = User::with('roles')
            ->orderByDesc('id')
            ->paginate(10);

        return view('utilisateurs.index', [
            'items' => $utilisateurs,
            'utilisateurs' => $utilisateurs,
        ]);
    }

    /**
     * Afficher le formulaire de création.
     */
    public function create(): View
    {
        $this->requireRole('administrateur');

        $roles = $this->rolesAutorisables();

        return view('utilisateurs.create', compact('roles'));
    }

    /**
     * Enregistrer un nouvel utilisateur.
     *
     * Le rôle initial est choisi par l'administrateur.
     */
    public function store(Request $request): RedirectResponse
    {
        $this->requireRole('administrateur');

        // Récupérer les identifiants des rôles autorisés.
        $rolesAutorises = $this->rolesAutorisables()
            ->pluck('id_role')
            ->all();

        $validated = $request->validate([
            'nom' => [
                'required',
                'string',
                'max:255',
            ],

            'prenom' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'telephone' => [
                'required',
                'string',
                'max:30',
                'unique:users,telephone',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],

            'statut_compte' => [
                'required',
                Rule::in(['actif', 'inactif', 'suspendu']),
            ],

            'id_role' => [
                'required',
                'integer',
                Rule::in($rolesAutorises),
            ],
        ], [
            'id_role.required' => 'Veuillez sélectionner un rôle.',
            'id_role.in' => 'Le rôle sélectionné est invalide ou non autorisé.',
        ]);

        // Vérifier que le rôle sélectionné existe.
        $role = Role::findOrFail($validated['id_role']);

        DB::transaction(function () use ($validated, $role) {

            // Création du compte utilisateur.
            $utilisateur = User::create([
                'nom' => $validated['nom'],
                'prenom' => $validated['prenom'],
                'email' => $validated['email'],
                'telephone' => $validated['telephone'],
                'password' => $validated['password'],
                'statut_compte' => $validated['statut_compte'],
                'date_creation' => now(),
            ]);

            // Attribution du rôle initial.
            $utilisateur->roles()->attach($role->id_role, [
                'date_attribution' => now(),
            ]);

            // Charger le rôle attribué pour le journal d'audit.
            $utilisateur->load('roles');

            // Enregistrement de la création dans le journal d'audit.
            JournalAuditService::creation(
                'utilisateurs',
                (int) $utilisateur->id,
                $this->champsAudit($utilisateur),
                'Création d’un compte utilisateur avec le rôle "'
                    . $role->libelle_role . '".'
            );
        });

        return redirect()
            ->route('utilisateurs.index')
            ->with(
                'success',
                'Utilisateur créé avec le rôle '
                    . $role->libelle_role . ' avec succès.'
            );
    }

    /**
     * Afficher les détails d'un utilisateur.
     */
    public function show(User $utilisateur): View
    {
        $this->requireRole('administrateur');

        $utilisateur->load('roles');

        return view('utilisateurs.show', compact('utilisateur'));
    }

    /**
     * Afficher le formulaire de modification.
     */
    public function edit(User $utilisateur): View
    {
        $this->requireRole('administrateur');

        $utilisateur->load('roles');

        return view('utilisateurs.edit', compact('utilisateur'));
    }

    /**
     * Modifier un utilisateur.
     *
     * Les rôles ne sont pas modifiés ici.
     * Leur gestion reste dans UtilisateurRoleController.
     */
    public function update(
        Request $request,
        User $utilisateur
    ): RedirectResponse {

        $this->requireRole('administrateur');

        $validated = $request->validate([
            'nom' => [
                'required',
                'string',
                'max:255',
            ],

            'prenom' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($utilisateur->id),
            ],

            'telephone' => [
                'required',
                'string',
                'max:30',
                Rule::unique('users', 'telephone')->ignore($utilisateur->id),
            ],

            'statut_compte' => [
                'required',
                Rule::in(['actif', 'inactif', 'suspendu']),
            ],

            'password' => [
                'nullable',
                'string',
                'min:8',
                'confirmed',
            ],
        ]);

        // Empêcher la désactivation de son propre compte.
        if (
            $validated['statut_compte'] !== 'actif'
            && $utilisateur->statut_compte === 'actif'
            && Auth::id() == $utilisateur->id
        ) {
            return back()->withInput()->withErrors([
                'statut_compte' => 'Vous ne pouvez pas désactiver votre propre compte.',
            ]);
        }

        try {
            DB::transaction(function () use ($validated, $utilisateur) {

                // Verrouiller l'utilisateur pendant la modification.
                $utilisateur = User::whereKey($utilisateur->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Vérifier si le compte est administrateur.
                $estAdministrateur = $utilisateur->roles()
                    ->where('libelle_role', 'administrateur')
                    ->exists();

                // Empêcher la désactivation du dernier administrateur actif.
                if (
                    $estAdministrateur
                    && $utilisateur->statut_compte === 'actif'
                    && $validated['statut_compte'] !== 'actif'
                ) {
                    $autresAdminsActifs = User::where('statut_compte', 'actif')
                        ->where('id', '!=', $utilisateur->id)
                        ->whereHas('roles', function ($query) {
                            $query->where('libelle_role', 'administrateur');
                        })
                        ->count();

                    if ($autresAdminsActifs === 0) {
                        throw new \RuntimeException(
                            'Impossible de désactiver le dernier administrateur actif.'
                        );
                    }
                }

                // Conserver les anciennes valeurs avant modification.
                $anciennesValeurs = $this->champsAudit($utilisateur);

                $utilisateur->nom = $validated['nom'];
                $utilisateur->prenom = $validated['prenom'];
                $utilisateur->email = $validated['email'];
                $utilisateur->telephone = $validated['telephone'];
                $utilisateur->statut_compte = $validated['statut_compte'];

                // Modifier le mot de passe uniquement s'il est renseigné.
                if (!empty($validated['password'])) {
                    $utilisateur->password = $validated['password'];
                }

                $utilisateur->save();

                // Récupérer les nouvelles valeurs.
                $nouvellesValeurs = $this->champsAudit($utilisateur);

                // Enregistrer la modification dans le journal d'audit.
                JournalAuditService::modification(
                    'utilisateurs',
                    (int) $utilisateur->id,
                    $anciennesValeurs,
                    $nouvellesValeurs,
                    'Modification d’un compte utilisateur.'
                );
            });

        } catch (\RuntimeException $e) {

            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }

        return redirect()
            ->route('utilisateurs.index')
            ->with('success', 'Utilisateur modifié avec succès.');
    }

    /**
     * Supprimer un utilisateur.
     */
    public function destroy(User $utilisateur): RedirectResponse
    {
        $this->requireRole('administrateur');

        // Empêcher l'administrateur de supprimer son propre compte.
        if (Auth::id() == $utilisateur->id) {
            return back()->with(
                'error',
                'Vous ne pouvez pas supprimer votre propre compte.'
            );
        }

        try {
            DB::transaction(function () use ($utilisateur) {

                // Verrouiller l'utilisateur pendant la suppression.
                $utilisateur = User::whereKey($utilisateur->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Vérifier si le compte possède le rôle administrateur.
                $estAdministrateur = $utilisateur->roles()
                    ->where('libelle_role', 'administrateur')
                    ->exists();

                // Empêcher la suppression du dernier administrateur actif.
                if (
                    $estAdministrateur
                    && $utilisateur->statut_compte === 'actif'
                ) {
                    $nombreAutresAdministrateursActifs = User::where(
                        'statut_compte',
                        'actif'
                    )
                        ->where('id', '!=', $utilisateur->id)
                        ->whereHas('roles', function ($query) {
                            $query->where('libelle_role', 'administrateur');
                        })
                        ->count();

                    if ($nombreAutresAdministrateursActifs === 0) {
                        throw new \RuntimeException(
                            'Impossible de supprimer le dernier administrateur actif.'
                        );
                    }
                }

                // Conserver les informations avant suppression.
                $anciennesValeurs = $this->champsAudit($utilisateur);

                // Enregistrer la suppression avant de supprimer le compte.
                JournalAuditService::suppression(
                    'utilisateurs',
                    (int) $utilisateur->id,
                    $anciennesValeurs,
                    'Suppression d’un compte utilisateur.'
                );

                $utilisateur->delete();
            });

        } catch (\RuntimeException $e) {

            return back()->with('error', $e->getMessage());

        } catch (QueryException $e) {

            return back()->with(
                'error',
                'Impossible de supprimer cet utilisateur car il est lié à d’autres données. Désactivez son compte si nécessaire.'
            );
        }

        return redirect()
            ->route('utilisateurs.index')
            ->with('success', 'Utilisateur supprimé avec succès.');
    }
}
