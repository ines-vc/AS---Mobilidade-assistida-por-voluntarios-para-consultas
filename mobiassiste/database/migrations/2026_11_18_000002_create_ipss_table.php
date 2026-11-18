<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ipss', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->boolean('parceira')->default(true); // BR-03
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            // tecnico_social | operador_ipss | gestor_ipss | voluntario
            $table->string('perfil')->default('tecnico_social')->after('email');
            $table->foreignId('ipss_id')->nullable()->after('perfil')->constrained('ipss')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('ipss_id');
            $table->dropColumn('perfil');
        });
        Schema::dropIfExists('ipss');
    }
};
