<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chevaux', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('race');
            $table->unsignedTinyInteger('age');
            $table->enum('sexe', ['male', 'femelle', 'hongre']);
            $table->string('robe');
            $table->string('etat_sante')->default('bon');
            $table->boolean('disponible')->default(true);
            $table->string('photo')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chevaux');
    }
};