<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conversations', function (Blueprint $table) {
            $table->id();
            $table->string('titre')->nullable();
            $table->string('canal', 20)->default('application')->comment('application | whatsapp | rituel');
            $table->timestamps();
        });

        Schema::create('messages_donalde', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conversation_id')->constrained('conversations')->cascadeOnDelete();
            $table->string('role', 10)->comment('user | assistant');
            $table->text('contenu');
            $table->json('actions')->nullable()->comment('Outils exécutés : résumé, liens, boutons');
            $table->unsignedInteger('jetons_entree')->nullable();
            $table->unsignedInteger('jetons_sortie')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messages_donalde');
        Schema::dropIfExists('conversations');
    }
};
