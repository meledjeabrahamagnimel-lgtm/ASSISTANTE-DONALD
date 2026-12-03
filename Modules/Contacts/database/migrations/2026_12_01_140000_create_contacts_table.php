<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contacts', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('relation', 20)->default('autre')->comment('client | famille | eglise | ami | administration | collaborateur | autre');
            $table->string('telephone', 30)->nullable();
            $table->string('whatsapp', 30)->nullable();
            $table->string('email')->nullable();
            $table->string('canal_prefere', 15)->default('whatsapp')->comment('whatsapp | sms | mail | appel');
            $table->string('civilite', 30)->nullable()->comment('Pasteur, Maître, Madame…');
            $table->text('notes')->nullable();
            $table->string('google_contact_id')->nullable();
            $table->timestamps();
            $table->index('nom');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contacts');
    }
};
