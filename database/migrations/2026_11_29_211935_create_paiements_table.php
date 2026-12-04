<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Table des paiements liés aux réservations
        Schema::create('paiements', function (Blueprint $table) {
            $table->increments('id_paiement');
            $table->decimal('montant', 8, 2);
            $table->date('date_paiement');
            $table->string('statut', 20); // valide ou en_attente
            $table->unsignedInteger('id_reservation');

            $table->foreign('id_reservation')->references('id_reservation')->on('reservations');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paiements');
    }
};