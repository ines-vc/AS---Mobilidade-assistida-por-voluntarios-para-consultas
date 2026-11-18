<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('eventos_b2b', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unidade_saude_id')->constrained('unidades_saude');
            $table->string('id_evento');
            $table->string('tipo'); // fim_consulta | entrada_consulta
            $table->string('numero_consulta');
            $table->dateTime('ocorrido_em');
            $table->foreignId('missao_id')->nullable()->constrained('missoes');
            $table->timestamps();

            $table->unique(['unidade_saude_id', 'id_evento']); // idempotência
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('eventos_b2b');
    }
};
