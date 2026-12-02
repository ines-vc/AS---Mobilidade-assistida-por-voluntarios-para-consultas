<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Change requests CR-01 (hora de recolha), CR-02 (recorrência) e CR-03 (área do utente/familiar). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pedidos_transporte', function (Blueprint $table) {
            $table->dateTime('data_hora_recolha')->nullable()->after('data_hora_consulta'); // UTC (BR-07)
            $table->uuid('serie_id')->nullable()->index()->after('estado');                // BR-08
            $table->string('periodicidade')->nullable()->after('serie_id');                // semanal | quinzenal | mensal
            $table->date('serie_fim')->nullable()->after('periodicidade');
        });

        Schema::table('users', function (Blueprint $table) {
            // Conta de utente ligada à sua ficha (UC-15.S2)
            $table->foreignId('utente_id')->nullable()->after('ipss_id')->constrained('utentes')->nullOnDelete();
        });

        // Familiar/cuidador ↔ utentes a cargo, associados pela IPSS (UC-15.S1, BR-09)
        Schema::create('familiar_utente', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('utente_id')->constrained('utentes')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['user_id', 'utente_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('familiar_utente');
        Schema::table('users', fn (Blueprint $table) => $table->dropConstrainedForeignId('utente_id'));
        Schema::table('pedidos_transporte', fn (Blueprint $table) => $table->dropColumn(['data_hora_recolha', 'serie_id', 'periodicidade', 'serie_fim']));
    }
};
