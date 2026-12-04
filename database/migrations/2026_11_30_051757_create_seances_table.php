<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('moniteur_id')->constrained('moniteurs')->cascadeOnDelete();
            $table->string('titre');
            $table->text('description')->nullable();
            $table->string('type_activite');
            $table->string('niveau_requis')->default('Tous niveaux');
            $table->date('date_seance');
            $table->time('heure_debut');
            $table->unsignedSmallInteger('duree')->default(60);
            $table->unsignedTinyInteger('capacite');
            $table->decimal('tarif', 8, 2);
            $table->enum('statut', ['planifiee', 'complete', 'annulee', 'terminee'])->default('planifiee');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seances');
    }
};