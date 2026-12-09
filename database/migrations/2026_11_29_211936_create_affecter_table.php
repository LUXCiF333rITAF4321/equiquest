<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Table pivot d'affectation entre moniteurs et chevaux
        Schema::create('affecter', function (Blueprint $table) {
            $table->unsignedInteger('id_moniteur');
            $table->unsignedInteger('id_cheval');
            $table->date('date_affectation');

            // Clé primaire composée
            $table->primary(['id_moniteur', 'id_cheval']);

            $table->foreign('id_moniteur')->references('id_utilisateur')->on('moniteurs')->onDelete('cascade');
            $table->foreign('id_cheval')->references('id_cheval')->on('chevaux')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('affecter');
    }
};