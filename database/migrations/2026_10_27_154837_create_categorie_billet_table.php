<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categorie_billet', function (Blueprint $table) {
            $table->id('id_categorie');
            $table->unsignedBigInteger('id_evenement');
            $table->string('nom_categorie', 100);
            $table->string('description', 255)->nullable();
            $table->decimal('prix', 12, 2);
            $table->unsignedInteger('quantite_totale');
            $table->unsignedInteger('quantite_reservee')->default(0);
            $table->unsignedInteger('quantite_vendue')->default(0);
            $table->dateTime('date_creation')->useCurrent();
            $table->foreign('id_evenement')
                ->references('id_evenement')->on('evenement')
                ->onUpdate('cascade')->onDelete('restrict');

            $table->unique(
                ['id_evenement', 'nom_categorie'],
                'uq_categorie_nom_evenement'
            );

            $table->index('id_evenement', 'idx_categorie_evenement');
        });

        DB::statement(
            'ALTER TABLE categorie_billet ADD CONSTRAINT chk_categorie_prix CHECK (prix >= 0)'
        );

        DB::statement(
            'ALTER TABLE categorie_billet ADD CONSTRAINT chk_categorie_quantite CHECK (quantite_totale > 0)'
        );

        DB::statement(
            'ALTER TABLE categorie_billet
            ADD CONSTRAINT chk_categorie_stock
            CHECK (quantite_reservee + quantite_vendue <= quantite_totale)'
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('categorie_billet');
    }
};
