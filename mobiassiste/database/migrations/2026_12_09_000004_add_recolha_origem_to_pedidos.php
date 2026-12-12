<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** CR-01: hora de recolha calculada automaticamente (BR-07). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pedidos_transporte', function (Blueprint $table) {
            $table->string('recolha_origem')->nullable()->after('data_hora_recolha'); // calculada | antecipada | manual
            $table->string('motivo_validacao')->nullable()->after('estado');
        });
    }

    public function down(): void
    {
        Schema::table('pedidos_transporte', fn (Blueprint $table) => $table->dropColumn(['recolha_origem', 'motivo_validacao']));
    }
};
