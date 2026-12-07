<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cavalier_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('seance_id')->constrained('seances')->onDelete('cascade');
            $table->foreignId('cheval_id')->nullable()->constrained('chevaux')->onDelete('set null');
            $table->foreignId('gestionnaire_id')->nullable()->constrained('users')->onDelete('set null');
            $table->enum('statut', ['en_attente', 'acceptee', 'refusee', 'annulee'])->default('en_attente');
            $table->timestamp('date_traitement')->nullable();
            $table->text('motif_refus')->nullable();
            $table->timestamps();

            $table->unique(['cavalier_id', 'seance_id']);
        });

        Schema::create('paiements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservation_id')->constrained('reservations')->onDelete('cascade');
            $table->decimal('montant_mad', 8, 2);
            $table->enum('mode_paiement', ['especes', 'carte', 'virement', 'cheque'])->default('especes');
            $table->enum('statut', ['en_attente', 'valide'])->default('en_attente');
            $table->timestamp('date_paiement')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paiements');
        Schema::dropIfExists('reservations');
    }
};
