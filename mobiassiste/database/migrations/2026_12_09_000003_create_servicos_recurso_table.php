<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** UC-07 Reencaminhar Pedido para Operador de Recurso (Táxi/TVDE). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('servicos_recurso', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pedido_id')->constrained('pedidos_transporte');
            $table->string('operador');
            $table->string('referencia')->nullable();
            $table->string('motorista')->nullable();
            $table->string('matricula')->nullable();
            $table->decimal('tarifa_eur', 8, 2)->nullable();
            $table->string('estado');      // aceite | cancelado
            $table->dateTime('aceite_em')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('servicos_recurso');
    }
};
