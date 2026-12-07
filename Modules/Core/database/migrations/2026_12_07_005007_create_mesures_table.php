<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mesures', function (Blueprint $table) {
            $table->id();
            $table->string('type', 20)->comment('page, moteur, voix, courriels…');
            $table->string('libelle', 120)->comment('Route ou opération mesurée');
            $table->unsignedInteger('duree_ms');
            $table->boolean('succes')->default(true);
            $table->unsignedSmallInteger('statut')->nullable()->comment('Code HTTP pour une page');
            $table->timestamp('created_at')->useCurrent()->index();
            $table->index(['type', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mesures');
    }
};
