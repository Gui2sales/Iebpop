<?php

use App\Models\Musicas;
use App\Models\Playlist;
use Livewire\Component;

new class extends Component {

    public int $musicaAtual;
    public array $musicas;
    public int $n = 0;

    public function mount()
    {
        $this->getPlaylist();
        $this->getMusicaAtual();
    }

    public function getPlaylist()
    {
        $musicas = Playlist::select('musicas')->orderBy('id', 'desc')->first()->toArray();
        $this->musicas = json_decode($musicas['musicas']);
    }

    public function proximaMusica()
    {
        $this->n++;
        $this->getMusicaAtual();
    }

    public function musicaAnterior()
    {
        $this->n--;
        $this->getMusicaAtual();
    }

    public function getMusicaAtual()
    {
        $this->musicaAtual = $this->musicas[$this->n];
    }
};
?>

<div>
    <div class="cabecalho-playlist">
        <div class="d-inline-block">Música {{$n + 1}}</div>
    </div>

    <div class="botoes-vertical">
        <button wire:click="musicaAnterior" @if($n == 0) disabled @endif>Anterior</button>
        <button wire:click="proximaMusica" @if($n == ( count($musicas) - 1)) disabled @endif>Próxima</button>
        <a href="{{route('Ver cifras')}}">Início</a>
    </div>

    <livewire:pages::cifras
        :id="$musicaAtual"
        :key="'cifra-'.$musicaAtual"
    />
</div>
