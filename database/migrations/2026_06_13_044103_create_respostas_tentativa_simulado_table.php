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
        Schema::create('respostas_tentativa_simulado', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tentativa_simulado_id')->constrained('tentativas_simulado')->cascadeOnDelete();
            $table->foreignId('pergunta_id')->constrained('perguntas')->cascadeOnDelete();
            $table->foreignId('resposta_id')->constrained('respostas')->cascadeOnDelete();
            $table->boolean('correta')->default(false);
            $table->timestamps();

            $table->unique(['tentativa_simulado_id', 'pergunta_id'], 'res_tent_sim_pergunta_unique');
            $table->index(['tentativa_simulado_id', 'correta'], 'res_tent_sim_correta_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('respostas_tentativa_simulado');
    }
};
