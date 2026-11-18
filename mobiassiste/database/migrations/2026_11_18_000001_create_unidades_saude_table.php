<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('unidades_saude', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('morada');
            $table->decimal('latitude', 9, 6);
            $table->decimal('longitude', 9, 6);
            $table->text('segredo_b2b')->nullable(); // cifrado (ADR-007), usado no HMAC do UC-11
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('unidades_saude');
    }
};
