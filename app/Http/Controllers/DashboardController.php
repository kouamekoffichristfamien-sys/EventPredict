<?php

namespace App\Http\Controllers;

use App\Models\Billet;
use App\Models\Commande;
use App\Models\ControleBillet;
use App\Models\Evenement;
use App\Models\Paiement;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        abort_unless(auth()->check(), 403);

        $utilisateur = auth()->user();

        // Identification des rôles
        $admin = $this->isAdmin();
        $organizer = $this->isOrganizer();
        $client = $this->isClient();
        $agent = $this->isAgent();

        // Client uniquement : aucun autre rôle associé
        $isClientOnly = $client && !$admin && !$organizer && !$agent;

        /*
        |--------------------------------------------------------------------------
        | UTILISATEURS
        |--------------------------------------------------------------------------
        */

        $nombreUtilisateurs = $admin
            ? User::count()
            : null;

        /*
        |--------------------------------------------------------------------------
        | ÉVÉNEMENTS
        |--------------------------------------------------------------------------
        */

        $evenementsQuery = Evenement::query();

        // Organisateur : uniquement ses événements
        if ($organizer && !$admin) {
            $evenementsQuery->where(
                'id_organisateur',
                $utilisateur->id
            );
        }

        // Agent : uniquement les événements auxquels il est affecté
        if ($agent && !$admin && !$organizer) {
            $evenementsQuery->whereHas(
                'affectationsAgents',
                fn ($q) => $q->where(
                    'id_utilisateur',
                    $utilisateur->id
                )
            );
        }

        // Client : uniquement les événements publiés
        if ($isClientOnly) {
            $evenementsQuery->where('statut', 'publie');
        }

        $nombreEvenements = (clone $evenementsQuery)->count();

        /*
        |--------------------------------------------------------------------------
        | COMMANDES
        |--------------------------------------------------------------------------
        */

        $commandesQuery = Commande::query();

        // Client : uniquement ses propres commandes
        if ($client && !$admin && !$organizer) {
            $commandesQuery->where(
                'id_client',
                $utilisateur->id
            );
        }

        // Organisateur : commandes contenant des billets de ses événements
        if ($organizer && !$admin) {
            $commandesQuery->whereHas(
                'lignes.categorieBillet.evenement',
                fn ($q) => $q->where(
                    'id_organisateur',
                    $utilisateur->id
                )
            );
        }

        $nombreCommandes = ($admin || $organizer || $client)
            ? (clone $commandesQuery)->count()
            : null;

        // Dernières commandes accessibles selon le rôle
        $dernieresCommandes = ($admin || $organizer || $client)
            ? (clone $commandesQuery)
                ->with('client')
                ->latest('date_commande')
                ->limit(5)
                ->get()
            : collect();

        /*
        |--------------------------------------------------------------------------
        | BILLETS
        |--------------------------------------------------------------------------
        */

        // Administration : nombre global de billets valides
        $nombreBilletsValides = $admin
            ? Billet::where('statut_billet', 'valide')->count()
            : null;

       // Client : nombre de ses propres billets
