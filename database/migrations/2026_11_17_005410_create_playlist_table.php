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
        Schema::create('musicas_playlist', function (Blueprint $table) {
            $table->id();
            $table->date('data');
            $table->json('musicas');
        });

        Schema::create('musicas_historico', function (Blueprint $table) {
            $table->id();
            $table->date('data');
            $table->foreignId('musicas_id')->constrained();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('musicas_playlist');

        Schema::dropIfExists('musicas_historico');
    }
};
