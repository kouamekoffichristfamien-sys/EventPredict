
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('controle_billet', function (Blueprint $table) {
            $table->id('id_controle');

            // Nullable : permet d'enregistrer un QR code inconnu.
            $table->unsignedBigInteger('id_billet')->nullable();

            // Empreinte SHA-256 du token scanné.
            $table->char('token_hash', 64)->nullable();

            $table->unsignedBigInteger('id_agent');

            $table->dateTime('date_controle')->useCurrent();

            $table->enum('resultat_controle', [
                'accepte',
                'refuse'
            ]);

            $table->string('commentaire', 255)->nullable();

            // Relation avec le billet.
            $table->foreign('id_billet')
                ->references('id_billet')
                ->on('billet')
                ->onUpdate('cascade')
                ->onDelete('restrict');

            // Relation avec l'agent.
            $table->foreign('id_agent')
                ->references('id')
                ->on('users')
                ->onUpdate('cascade')
                ->onDelete('restrict');

            // Index pour consulter l'historique des billets.
            $table->index(
                ['id_billet', 'date_controle'],
                'idx_controle_billet_date'
            );

            // Index pour consulter l'historique des agents.
            $table->index(
                ['id_agent', 'date_controle'],
                'idx_controle_agent_date'
            );

            // Index pour rechercher les tokens scannés.
            $table->index(
                'token_hash',
                'idx_controle_token_hash'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('controle_billet');
    }
};
