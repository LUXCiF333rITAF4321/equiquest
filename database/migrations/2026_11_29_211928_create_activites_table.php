<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Table des activités équestres
        Schema::create('activites', function (Blueprint $table) {
            $table->increments('id_activite');
            $table->string('libelle', 50)->unique();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activites');
    }
};