<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('paiements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservation_id')->unique()->constrained('reservations')->cascadeOnDelete();
            $table->decimal('montant', 8, 2);
            $table->date('date_paiement')->nullable();
            $table->enum('moyen_paiement', ['especes', 'carte', 'virement', 'en_ligne'])->default('especes');
            $table->enum('statut', ['en_attente', 'paye', 'rembourse'])->default('en_attente');
            $table->string('reference_transaction')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paiements');
    }
};