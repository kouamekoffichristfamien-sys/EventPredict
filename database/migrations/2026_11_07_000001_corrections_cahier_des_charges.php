<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Corrections demandées par le cahier des charges EventPredict :
 *  - données IA et image sur l'événement ;
 *  - plusieurs tentatives de paiement par commande (historique conservé) ;
 *  - valeur brute du modèle conservée pour l'évaluation.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('evenement', function (Blueprint $table) {
            $table->string('image', 255)->nullable()->after('lieu');
            // Données utilisées par le modèle IA (nullables : valeur inconnue possible).
            $table->decimal('prix_moyen_fcfa', 12, 2)->nullable()->after('artiste_populaire');
            $table->unsignedInteger('jours_promo')->nullable()->after('prix_moyen_fcfa');
        });

        Schema::table('paiement', function (Blueprint $table) {
            // La clé étrangère s'appuie sur l'index unique : on crée d'abord
            // un index simple avant de supprimer l'unicité.
            $table->index('id_commande', 'idx_paiement_commande');
        });

        Schema::table('paiement', function (Blueprint $table) {
            $table->dropUnique('uq_paiement_commande');
        });

        Schema::table('prediction', function (Blueprint $table) {
            $table->decimal('valeur_brute', 14, 4)->nullable()->after('nombre_estime');
        });
    }

    public function down(): void
    {
        Schema::table('prediction', function (Blueprint $table) {
            $table->dropColumn('valeur_brute');
        });

        Schema::table('paiement', function (Blueprint $table) {
            $table->unique('id_commande', 'uq_paiement_commande');
        });

        Schema::table('paiement', function (Blueprint $table) {
            $table->dropIndex('idx_paiement_commande');
        });

        Schema::table('evenement', function (Blueprint $table) {
            $table->dropColumn(['image', 'prix_moyen_fcfa', 'jours_promo']);
        });
    }
};
