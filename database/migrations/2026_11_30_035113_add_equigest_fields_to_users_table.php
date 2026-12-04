<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['manager', 'moniteur', 'cavalier'])->default('cavalier')->after('password');
            $table->string('telephone')->nullable()->after('role');
            $table->string('niveau')->nullable()->after('telephone');
            $table->string('forfait')->nullable()->after('niveau');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'telephone', 'niveau', 'forfait']);
        });
    }
};