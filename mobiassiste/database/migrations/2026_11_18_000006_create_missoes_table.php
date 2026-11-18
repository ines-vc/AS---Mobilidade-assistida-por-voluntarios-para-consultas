<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('missoes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pedido_id')->constrained('pedidos_transporte');
            $table->foreignId('voluntario_id')->constrained('voluntarios');
            $table->string('estado')->index();
            $table->decimal('distancia_km', 8, 2)->nullable();
            // Carimbos temporais (UC-08, UC-11 / BR-05)
            $table->dateTime('atribuida_em')->nullable();
            $table->dateTime('aceite_em')->nullable();
            $table->dateTime('recolha_em')->nullable();
            $table->dateTime('chegada_em')->nullable();
            $table->dateTime('fim_consulta_em')->nullable();
            $table->dateTime('alerta_regresso_em')->nullable();
            $table->dateTime('regresso_em')->nullable();
            $table->dateTime('concluida_em')->nullable();
            $table->dateTime('cancelada_em')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('missoes');
    }
};
