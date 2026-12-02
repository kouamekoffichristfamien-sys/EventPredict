
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('journal_audit', function (Blueprint $table) {

            $table->id('id_audit');

            // Auteur de l'action
            $table->unsignedBigInteger('id_utilisateur')->nullable();

            // Rôle de l'utilisateur au moment de l'action
            $table->string('role_utilisateur', 50)->nullable();

            // Type d'action : creation, modification, suppression
            $table->string('action', 30);

            // Module concerné : evenement, commande, utilisateur...
            $table->string('module', 100);

            // Identifiant de l'élément concerné
            $table->unsignedBigInteger('id_element')->nullable();

            // Valeurs avant et après l'opération
            $table->json('anciennes_valeurs')->nullable();
            $table->json('nouvelles_valeurs')->nullable();

            // Informations complémentaires
            $table->string('description', 500)->nullable();
            $table->string('adresse_ip', 45)->nullable();
            $table->text('user_agent')->nullable();

            // Date et heure de l'action
            $table->dateTime('date_action')->useCurrent();

            // Relation avec l'utilisateur
            $table->foreign('id_utilisateur')
                ->references('id')
                ->on('users')
                ->onUpdate('cascade')
                ->onDelete('set null');

            // Index pour faciliter les recherches
            $table->index('id_utilisateur', 'idx_audit_utilisateur');
            $table->index('action', 'idx_audit_action');
            $table->index('module', 'idx_audit_module');
            $table->index('date_action', 'idx_audit_date');
            $table->index(
                ['module', 'id_element'],
                'idx_audit_element'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('journal_audit');
    }
};
