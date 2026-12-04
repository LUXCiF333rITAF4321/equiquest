<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Table des codes de réinitialisation de mot de passe
        Schema::create('code_resets', function (Blueprint $table) {
            $table->increments('id_code');
            $table->string('code_hache', 255);
            $table->dateTime('date_expiration');
            $table->unsignedTinyInteger('nb_essais')->default(0);
            $table->dateTime('date_utilisation')->nullable();
            $table->unsignedInteger('id_utilisateur');

            $table->foreign('id_utilisateur')->references('id_utilisateur')->on('utilisateurs')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('code_resets');
    }
};