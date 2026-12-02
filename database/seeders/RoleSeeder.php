<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('role')->insert([
            [
                'libelle_role' => 'super_admin',
                'description' => 'super admin de la plateforme',
            ],
            [
                'libelle_role' => 'administrateur',
                'description' => 'Administration de la plateforme',
            ],
            [
                'libelle_role' => 'organisateur',
                'description' => 'Gestion des evenements et consultation des ventes',
            ],
            [
                'libelle_role' => 'client',
                'description' => 'Consultation des evenements et achat de billets',
            ],
            [
                'libelle_role' => 'agent_controle',
                'description' => 'Verification des billets aux entrees',
            ],
        ]);
    }
}
