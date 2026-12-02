
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EvenementController;
use App\Http\Controllers\CategorieBilletController;
use App\Http\Controllers\CommandeController;
use App\Http\Controllers\LigneCommandeController;
use App\Http\Controllers\PredictionController;
use App\Http\Controllers\PaiementController;
use App\Http\Controllers\BilletController;
use App\Http\Controllers\ControleBilletController;
use App\Http\Controllers\UtilisateurController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UtilisateurRoleController;
use App\Http\Controllers\AffectationAgentController;
use App\Http\Controllers\JournalAuditController;


/*
|--------------------------------------------------------------------------
| ROUTES PUBLIQUES
|--------------------------------------------------------------------------
*/

// Page d'accueil

/*
Route::get('/', function () {
    return redirect()->route('evenements.index');
});
*/
// Consultation publique des événements publiés
Route::get('/evenements', [EvenementController::class, 'index'])
    ->name('evenements.index');

// whereNumber : évite que « /evenements/create » soit pris pour un identifiant.
Route::get('/evenements/{evenement}', [EvenementController::class, 'show'])
    ->whereNumber('evenement')
    ->name('evenements.show');


Route::get('/', function () {
    return redirect()->route('login');
})->name('home');

// Route informative : ne valide et ne consomme jamais le billet.
Route::get('/billets/verification/{token}', function (string $token) {
    return response()->json([
        'message' => 'Présentez ce QR code à un agent de contrôle.',
    ]);
    })->where('token', '[A-Za-z0-9]+')
        ->name('billets.verification');

/*
|--------------------------------------------------------------------------
| ROUTES ACCESSIBLES APRÈS AUTHENTIFICATION
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');


    /*
    |--------------------------------------------------------------------------
    | PROFIL PERSONNEL
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    /* Route::delete('/profile', [ProfileController::class, 'destroy'])
    ->name('profile.destroy'); */
    


    /*
    |--------------------------------------------------------------------------
    | ÉVÉNEMENTS
    |--------------------------------------------------------------------------
    | Administrateur et organisateur.
    | Les contrôleurs doivent vérifier la propriété de l'événement.
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:administrateur,organisateur')->group(function () {

        Route::get('/evenements/create', [EvenementController::class, 'create'])
            ->name('evenements.create');

        Route::post('/evenements', [EvenementController::class, 'store'])
            ->name('evenements.store');

        Route::get('/evenements/{evenement}/edit', [EvenementController::class, 'edit'])
            ->name('evenements.edit');

        Route::put('/evenements/{evenement}', [EvenementController::class, 'update'])
            ->name('evenements.update');

        Route::patch('/evenements/{evenement}', [EvenementController::class, 'update']);

        Route::delete('/evenements/{evenement}', [EvenementController::class, 'destroy'])
            ->name('evenements.destroy');


        /*
        |--------------------------------------------------------------------------
        | CATÉGORIES DE BILLETS
        |--------------------------------------------------------------------------
        */

        Route::resource('categories-billets', CategorieBilletController::class);

    });


    /*
    |--------------------------------------------------------------------------
    | COMMANDES
    |--------------------------------------------------------------------------
    | Administrateur, organisateur et client.
    | Le contrôleur filtre les commandes selon le rôle.
    |--------------------------------------------------------------------------
    */

    Route::get('/commandes', [CommandeController::class, 'index'])
        ->name('commandes.index');

    Route::get('/commandes/create', [CommandeController::class, 'create'])
        ->name('commandes.create');

    Route::post('/commandes', [CommandeController::class, 'store'])
        ->name('commandes.store');

    Route::get('/commandes/{commande}', [CommandeController::class, 'show'])
        ->name('commandes.show');

    Route::get('/commandes/{commande}/edit', [CommandeController::class, 'edit'])
        ->name('commandes.edit');

    Route::put('/commandes/{commande}', [CommandeController::class, 'update'])
        ->name('commandes.update');

    Route::patch('/commandes/{commande}', [CommandeController::class, 'update']);

    Route::delete('/commandes/{commande}', [CommandeController::class, 'destroy'])
        ->name('commandes.destroy');


    /*
    |--------------------------------------------------------------------------
    | ESPACE CLIENT : MES COMMANDES
    |--------------------------------------------------------------------------
    | Ces routes conservent les noms utilisés dans CommandeController.
    |--------------------------------------------------------------------------
    */

    Route::prefix('mes-commandes')->name('mes-commandes.')->group(function () {

        Route::get('/', [CommandeController::class, 'index'])
            ->name('index');

        Route::get('/create', [CommandeController::class, 'create'])
            ->name('create');

        Route::post('/', [CommandeController::class, 'store'])
            ->name('store');

        Route::get('/{commande}', [CommandeController::class, 'show'])
            ->name('show');

    });


    /*
    |--------------------------------------------------------------------------
    | LIGNES DE COMMANDE
    |--------------------------------------------------------------------------
    */

    // Consultation générale réservée à l'administration
    Route::middleware('role:administrateur')->group(function () {

        Route::get('/lignes-commandes', [LigneCommandeController::class, 'index'])
            ->name('lignes-commandes.index');

        Route::get('/lignes-commandes/{ligneCommande}', [LigneCommandeController::class, 'show'])
            ->name('lignes-commandes.show');

    });

    // Ajout et suppression de lignes dans une commande
    Route::get('/commandes/{commande}/lignes/create', [LigneCommandeController::class, 'create'])
        ->name('commandes.lignes.create');

    Route::post('/commandes/{commande}/lignes', [LigneCommandeController::class, 'store'])
        ->name('commandes.lignes.store');

    Route::delete('/commandes/{commande}/lignes/{ligneCommande}', [LigneCommandeController::class, 'destroy'])
        ->name('commandes.lignes.destroy');


    /*
    |--------------------------------------------------------------------------
    | PAIEMENTS
    |--------------------------------------------------------------------------
    */

    // Consultation globale des paiements : administration uniquement
    Route::middleware('role:administrateur')->group(function () {

        Route::get('/paiements', [PaiementController::class, 'index'])
            ->name('paiements.index');

        Route::get('/paiements/{paiement}', [PaiementController::class, 'show'])
            ->name('paiements.show');

    });

    // Paiement d'une commande : le contrôleur vérifie que la commande
    // appartient au client connecté.
    Route::get('/commandes/{commande}/paiement', [PaiementController::class, 'create'])
        ->name('paiements.create');

    Route::post('/commandes/{commande}/paiement', [PaiementController::class, 'store'])
        ->name('paiements.store');


    /*
    |--------------------------------------------------------------------------
    | BILLETS
    |--------------------------------------------------------------------------
    | Le contrôleur applique le filtrage selon le rôle et les droits.
    |--------------------------------------------------------------------------
    */

    // Gestion générale des billets
