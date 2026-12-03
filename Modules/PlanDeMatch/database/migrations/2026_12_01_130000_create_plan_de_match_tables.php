<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('objectifs', function (Blueprint $table) {
            $table->id();
            $table->string('pole', 20)->index();
            $table->string('intitule');
            $table->string('indicateur')->nullable()->comment('Indicateur mesurable');
            $table->date('echeance')->nullable();
            $table->string('etat', 20)->default('en_cours')->comment('en_cours | atteint | revise | abandonne');
            $table->timestamps();
        });

        Schema::create('projets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('objectif_id')->nullable()->constrained('objectifs')->nullOnDelete();
            $table->string('pole', 20)->index();
            $table->string('intitule');
            $table->string('prochaine_action')->nullable();
            $table->date('prochaine_action_le')->nullable();
            $table->string('responsable')->nullable();
            $table->bigInteger('budget')->nullable();
            $table->string('etat', 20)->default('idee')->comment('idee | actif | en_pause | termine | abandonne');
            $table->timestamps();
        });

        Schema::create('routines', function (Blueprint $table) {
            $table->id();
            $table->string('pole', 20)->index();
            $table->string('intitule');
            $table->string('frequence', 15)->default('quotidienne')->comment('quotidienne | hebdomadaire');
            $table->json('jours')->nullable()->comment('Jours ISO 1-7 pour une routine hebdomadaire');
            $table->time('heure_debut')->nullable();
            $table->time('heure_fin')->nullable();
            $table->string('etat', 20)->default('en_test')->comment('en_test | ancree | suspendue | arretee');
            $table->date('demarree_le')->nullable();
            $table->timestamps();
        });

        Schema::create('routine_pointages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('routine_id')->constrained('routines')->cascadeOnDelete();
            $table->date('jour');
            $table->boolean('fait')->default(true);
            $table->boolean('action_reelle')->nullable()->comment('Action réelle (vrai) ou seulement de la préparation (faux)');
            $table->timestamps();
            $table->unique(['routine_id', 'jour']);
        });

        Schema::create('historique_changements', function (Blueprint $table) {
            $table->id();
            $table->morphs('element');
            $table->string('champ');
            $table->text('ancienne_valeur')->nullable();
            $table->text('nouvelle_valeur')->nullable();
            $table->string('raison')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('historique_changements');
        Schema::dropIfExists('routine_pointages');
        Schema::dropIfExists('routines');
        Schema::dropIfExists('projets');
        Schema::dropIfExists('objectifs');
    }
};
