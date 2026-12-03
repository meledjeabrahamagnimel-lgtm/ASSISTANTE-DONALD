<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jetons_mobiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('appareil', 100);
            $table->char('empreinte', 64)->unique()->comment('SHA-256 du jeton ; le jeton en clair n’est jamais stocké');
            $table->string('ip', 45)->nullable();
            $table->timestamp('derniere_utilisation_at')->nullable();
            $table->timestamp('expire_at')->index();
            $table->timestamps();
        });

        Schema::create('versions_application', function (Blueprint $table) {
            $table->id();
            $table->string('version', 30);
            $table->unsignedInteger('code_version')->unique()->comment('versionCode Android, croissant');
            $table->text('notes')->nullable();
            $table->string('fichier');
            $table->unsignedBigInteger('taille');
            $table->char('sha256', 64);
            $table->boolean('publiee')->default(true);
            $table->boolean('obligatoire')->default(false);
            $table->unsignedInteger('telechargements')->default(0);
            $table->foreignId('publie_par')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('versions_application');
        Schema::dropIfExists('jetons_mobiles');
    }
};
