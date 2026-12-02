<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use App\Services\JournalAuditService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class UtilisateurRoleController extends Controller
{
    /**
     * Liste des utilisateurs et de leurs rôles.
     */
    public function index(): View
    {
        $this->requireRole('administrateur');

        $utilisateurs = User::with('roles')->paginate(10);

        return view('utilisateur_roles.index', compact('utilisateurs'));
    }

    /**
     * Formulaire d'attribution d'un rôle.
     */
    public function create(): View
    {
        $this->requireRole('administrateur');

        $utilisateurs = User::orderBy('nom')->get();
        $roles = Role::orderBy('libelle_role')->get();

        return view('utilisateur_roles.create', compact('utilisateurs', 'roles'));
    }

    /**
     * Détails des rôles d'un utilisateur.
     */
    public function show(User $utilisateur): View
    {
        $this->requireRole('administrateur');

        $utilisateur->load('roles');

        return view('utilisateur_roles.show', compact('utilisateur'));
    }

    /**
     * Retourne les informations à conserver dans le journal d'audit.
     */
    private function champsAudit(User $utilisateur, Role $role): array
    {
        return [
            'id_utilisateur' => $utilisateur->id,
            'nom' => $utilisateur->nom,
            'prenom' => $utilisateur->prenom,
            'email' => $utilisateur->email,

            'id_role' => $role->id_role,
            'libelle_role' => $role->libelle_role,
        ];
    }

    /**
     * Attribuer un rôle à un utilisateur.
     */
    public function store(Request $request): RedirectResponse
    {
        $this->requireRole('administrateur');

        $data = $request->validate([
            'id_utilisateur' => ['required', 'exists:users,id'],
            'id_role' => ['required', 'exists:role,id_role'],
        ]);

        $utilisateur = User::findOrFail($data['id_utilisateur']);
        $role = Role::findOrFail($data['id_role']);

        // Vérifier si l'utilisateur possède déjà ce rôle.
        if (
            $utilisateur->roles()
                ->where('role.id_role', $role->id_role)
                ->exists()
        ) {
            return back()->with('error', 'Cet utilisateur possède déjà ce rôle.');
        }

        DB::transaction(function () use ($utilisateur, $role) {

            // Attribution du rôle.
            $utilisateur->roles()->attach($role->id_role, [
                'date_attribution' => now(),
            ]);

            // Enregistrement dans le journal d'audit.
            JournalAuditService::creation(
                'utilisateur_roles',
                (int) $utilisateur->id,
                $this->champsAudit($utilisateur, $role),
                'Attribution du rôle "' . $role->libelle_role .
                '" à l’utilisateur "' . $utilisateur->nom . ' ' .
                $utilisateur->prenom . '".'
            );
        });

        return back()->with('success', 'Rôle attribué avec succès.');
    }

    /**
     * Retirer un rôle à un utilisateur.
     */
    public function destroy(Request $request, User $utilisateur): RedirectResponse
    {
        $this->requireRole('administrateur');

        $data = $request->validate([
            'id_role' => ['required', 'exists:role,id_role'],
        ]);

        $role = Role::findOrFail($data['id_role']);

        // Vérifier que l'utilisateur possède bien ce rôle.
        if (
            !$utilisateur->roles()
                ->where('role.id_role', $role->id_role)
                ->exists()
        ) {
            return back()->with('error', 'Cet utilisateur ne possède pas ce rôle.');
        }

        // Empêcher le retrait du dernier rôle administrateur.
        if (
            $utilisateur->roles()->count() === 1
            && $role->libelle_role === 'administrateur'
        ) {
            return back()->with(
                'error',
                'Impossible de retirer le dernier rôle administrateur de cet utilisateur.'
            );
        }

        DB::transaction(function () use ($utilisateur, $role) {

            // Capturer les informations avant le retrait.
            $anciennesValeurs = $this->champsAudit($utilisateur, $role);

            // Retirer le rôle.
            $utilisateur->roles()->detach($role->id_role);

            // Enregistrer le retrait dans le journal d'audit.
            JournalAuditService::suppression(
                'utilisateur_roles',
                (int) $utilisateur->id,
                $anciennesValeurs,
                'Retrait du rôle "' . $role->libelle_role .
                '" à l’utilisateur "' . $utilisateur->nom . ' ' .
                $utilisateur->prenom . '".'
            );
        });

        return back()->with('success', 'Rôle retiré avec succès.');
    }
}