Route::resource('billets', BilletController::class)
    ->except(['create', 'store', 'destroy']);

// Espace client : mes billets
Route::get('/mes-billets', [BilletController::class, 'index'])
    ->name('mes-billets.index');

Route::get('/mes-billets/{billet}', [BilletController::class, 'show'])
    ->name('mes-billets.show');

Route::get('/mes-billets/{billet}/pdf', [BilletController::class, 'pdf'])
    ->name('mes-billets.pdf');

    



    // Modification du statut d'un billet : administrateur uniquement
    Route::middleware('role:administrateur')->group(function () {

        Route::get('/billets/{billet}/edit', [BilletController::class, 'edit'])
            ->name('billets.edit');

        Route::put('/billets/{billet}', [BilletController::class, 'update'])
            ->name('billets.update');

        Route::patch('/billets/{billet}', [BilletController::class, 'update']);

    });


    /*
    |--------------------------------------------------------------------------
    | PRÉDICTIONS IA
    |--------------------------------------------------------------------------
    | Administrateur : accès global.
    | Organisateur : accès limité à ses événements.
    | Le contrôleur doit appliquer ces restrictions.
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:administrateur,organisateur')->group(function () {

        Route::get('/predictions', [PredictionController::class, 'index'])
            ->name('predictions.index');

        Route::get('/predictions/create', [PredictionController::class, 'create'])
            ->name('predictions.create');

        Route::post('/predictions', [PredictionController::class, 'store'])
            ->name('predictions.store');

        Route::get('/predictions/{prediction}', [PredictionController::class, 'show'])
            ->name('predictions.show');

        Route::get('/predictions/{prediction}/edit', [PredictionController::class, 'edit'])
            ->name('predictions.edit');

        Route::put('/predictions/{prediction}', [PredictionController::class, 'update'])
            ->name('predictions.update');

        Route::patch('/predictions/{prediction}', [PredictionController::class, 'update']);

    });

    // Suppression d'une prédiction : administrateur uniquement
    Route::delete('/predictions/{prediction}', [PredictionController::class, 'destroy'])
        ->middleware('role:administrateur')
        ->name('predictions.destroy');


    /*
    |--------------------------------------------------------------------------
    | CONTRÔLE DES BILLETS
    |--------------------------------------------------------------------------
    | Agent de contrôle affecté à l'événement.
    | Le contrôleur vérifie également l'affectation.
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:administrateur,agent_controle')->group(function () {

        Route::get('/controles-billets', [ControleBilletController::class, 'index'])
            ->name('controles-billets.index');

        Route::get('/controles-billets/create', [ControleBilletController::class, 'create'])
            ->name('controles-billets.create');

        Route::post('/controles-billets', [ControleBilletController::class, 'store'])
            ->name('controles-billets.store');

        Route::get('/controles-billets/{controleBillet}/edit', [ControleBilletController::class, 'edit'])
            ->name('controles-billets.edit');

        Route::get('/controles-billets/{controleBillet}', [ControleBilletController::class, 'show'])
            ->name('controles-billets.show');

    });

});


/*
|--------------------------------------------------------------------------
| ROUTES ADMINISTRATEUR UNIQUEMENT
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:administrateur'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | UTILISATEURS
    |--------------------------------------------------------------------------
    */

    Route::resource('utilisateurs', UtilisateurController::class);

    /*
    |--------------------------------------------------------------------------
    | JOURNAL D'AUDIT
    |--------------------------------------------------------------------------
    */

    Route::get('/journal-audit', [JournalAuditController::class, 'index'])
        ->name('journal-audit.index');


    Route::get('/journal-audit/{journalAudit}', [JournalAuditController::class, 'show'])
        ->name('journal-audit.show');


    /*
    |--------------------------------------------------------------------------
    | RÔLES
    |--------------------------------------------------------------------------
    */

    Route::resource('roles', RoleController::class);


    /*
    |--------------------------------------------------------------------------
    | ATTRIBUTION DES RÔLES AUX UTILISATEURS
    |--------------------------------------------------------------------------
    */

    Route::get('/utilisateur-roles', [UtilisateurRoleController::class, 'index'])
        ->name('utilisateur-roles.index');

    Route::get('/utilisateur-roles/create', [UtilisateurRoleController::class, 'create'])
        ->name('utilisateur-roles.create');

    Route::post('/utilisateur-roles', [UtilisateurRoleController::class, 'store'])
        ->name('utilisateur-roles.store');

    Route::get('/utilisateur-roles/{utilisateur}', [UtilisateurRoleController::class, 'show'])
        ->name('utilisateur-roles.show');

    Route::delete('/utilisateur-roles/{utilisateur}', [UtilisateurRoleController::class, 'destroy'])
        ->name('utilisateur-roles.destroy');


    /*
    |--------------------------------------------------------------------------
    | AFFECTATION DES AGENTS AUX ÉVÉNEMENTS
    |--------------------------------------------------------------------------
    */

    Route::get('/affectations-agents', [AffectationAgentController::class, 'index'])
        ->name('affectations-agents.index');

    Route::get('/affectations-agents/create', [AffectationAgentController::class, 'create'])
        ->name('affectations-agents.create');

    Route::post('/affectations-agents', [AffectationAgentController::class, 'store'])
        ->name('affectations-agents.store');

    Route::get('/affectations-agents/{evenement}/{agent}', [AffectationAgentController::class, 'show'])
        ->name('affectations-agents.show');

    Route::get('/affectations-agents/{evenement}/{agent}/edit', [AffectationAgentController::class, 'edit'])
        ->name('affectations-agents.edit');

    Route::put('/affectations-agents/{evenement}/{agent}', [AffectationAgentController::class, 'update'])
        ->name('affectations-agents.update');

    Route::patch('/affectations-agents/{evenement}/{agent}', [AffectationAgentController::class, 'update']);

    Route::delete('/affectations-agents/{evenement}/{agent}', [AffectationAgentController::class, 'destroy'])
        ->name('affectations-agents.destroy');

});


/*
|--------------------------------------------------------------------------
| AUTHENTIFICATION (LARAVEL BREEZE)
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';
