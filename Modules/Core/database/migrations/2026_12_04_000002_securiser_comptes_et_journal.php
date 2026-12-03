<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->text('two_factor_secret')->nullable()->comment('Chiffré (APP_KEY)');
            $table->text('two_factor_recovery_codes')->nullable()->comment('Empreintes des codes de secours');
            $table->timestamp('two_factor_confirmed_at')->nullable();
            $table->unsignedBigInteger('two_factor_dernier_pas')->nullable()->comment('Anti-rejeu TOTP');
            $table->timestamp('derniere_connexion_at')->nullable();
        });

        Schema::table('journal_audit', function (Blueprint $table) {
            $table->string('ip', 45)->nullable();
            $table->string('agent', 255)->nullable();
            $table->char('empreinte_precedente', 64)->nullable();
            $table->char('empreinte', 64)->nullable()->index();
            $table->index(['action', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::table('journal_audit', function (Blueprint $table) {
            $table->dropIndex(['action', 'created_at']);
            $table->dropIndex(['empreinte']);
            $table->dropColumn(['ip', 'agent', 'empreinte_precedente', 'empreinte']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['two_factor_secret', 'two_factor_recovery_codes', 'two_factor_confirmed_at', 'two_factor_dernier_pas', 'derniere_connexion_at']);
        });
    }
};
