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
        Schema::create('tentativas_simulado', function (Blueprint $table) {
            $table->id();
            $table->foreignId('simulado_id')->constrained('simulados')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->dateTime('data_inicio');
            $table->dateTime('data_fim')->nullable();
            $table->integer('acertos')->default(0);
            $table->integer('erros')->default(0);
            $table->decimal('nota', 5, 2)->default(0);
            $table->timestamps();

            $table->index(['simulado_id', 'user_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tentativas_simulado');
    }
};
