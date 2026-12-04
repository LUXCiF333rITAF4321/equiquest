<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Table des réservations de séances par les cavaliers
        Schema::create('reservations', function (Blueprint $table) {
            $table->increments('id_reservation');
            $table->date('date_demande');
            $table->text('message')->nullable();
            $table->string('statut', 20)->default('en_attente'); // en_attente, acceptee, refusee ou annulee
            $table->date('date_traitement')->nullable();
            $table->unsignedInteger('id_seance');
            $table->unsignedInteger('id_cavalier');
            $table->unsignedInteger('id_cheval')->nullable();
            $table->unsignedInteger('id_gestionnaire')->nullable();

            $table->foreign('id_seance')->references('id_seance')->on('seances');
            $table->foreign('id_cavalier')->references('id_utilisateur')->on('cavaliers');
            $table->foreign('id_cheval')->references('id_cheval')->on('chevaux');
            $table->foreign('id_gestionnaire')->references('id_utilisateur')->on('gestionnaires');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};