$nombreBilletsClient = $isClientOnly
    ? Billet::whereHas(
        'ligneCommande.commande',
        fn ($q) => $q->where(
            'id_client',
            $utilisateur->id
        )
    )->count()
    : null;

        /*
        |--------------------------------------------------------------------------
        | PAIEMENTS
        |--------------------------------------------------------------------------
        */

        // Indicateur financier réservé à l'administration
        $montantPaiementsReussis = $admin
            ? Commande::where('statut_commande', 'payee')
                ->join(
                    'paiement',
                    'paiement.id_commande',
                    '=',
                    'commande.id_commande'
                )
                ->where('paiement.statut_paiement', 'reussi')
                ->sum('paiement.montant')
            : null;

        /*
        |--------------------------------------------------------------------------
        | ÉVÉNEMENTS AFFICHÉS SUR LE DASHBOARD
        |--------------------------------------------------------------------------
        */

        $evenementsDashboardQuery = clone $evenementsQuery;

        $evenementsDashboardQuery->where('statut', 'publie');

        if ($isClientOnly) {
            // Client : tous les événements publiés, passés et à venir
            $prochainsEvenements = $evenementsDashboardQuery
                ->orderBy('date_debut')
                ->get();
        } else {
            // Autres rôles : les cinq prochains événements publiés accessibles
            $prochainsEvenements = $evenementsDashboardQuery
                ->where('date_debut', '>=', now())
                ->orderBy('date_debut')
                ->limit(5)
                ->get();
        }

        /*
        |--------------------------------------------------------------------------
        | STATISTIQUES ORGANISATEUR
        |--------------------------------------------------------------------------
        */

        $totauxOrganisateur = null;
        $statsEvenements = collect();

        if ($organizer && !$admin) {
            $evenements = Evenement::where(
                'id_organisateur',
                $utilisateur->id
            )
                ->with([
                    'categoriesBillets',
                    'predictions' => fn ($q) => $q->latest('date_prediction')
                ])
                ->orderByDesc('date_debut')
                ->get();

            $statsEvenements = $evenements->map(
                function (Evenement $evenement) {
                    $categories = $evenement->categoriesBillets;

                    $vendus = (int) $categories->sum('quantite_vendue');
                    $reserves = (int) $categories->sum('quantite_reservee');
                    $total = (int) $categories->sum('quantite_totale');

                    // Ventes réellement constatées
                    $montant = (float) Paiement::where(
                        'statut_paiement',
                        'reussi'
                    )
                        ->whereHas('commande', function ($q) use ($categories) {
                            $q->where('statut_commande', 'payee')
                                ->whereHas(
                                    'lignes',
                                    fn ($l) => $l->whereIn(
                                        'id_categorie',
                                        $categories->pluck('id_categorie')
                                    )
                                );
                        })
                        ->sum('montant');

                    // Dernière prédiction IA
                    $prediction = $evenement->predictions->first();

                    return [
                        'evenement' => $evenement,
                        'billets_vendus' => $vendus,
                        'billets_reserves' => $reserves,
                        'billets_disponibles' => max(
                            0,
                            $total - $vendus - $reserves
                        ),
                        'montant_ventes_fcfa' => $montant,
                        'prediction' => $prediction,
                    ];
                }
            );

            $totauxOrganisateur = [
                'evenements' => $evenements->count(),

                'billets_vendus' => $statsEvenements->sum(
                    'billets_vendus'
                ),

                'billets_disponibles' => $statsEvenements
                    ->filter(
                        fn ($s) => $s['evenement']->statut === 'publie'
                    )
                    ->sum('billets_disponibles'),

                'montant_ventes_fcfa' => $statsEvenements->sum(
                    'montant_ventes_fcfa'
                ),
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | STATISTIQUES AGENT DE CONTRÔLE
        |--------------------------------------------------------------------------
        */

        $statsAgent = null;

        if ($agent) {
            $statsAgent = [
                'evenements_affectes' => Evenement::whereHas(
                    'affectationsAgents',
                    fn ($q) => $q->where(
                        'id_utilisateur',
                        $utilisateur->id
                    )
                )->count(),

                'controles_aujourdhui' => ControleBillet::where(
                    'id_agent',
                    $utilisateur->id
                )
                    ->whereDate('date_controle', today())
                    ->count(),

                'acceptes' => ControleBillet::where(
                    'id_agent',
                    $utilisateur->id
                )
                    ->where('resultat_controle', 'accepte')
                    ->count(),

                'refuses' => ControleBillet::where(
                    'id_agent',
                    $utilisateur->id
                )
                    ->where('resultat_controle', 'refuse')
                    ->count(),
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | TRANSMISSION À LA VUE
        |--------------------------------------------------------------------------
        */

        return view('dashboard', compact(
            'admin',
            'organizer',
            'client',
            'agent',
            'isClientOnly',
            'nombreUtilisateurs',
            'nombreEvenements',
            'nombreCommandes',
            'nombreBilletsValides',
            'nombreBilletsClient',
            'montantPaiementsReussis',
            'dernieresCommandes',
            'prochainsEvenements',
            'totauxOrganisateur',
            'statsEvenements',
            'statsAgent'
        ));
    }
}
