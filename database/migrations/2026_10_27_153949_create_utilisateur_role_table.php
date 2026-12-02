<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('utilisateur_role', function (Blueprint $table) {
            $table->unsignedBigInteger('id_utilisateur');
            $table->unsignedSmallInteger('id_role');

            $table->dateTime('date_attribution')->useCurrent();

            $table->primary(['id_utilisateur', 'id_role']);

            $table->foreign('id_utilisateur')
                ->references('id')
                ->on('users')
                ->onUpdate('cascade')
                ->onDelete('restrict');

            $table->foreign('id_role')
                ->references('id_role')
                ->on('role')
                ->onUpdate('cascade')
                ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('utilisateur_role');
    }
};
