<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** UC-05.S2: uma missão é feita por um voluntário ou por uma viatura adaptada de parceiro. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('missoes', function (Blueprint $table) {
            $table->foreignId('voluntario_id')->nullable()->change();
            $table->foreignId('viatura_id')->nullable()->after('voluntario_id')->constrained('viaturas_adaptadas');
        });
    }

    public function down(): void
    {
        Schema::table('missoes', function (Blueprint $table) {
            $table->dropConstrainedForeignId('viatura_id');
        });
    }
};
