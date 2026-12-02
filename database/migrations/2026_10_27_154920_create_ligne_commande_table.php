<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ligne_commande', function (Blueprint $table) {
            $table->id('id_ligne');
            $table->unsignedBigInteger('id_commande');
            $table->unsignedBigInteger('id_categorie');
            $table->unsignedInteger('quantite');
            $table->decimal('prix_unitaire', 12, 2)
                ->comment('Prix historique au moment de la commande');

            $table->foreign('id_commande')
                ->references('id_commande')->on('commande')
                ->onUpdate('cascade')->onDelete('restrict');

            $table->foreign('id_categorie')
                ->references('id_categorie')->on('categorie_billet')
                ->onUpdate('cascade')->onDelete('restrict');

            $table->unique(
                ['id_commande', 'id_categorie'],
                'uq_ligne_commande_categorie'
            );

            $table->index('id_categorie', 'idx_ligne_categorie');
        });

        DB::statement(
            'ALTER TABLE ligne_commande ADD CONSTRAINT chk_ligne_quantite CHECK (quantite > 0)'
        );

        DB::statement(
            'ALTER TABLE ligne_commande ADD CONSTRAINT chk_ligne_prix CHECK (prix_unitaire >= 0)'
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('ligne_commande');
    }
};
