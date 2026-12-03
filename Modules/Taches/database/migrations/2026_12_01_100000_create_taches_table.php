<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('taches', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->text('description')->nullable();
            $table->string('pole', 20)->index();
            $table->unsignedTinyInteger('priorite')->default(3);
            $table->string('statut', 20)->default('a_faire')->index();
            $table->dateTime('echeance_at')->nullable()->index();
            $table->dateTime('terminee_at')->nullable();
            $table->string('interlocuteur')->nullable();
            $table->string('source', 20)->default('manuel');
            $table->string('reference_externe')->nullable()->comment('Identifiant TaskFlow, Google…');
            $table->unsignedSmallInteger('reports')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('taches');
    }
};
