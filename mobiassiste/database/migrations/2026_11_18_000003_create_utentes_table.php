<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('utentes', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->foreignId('ipss_id')->nullable()->constrained('ipss')->nullOnDelete(); // BR-03
            $table->string('grau_mobilidade'); // ligeira | moderada | severa
            $table->text('condicionantes')->nullable(); // cifrado (ADR-007)
            $table->text('morada_recolha');             // cifrado (ADR-007)
            $table->decimal('latitude', 9, 6)->nullable();
            $table->decimal('longitude', 9, 6)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('utentes');
    }
};
