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
        Schema::create('cadastro_complementar_acao_social', function (Blueprint $table) {
            $table->integer('pessoa_id');
            $table->date('nascimento');
            $table->integer('quantas_pessoas_moran_na_casa');
            $table->boolean('trabalhando');
            $table->string('profissao');
            $table->integer('mais_alguem_trabalha');
            $table->boolean('casa_propria');
            $table->json('familia');
            $table->float('renda_familiar');
            $table->boolean('auxilio_governo');
            $table->string('quem_realizou_cadastro');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cadastro_complementar_acao_social');
    }
};
