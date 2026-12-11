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
        Schema::table('cadastro_complementar_acao_social', function (Blueprint $table) {
            $table->dropColumn([
                'nascimento',
                'quantas_pessoas_moran_na_casa',
                'trabalhando',
                'profissao',
                'mais_alguem_trabalha',
                'casa_propria',
                'familia',
                'renda_familiar',
                'auxilio_governo',
                'quem_realizou_cadastro',
            ]);

            $table->json('dados');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cadastro_complementar_acao_social', function (Blueprint $table) {
            $table->dropColumn(['dados', $table->timestamps()]);
        });
    }
};
