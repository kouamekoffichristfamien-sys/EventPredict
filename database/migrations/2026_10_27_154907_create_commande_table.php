<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('commande', function (Blueprint $table) {
            $table->id('id_commande');
            $table->unsignedBigInteger('id_client');
            $table->dateTime('date_commande')->useCurrent();
            $table->decimal('montant_total', 12, 2)->default(0);

            $table->enum('statut_commande', [
                'en_attente', 'payee', 'echec', 'expiree',
                'annulee', 'partiellement_annulee'
            ])->default('en_attente');

            $table->dateTime('date_expiration')->nullable();

            $table->foreign('id_client')
                ->references('id')->on('users')
                ->onUpdate('cascade')->onDelete('restrict');

            $table->index(
                ['id_client', 'date_commande'],
                'idx_commande_client_date'
            );

            $table->index('statut_commande', 'idx_commande_statut');
        });

        DB::statement(
            'ALTER TABLE commande ADD CONSTRAINT chk_commande_montant CHECK (montant_total >= 0)'
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('commande');
    }
};
