<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('billet', function (Blueprint $table) {
            $table->id('id_billet');
            $table->unsignedBigInteger('id_ligne');
            $table->char('code_unique', 36)->unique();
            $table->string('qr_token', 255)->unique();
            $table->dateTime('date_generation')->useCurrent();

            $table->enum('statut_billet', [
                'valide', 'utilise', 'annule', 'expire'
            ])->default('valide');

            $table->dateTime('date_utilisation')->nullable();

            $table->foreign('id_ligne')
                ->references('id_ligne')->on('ligne_commande')
                ->onUpdate('cascade')->onDelete('restrict');

            $table->index('id_ligne', 'idx_billet_ligne');
            $table->index('statut_billet', 'idx_billet_statut');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('billet');
    }
};