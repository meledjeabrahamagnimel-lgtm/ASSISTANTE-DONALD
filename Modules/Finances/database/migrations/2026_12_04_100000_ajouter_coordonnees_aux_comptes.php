<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('comptes', function (Blueprint $table) {
            $table->string('etablissement')->nullable()->after('type');
            $table->text('titulaire')->nullable()->comment('Chiffré');
            $table->text('numero_compte')->nullable()->comment('Chiffré (RIB / IBAN / numéro Mobile Money)');
        });
    }

    public function down(): void
    {
        Schema::table('comptes', function (Blueprint $table) {
            $table->dropColumn(['etablissement', 'titulaire', 'numero_compte']);
        });
    }
};
