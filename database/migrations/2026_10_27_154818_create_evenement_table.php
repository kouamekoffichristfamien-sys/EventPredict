<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evenement', function (Blueprint $table) {
            $table->id('id_evenement');
            $table->unsignedBigInteger('id_organisateur');
            $table->string('titre', 180);
            $table->text('description')->nullable();
            $table->string('type_evenement', 80);
            $table->string('ville', 120);
            $table->string('lieu', 180);
            $table->dateTime('date_debut');
            $table->dateTime('date_fin');
            $table->unsignedInteger('capacite');

            $table->enum('statut', [
                'brouillon', 'publie', 'annule', 'termine'
            ])->default('brouillon');

            $table->boolean('artiste_populaire')->default(false);
            $table->dateTime('date_creation')->useCurrent();

            $table->foreign('id_organisateur')
                ->references('id')->on('users')
                ->onUpdate('cascade')->onDelete('restrict');

            $table->index(['date_debut', 'date_fin'], 'idx_evenement_dates');
            $table->index('ville', 'idx_evenement_ville');
            $table->index('statut', 'idx_evenement_statut');
        });

        DB::statement(
            'ALTER TABLE evenement ADD CONSTRAINT chk_evenement_dates CHECK (date_fin > date_debut)'
        );

        DB::statement(
            'ALTER TABLE evenement ADD CONSTRAINT chk_evenement_capacite CHECK (capacite > 0)'
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('evenement');
    }
};
