<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parametres_connexion', function (Blueprint $table) {
            $table->id();
            $table->string('cle')->unique()->comment('Clé de configuration, ex. assistant.claude.cle_api');
            $table->text('valeur')->comment('Chiffrée (APP_KEY)');
            $table->foreignId('modifie_par')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parametres_connexion');
    }
};
