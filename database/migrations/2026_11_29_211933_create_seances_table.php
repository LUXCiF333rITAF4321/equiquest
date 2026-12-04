<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Table des séances planifiées
        Schema::create('seances', function (Blueprint $table) {
            $table->increments('id_seance');
            $table->date('date_seance');
            $table->time('heure_debut');
            $table->time('heure_fin');
            $table->unsignedInteger('capacite_max');
            $table->decimal('prix', 8, 2);
            $table->string('statut', 20);
            $table->unsignedInteger('id_activite');
            $table->unsignedInteger('id_moniteur');

            $table->foreign('id_activite')->references('id_activite')->on('activites');
            $table->foreign('id_moniteur')->references('id_utilisateur')->on('moniteurs');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seances');
    }
};