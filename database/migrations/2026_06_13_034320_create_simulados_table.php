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
        Schema::create('simulados', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('assunto');
            $table->text('descricao')->nullable();
            $table->integer('quantidade_perguntas');
            $table->tinyInteger('quantidade_respostas_por_pergunta');
            $table->enum('status', ['rascunho', 'publicado', 'arquivado'])->default('rascunho')->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('simulados');
    }
};
