<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tiers', function (Blueprint $table) {
            $table->string('regime_fiscal', 20)->nullable()->after('ncc')->comment('RNI, RSI, RME, entreprenant…');
            $table->unsignedTinyInteger('mois_cloture')->nullable()->after('regime_fiscal')->comment('Mois de clôture de l’exercice (1-12)');
        });

        Schema::create('missions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tiers_id')->constrained('tiers')->cascadeOnDelete();
            $table->string('type', 20)->index();
            $table->string('intitule')->nullable();
            $table->string('statut', 12)->default('en_cours')->index();
            $table->unsignedSmallInteger('exercice')->nullable();
            $table->string('periodicite', 15)->default('annuelle');
            $table->unsignedBigInteger('honoraires')->nullable()->comment('FCFA, par période');
            $table->date('prochaine_echeance')->nullable()->index();
            $table->string('echeance_libelle')->nullable()->comment('ex. Déclaration TVA, liasse DSF');
            $table->foreignId('responsable_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('debut')->nullable();
            $table->date('fin')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['tiers_id', 'statut']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('missions');
        Schema::table('tiers', function (Blueprint $table) {
            $table->dropColumn(['regime_fiscal', 'mois_cloture']);
        });
    }
};
