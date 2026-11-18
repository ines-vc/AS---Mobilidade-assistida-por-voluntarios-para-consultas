<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pedidos_transporte', function (Blueprint $table) {
            $table->id();
            $table->foreignId('utente_id')->constrained('utentes');
            $table->foreignId('unidade_saude_id')->constrained('unidades_saude');
            $table->string('numero_consulta');
            $table->dateTime('data_hora_consulta'); // UTC
            $table->text('ponto_recolha');          // cifrado (ADR-007)
            $table->decimal('recolha_latitude', 9, 6)->nullable();
            $table->decimal('recolha_longitude', 9, 6)->nullable();
            $table->text('condicionantes')->nullable(); // cifrado (ADR-007)
            $table->string('canal')->default('portal'); // portal | assistido (UC-01.S2)
            $table->foreignId('criado_por')->constrained('users');
            $table->string('estado')->index();
            $table->string('motivo_cancelamento')->nullable();
            $table->boolean('cancelamento_tardio')->default(false);
            $table->dateTime('cancelado_em')->nullable();
            $table->timestamps();

            $table->index(['unidade_saude_id', 'numero_consulta']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pedidos_transporte');
    }
};
