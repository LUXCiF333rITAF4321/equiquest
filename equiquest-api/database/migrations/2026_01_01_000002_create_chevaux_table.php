<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('chevaux', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('race')->nullable();
            $table->unsignedTinyInteger('age')->nullable();
            $table->string('niveau_requis')->nullable();
            $table->enum('statut', ['disponible', 'au_repos', 'blesse', 'inactif'])->default('disponible');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chevaux');
    }
};
