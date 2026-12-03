<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coffre_cles', function (Blueprint $table) {
            $table->id();
            $table->string('nom', 80)->unique()->comment('Identifiant technique, ex. sendgrid_cle_api');
            $table->string('description')->nullable();
            $table->text('valeur')->comment('Chiffrée (APP_KEY)');
            $table->string('apercu', 8)->nullable()->comment('4 derniers caractères, pour reconnaître la clé');
            $table->foreignId('modifie_par')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coffre_cles');
    }
};
