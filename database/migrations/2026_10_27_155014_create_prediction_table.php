<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prediction', function (Blueprint $table) {
            $table->id('id_prediction');
            $table->unsignedBigInteger('id_evenement');
            $table->dateTime('date_prediction')->useCurrent();
            $table->unsignedInteger('nombre_estime');
            $table->string('modele_utilise', 100);
            $table->string('version_modele', 50)->nullable();
            $table->unsignedInteger('capacite_utilisee')->nullable();
            $table->decimal('prix_moyen_utilise', 12, 2)->nullable();
            $table->unsignedInteger('jours_promo_utilises')->nullable();

            $table->foreign('id_evenement')
                ->references('id_evenement')->on('evenement')
                ->onUpdate('cascade')->onDelete('restrict');

            $table->index(
                ['id_evenement', 'date_prediction'],
                'idx_prediction_evenement_date'
            );
        });

        DB::statement(
            'ALTER TABLE prediction ADD CONSTRAINT chk_prediction_nombre CHECK (nombre_estime >= 0)'
        );

        DB::statement(
            'ALTER TABLE prediction ADD CONSTRAINT chk_prediction_capacite CHECK (capacite_utilisee IS NULL OR capacite_utilisee > 0)'
        );

        DB::statement(
            'ALTER TABLE prediction ADD CONSTRAINT chk_prediction_prix CHECK (prix_moyen_utilise IS NULL OR prix_moyen_utilise >= 0)'
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('prediction');
    }
};
