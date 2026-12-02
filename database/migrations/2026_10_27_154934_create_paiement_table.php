<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('paiement', function (Blueprint $table) {
            $table->id('id_paiement');
            $table->unsignedBigInteger('id_commande');
            $table->dateTime('date_paiement')->nullable();
            $table->decimal('montant', 12, 2);

            $table->enum('mode_paiement', ['simulation'])
                ->default('simulation');

            $table->enum('statut_paiement', [
                'en_attente', 'reussi', 'echoue'
            ])->default('en_attente');

            $table->string('reference_paiement', 120)
                ->nullable()->unique();

            $table->unique('id_commande', 'uq_paiement_commande');

            $table->foreign('id_commande')
                ->references('id_commande')->on('commande')
                ->onUpdate('cascade')->onDelete('restrict');

            $table->index('statut_paiement', 'idx_paiement_statut');
        });

        DB::statement(
            'ALTER TABLE paiement ADD CONSTRAINT chk_paiement_montant CHECK (montant >= 0)'
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('paiement');
    }
};
