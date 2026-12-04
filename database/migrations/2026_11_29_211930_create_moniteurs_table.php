<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Table spécialisée des moniteurs (hérite de utilisateurs)
        Schema::create('moniteurs', function (Blueprint $table) {
            $table->unsignedInteger('id_utilisateur')->primary();
            $table->string('specialite', 50);

            $table->foreign('id_utilisateur')->references('id_utilisateur')->on('utilisateurs')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('moniteurs');
    }
};