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
        Schema::create('historico_acao_social', function (Blueprint $table) {
            $table->integer('pessoa_id');
            $table->integer('cesta');
            $table->integer('quantas_retirou_total');
            $table->timestamps('data_ultima_chamada');
            $table->boolean('reitrou');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('historico_acao_social');
    }
};
