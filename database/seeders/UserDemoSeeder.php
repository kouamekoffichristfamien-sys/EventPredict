<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserDemoSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            [
                'nom' => 'Administrateur',
                'prenom' => 'Demo',
                'telephone' => '0700000000',
                'email' => 'admin.eventpredict@example.com',
                'password' => 'AdminDemo!2026',
                'role' => 'administrateur',
            ],
            [
                'nom' => 'Organisateur',
                'prenom' => 'Demo',
                'telephone' => '0700000001',
                'email' => 'organisateur.eventpredict@example.com',
                'password' => 'OrganDemo!2026',
                'role' => 'organisateur',
            ],
            [
                'nom' => 'Client',
                'prenom' => 'Demo',
                'telephone' => '0700000002',
                'email' => 'client.eventpredict@example.com',
                'password' => 'ClientDemo!2026',
                'role' => 'client',
            ],
            [
                'nom' => 'Agent',
                'prenom' => 'Demo',
                'telephone' => '0700000003',
                'email' => 'agent.eventpredict@example.com',
                'password' => 'AgentDemo!2026',
                'role' => 'agent_controle',
            ],
        ];

        foreach ($accounts as $account) {
            DB::table('users')->updateOrInsert(
                ['email' => $account['email']],
                [
                    'nom' => $account['nom'],
                    'prenom' => $account['prenom'],
                    'password' => Hash::make($account['password']),
                    'telephone' => $account['telephone'],
                    'statut_compte' => 'actif',
                    'date_creation' => now(),
                ]
            );

            $userId = DB::table('users')
                ->where('email', $account['email'])
                ->value('id');

            $roleId = DB::table('role')
                ->where('libelle_role', $account['role'])
                ->value('id_role');

            if (!$userId || !$roleId) {
                throw new \RuntimeException(
                    "Utilisateur ou rôle introuvable pour : {$account['email']} "
                    . "(rôle : {$account['role']})"
                );
            }

            DB::table('utilisateur_role')->updateOrInsert(
                [
                    'id_utilisateur' => $userId,
                    'id_role' => $roleId,
                ],
                [
                    'date_attribution' => now(),
                ]
            );
        }
    }
}
