<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Table spécialisée des cavaliers (hérite de utilisateurs)
        Schema::create('cavaliers', function (Blueprint $table) {
            $table->unsignedInteger('id_utilisateur')->primary();
            $table->string('niveau', 50);
            $table->date('date_naissance');

            $table->foreign('id_utilisateur')->references('id_utilisateur')->on('utilisateurs')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cavaliers');
    }
};