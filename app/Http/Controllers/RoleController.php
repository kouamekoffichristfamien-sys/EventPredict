<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Services\JournalAuditService;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RoleController extends Controller
{
    /**
     * Informations d'un rôle à enregistrer dans le journal d'audit.
     */
    private function champsAudit(Role $role): array
    {
        return [
            'id_role' => $role->id_role,
            'libelle_role' => $role->libelle_role,
            'description' => $role->description,
        ];
    }

    /**
     * Afficher la liste des rôles.
     */
    public function index(): View
    {
        $this->requireRole('administrateur');

        $roles = Role::orderBy('id_role')->paginate(10);

        return view('roles.index', [
            'items' => $roles,
            'roles' => $roles,
        ]);
    }

    /**
     * Afficher le formulaire de création.
     */
    public function create(): View
    {
        $this->requireRole('administrateur');

        return view('roles.create');
    }

    /**
     * Enregistrer un nouveau rôle.
     */
    public function store(Request $request): RedirectResponse
    {
        $this->requireRole('administrateur');

        $data = $request->validate([
            'libelle_role' => [
                'required',
                'string',
                'max:50',
                'unique:role,libelle_role',
            ],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($data) {

            $role = Role::create($data);

            // Enregistrer la création dans le journal d'audit.
            JournalAuditService::creation(
                'roles',
                (int) $role->id_role,
                $this->champsAudit($role),
                'Création d’un nouveau rôle.'
            );
        });

        return redirect()
            ->route('roles.index')
            ->with('success', 'Rôle créé avec succès.');
    }

    /**
     * Afficher les détails d'un rôle.
     */
    public function show(Role $role): View
    {
        $this->requireRole('administrateur');

        $role->load('utilisateurs');

        return view('roles.show', compact('role'));
    }

    /**
     * Afficher le formulaire de modification.
     */
    public function edit(Role $role): View
    {
        $this->requireRole('administrateur');

        return view('roles.edit', compact('role'));
    }

    /**
     * Modifier un rôle.
     */
    public function update(
        Request $request,
        Role $role
    ): RedirectResponse {

        $this->requireRole('administrateur');

        $data = $request->validate([
            'libelle_role' => [
                'required',
                'string',
                'max:50',
                Rule::unique('role', 'libelle_role')
                    ->ignore($role->id_role, 'id_role'),
            ],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($data, $role) {

            // Verrouiller le rôle pendant la modification.
            $role = Role::whereKey($role->id_role)
                ->lockForUpdate()
                ->firstOrFail();

            // Conserver les anciennes valeurs.
            $anciennesValeurs = $this->champsAudit($role);

            $role->update($data);

            // Récupérer les nouvelles valeurs.
            $nouvellesValeurs = $this->champsAudit($role);

            // Enregistrer la modification dans le journal d'audit.
            JournalAuditService::modification(
                'roles',
                (int) $role->id_role,
                $anciennesValeurs,
                $nouvellesValeurs,
                'Modification d’un rôle.'
            );
        });

        return redirect()
            ->route('roles.index')
            ->with('success', 'Rôle modifié avec succès.');
    }

    /**
     * Supprimer un rôle.
     */
    public function destroy(Role $role): RedirectResponse
    {
        $this->requireRole('administrateur');

        try {
            DB::transaction(function () use ($role) {

                // Verrouiller le rôle pendant la suppression.
                $role = Role::whereKey($role->id_role)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Empêcher la suppression d'un rôle attribué.
                if ($role->utilisateurs()->exists()) {
                    throw new \RuntimeException(
                        'Ce rôle est attribué à des utilisateurs et ne peut pas être supprimé.'
                    );
                }

                // Conserver les informations avant suppression.
                $anciennesValeurs = $this->champsAudit($role);

                // Enregistrer la suppression avant de supprimer le rôle.
                JournalAuditService::suppression(
                    'roles',
                    (int) $role->id_role,
                    $anciennesValeurs,
                    'Suppression d’un rôle.'
                );

                $role->delete();
            });

        } catch (\RuntimeException $e) {

            return back()->with('error', $e->getMessage());

        } catch (QueryException $e) {

            return back()->with(
                'error',
                'Impossible de supprimer ce rôle car il est encore utilisé dans la base de données.'
            );
        }

        return redirect()
            ->route('roles.index')
            ->with('success', 'Rôle supprimé avec succès.');
    }
}
