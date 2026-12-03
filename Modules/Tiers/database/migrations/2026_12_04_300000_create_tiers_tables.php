<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tiers', function (Blueprint $table) {
            $table->id();
            $table->string('type', 15)->index()->comment('client | fournisseur | prospect | partenaire');
            $table->string('raison_sociale')->index();
            $table->string('sigle', 60)->nullable();
            $table->string('forme_juridique', 30)->nullable();
            $table->string('rccm', 60)->nullable()->comment('Registre du commerce');
            $table->string('ncc', 30)->nullable()->comment('Numéro de compte contribuable');
            $table->string('secteur', 80)->nullable();
            $table->string('contact_nom')->nullable();
            $table->string('contact_fonction', 80)->nullable();
            $table->string('telephone', 30)->nullable();
            $table->string('whatsapp', 30)->nullable();
            $table->string('email')->nullable();
            $table->string('adresse')->nullable();
            $table->string('ville', 80)->nullable();
            $table->string('pays', 60)->default('Côte d’Ivoire');
            $table->string('site_web')->nullable();
            $table->unsignedSmallInteger('delai_paiement')->nullable()->comment('Jours');
            $table->text('coordonnees_bancaires')->nullable()->comment('Chiffrées');
            $table->boolean('actif')->default(true)->index();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('tiers_interactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tiers_id')->constrained('tiers')->cascadeOnDelete();
            $table->date('date')->index();
            $table->string('nature', 20)->comment('appel | reunion | mail | whatsapp | devis | facture | paiement | autre');
            $table->string('resume', 500);
            $table->bigInteger('montant')->nullable()->comment('FCFA');
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tiers_interactions');
        Schema::dropIfExists('tiers');
    }
};
