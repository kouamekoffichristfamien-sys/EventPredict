<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EvenementDemoSeeder extends Seeder
{
    public function run(): void
    {
        $organisateurId = DB::table('users')
            ->where('email', 'organisateur.eventpredict@example.com')
            ->value('id');

        if (!$organisateurId) {
            return;
        }

        $evenements = [
            [
                'titre' => 'Festival culturel de démonstration',
                'description' => 'Événement de démonstration pour tester EventPredict.',
                'type_evenement' => 'Festival',
                'ville' => 'Yamoussoukro',
                'lieu' => 'Espace culturel de démonstration',
                'date_debut' => now()->addDays(30)->setTime(16, 0),
                'date_fin' => now()->addDays(30)->setTime(23, 0),
                'capacite' => 500,
                'statut' => 'publie',
                'artiste_populaire' => false,
                'categories' => [
                    ['nom' => 'Standard', 'prix' => 2000, 'quantite' => 400],
                    ['nom' => 'VIP', 'prix' => 5000, 'quantite' => 100],
                ],
            ],
            [
                'titre' => 'Concert Live des Étoiles',
                'description' => 'Un grand concert réunissant plusieurs artistes populaires de la scène musicale ivoirienne.',
                'type_evenement' => 'Concert',
                'ville' => 'Abidjan',
                'lieu' => 'Palais de la Culture de Treichville',
                'date_debut' => now()->addDays(45)->setTime(18, 0),
                'date_fin' => now()->addDays(45)->setTime(23, 30),
                'capacite' => 1000,
                'statut' => 'publie',
                'artiste_populaire' => true,
                'categories' => [
                    ['nom' => 'Standard', 'prix' => 5000, 'quantite' => 700],
                    ['nom' => 'VIP', 'prix' => 15000, 'quantite' => 200],
                    ['nom' => 'VVIP', 'prix' => 30000, 'quantite' => 100],
                ],
            ],
            [
                'titre' => 'Salon de la Technologie et de l Innovation',
                'description' => 'Une rencontre dédiée aux innovations technologiques, aux startups, au numérique et à l intelligence artificielle.',
                'type_evenement' => 'Conférence',
                'ville' => 'Bouaké',
                'lieu' => 'Centre de conférences de Bouaké',
                'date_debut' => now()->addDays(60)->setTime(9, 0),
                'date_fin' => now()->addDays(60)->setTime(18, 0),
                'capacite' => 600,
                'statut' => 'publie',
                'artiste_populaire' => false,
                'categories' => [
                    ['nom' => 'Étudiant', 'prix' => 1000, 'quantite' => 300],
                    ['nom' => 'Standard', 'prix' => 3000, 'quantite' => 200],
                    ['nom' => 'VIP', 'prix' => 10000, 'quantite' => 100],
                ],
            ],
        ];

        foreach ($evenements as $data) {

            $eventId = DB::table('evenement')->updateOrInsert(
                [
                    'titre' => $data['titre'],
                    'id_organisateur' => $organisateurId,
                ],
                [
                    'description' => $data['description'],
                    'type_evenement' => $data['type_evenement'],
                    'ville' => $data['ville'],
                    'lieu' => $data['lieu'],
                    'date_debut' => $data['date_debut'],
                    'date_fin' => $data['date_fin'],
                    'capacite' => $data['capacite'],
                    'statut' => $data['statut'],
                    'artiste_populaire' => $data['artiste_populaire'],
                    'date_creation' => now(),
                ]
            );

            $eventId = DB::table('evenement')
                ->where('titre', $data['titre'])
                ->where('id_organisateur', $organisateurId)
                ->value('id_evenement');

            foreach ($data['categories'] as $categorie) {
                DB::table('categorie_billet')->updateOrInsert(
                    [
                        'id_evenement' => $eventId,
                        'nom_categorie' => $categorie['nom'],
                    ],
                    [
                        'description' => 'Catégorie '.$categorie['nom'].' pour '.$data['titre'],
                        'prix' => $categorie['prix'],
                        'quantite_totale' => $categorie['quantite'],
                        'date_creation' => now(),
                    ]
                );
            }
        }
    }
}
