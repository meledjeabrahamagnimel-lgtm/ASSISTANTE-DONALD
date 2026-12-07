<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('envois', function (Blueprint $table) {
            $table->id();
            $table->string('canal', 20)->default('mail');
            $table->string('destinataire_nom', 255)->nullable();
            $table->string('destinataire_adresse', 255);
            $table->foreignId('tiers_id')->nullable()->constrained('tiers')->nullOnDelete();
            $table->foreignId('contact_id')->nullable()->constrained('contacts')->nullOnDelete();
            $table->string('objet', 255);
            $table->text('corps')->comment('Chiffré (APP_KEY)');
            $table->string('statut', 20)->default('a_valider')->index();
            $table->string('prepare_par', 20)->default('donalde');
            $table->unsignedBigInteger('conversation_id')->nullable()->index();
            $table->unsignedBigInteger('message_proposition_id')->nullable()->comment('Message de l’utilisateur au moment de la proposition');
            $table->unsignedBigInteger('message_validation_id')->nullable()->comment('Message de l’utilisateur qui a validé l’envoi');
            $table->foreignId('valide_par')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('valide_le')->nullable();
            $table->timestamp('envoye_le')->nullable();
            $table->string('erreur', 500)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('envois');
    }
};
