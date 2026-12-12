<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** UC-06 Gerir Disponibilidade da Frota de Parceiros (2.º épico). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('viaturas_adaptadas', function (Blueprint $table) {
            $table->id();
            $table->string('parceiro');               // Município, IPSS, Bombeiros
            $table->string('matricula')->unique();
            $table->string('descricao');
            $table->decimal('latitude', 9, 6);         // base da viatura (distância no matching)
            $table->decimal('longitude', 9, 6);
            $table->boolean('ativa')->default(true);
            $table->timestamps();
        });

        Schema::create('periodos_viatura', function (Blueprint $table) {
            $table->id();
            $table->foreignId('viatura_id')->constrained('viaturas_adaptadas')->cascadeOnDelete();
            $table->string('tipo');                    // disponivel (UC-06.S1) | manutencao (UC-06.S2)
            $table->dateTime('inicio');                // UTC
            $table->dateTime('fim');                   // UTC
            $table->string('motivo')->nullable();
            $table->timestamps();
            $table->index(['viatura_id', 'tipo', 'inicio']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('periodos_viatura');
        Schema::dropIfExists('viaturas_adaptadas');
    }
};
