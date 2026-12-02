<?php

use Illuminate\Support\Facades\Route;

Route::livewire('/', 'pages::home')->name('home');

Route::prefix('cifras')->group(function () {
    Route::livewire('/', 'pages::cifras.home-cifras')->name('Ver cifras');
    Route::livewire('/musica/{id}', 'pages::cifras.cifras')->name('cifra');
    Route::livewire('/cria', 'pages::cifras.cria-cifras')->name('Criar cifras');
    Route::livewire('/playlist', 'pages::cifras.playlist-cifras')->name('Playlists');
});

Route::prefix('administracao')->group(function () {
    Route::prefix('tesouraria')->group(function () {
        Route::livewire('/', 'pages::cifras.home-cifras')->name('Ver cifras');
    });
});

Route::prefix('membros')->group(function () {
    Route::livewire('/', 'pages::cifras.home-cifras')->name('Ver cifras');
});

Route::prefix('acao_social')->group(function () {
    Route::livewire('/', 'pages::acao-social.home')->name('Ação Social');
});
