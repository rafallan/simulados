<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('simulados', function (Blueprint $table) {
            $table->unsignedSmallInteger('limite_tentativas_por_usuario')
                ->default(1)
                ->after('quantidade_respostas_por_pergunta');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('simulados', function (Blueprint $table) {
            $table->dropColumn('limite_tentativas_por_usuario');
        });
    }
};
