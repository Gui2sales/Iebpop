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
        Schema::create('observacoes_acao_social', function (Blueprint $table) {
            $table->integer('pessoa_id');
            $table->integer('acao_social_id');
            $table->string('quem_registrou');
            $table->text('observacao');
            $table->timestamps('data_do_ocorrido');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('observacoes_acao_social');
    }
};
