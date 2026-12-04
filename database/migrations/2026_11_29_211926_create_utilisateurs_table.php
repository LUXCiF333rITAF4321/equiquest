<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Table principale des utilisateurs
        Schema::create('utilisateurs', function (Blueprint $table) {
            $table->increments('id_utilisateur');
            $table->string('nom', 50);
            $table->string('prenom', 50);
            $table->string('email')->unique();
            $table->string('mot_de_passe_hash', 255);
            $table->string('role', 20); // gestionnaire, moniteur ou cavalier
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('utilisateurs');
    }
};