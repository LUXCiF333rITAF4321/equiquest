<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Table des chevaux du centre
        Schema::create('chevaux', function (Blueprint $table) {
            $table->increments('id_cheval');
            $table->string('nom', 50);
            $table->string('race', 50);
            $table->string('robe', 50);
            $table->string('statut', 20)->default('disponible'); // disponible, au_repos ou blesse
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chevaux');
    }
};