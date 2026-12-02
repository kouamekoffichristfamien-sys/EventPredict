<?php

namespace App\Services;

use App\Models\JournalAudit;
use Illuminate\Support\Facades\Auth;

class JournalAuditService
{
    /**
     * Enregistre une création.
     */
    public static function creation(
        string $module,
        int $idElement,
        array $nouvellesValeurs,
        ?string $description = null
    ): void {
        self::enregistrer(
            'creation',
            $module,
            $idElement,
            null,
            $nouvellesValeurs,
            $description
        );
    }

    /**
     * Enregistre une modification.
     */
    public static function modification(
        string $module,
        int $idElement,
        array $anciennesValeurs,
        array $nouvellesValeurs,
        ?string $description = null
    ): void {
        self::enregistrer(
            'modification',
            $module,
            $idElement,
            $anciennesValeurs,
            $nouvellesValeurs,
            $description
        );
    }

    /**
     * Enregistre une suppression.
     */
    public static function suppression(
        string $module,
        int $idElement,
        array $anciennesValeurs,
        ?string $description = null
    ): void {
        self::enregistrer(
            'suppression',
            $module,
            $idElement,
            $anciennesValeurs,
            null,
            $description
        );
    }

    /**
     * Méthode centrale d'enregistrement.
     */
    private static function enregistrer(
        string $action,
        string $module,
        ?int $idElement = null,
        ?array $anciennesValeurs = null,
        ?array $nouvellesValeurs = null,
        ?string $description = null
    ): void {
        $utilisateur = Auth::user();

        // Aucun journal si personne n'est connecté.
        if (!$utilisateur) {
            return;
        }

        // Récupérer les rôles de l'auteur au moment de l'action.
        $roles = $utilisateur->roles()
            ->pluck('libelle_role');

        // Seuls l'administrateur et l'organisateur sont concernés.
        $rolesAutorises = $roles->intersect([
            'administrateur',
            'organisateur',
        ])->values();

        if ($rolesAutorises->isEmpty()) {
            return;
        }

        JournalAudit::create([
            'id_utilisateur' => $utilisateur->id,
            'role_utilisateur' => $rolesAutorises->implode(', '),

            'action' => $action,
            'module' => $module,
            'id_element' => $idElement,

            'anciennes_valeurs' => $anciennesValeurs,
            'nouvelles_valeurs' => $nouvellesValeurs,

            'description' => $description,

            'adresse_ip' => request()->ip(),
            'user_agent' => request()->userAgent(),

            // Date et heure de l'opération.
            'date_action' => now(),
        ]);
    }
}
