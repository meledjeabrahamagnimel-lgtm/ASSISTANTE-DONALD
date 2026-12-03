<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evenements', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->string('pole', 20)->index();
            $table->dateTime('debut_at')->index();
            $table->dateTime('fin_at')->nullable();
            $table->boolean('toute_journee')->default(false);
            $table->string('lieu')->nullable();
            $table->text('description')->nullable();
            $table->boolean('creneau_protege')->default(false)->comment('Créneau fixe protégé contre les rendez-vous (lecture, sport, cours)');
            $table->string('source', 20)->default('manuel');
            $table->string('google_event_id')->nullable()->index();
            $table->timestamp('synchronise_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evenements');
    }
};
