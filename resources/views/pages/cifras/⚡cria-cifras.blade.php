<?php

use App\Service\AcordeParse;
use App\Service\MusicaService;
use Livewire\Component;

new class extends Component {

    public string $titulo = '';
    public string $cifra = '';
    public array $musica = [];
    public array $notas = [];
    public string $esqueleto = '';
    public array $esqueletoArray = [];
    public string $tom = '';

    public function salvar(MusicaService $musicaService): void
    {
        $musica = $this->musica;
        $musica['tom'] = strtoupper($this->tom);
        $musicaService->create([
            'titulo' => $this->titulo,
            'musica' => $musica,
        ]);

        $this->voltar();
    }

    public function atualizaVizual(AcordeParse $acordeParse): void
    {
        $this->musica = $acordeParse->parse($this->cifra);
        $this->notas = $this->musica['notas'];
        $this->esqueleto = implode(',', $this->musica['esqueleto']);
        $this->esqueletoArray = explode(',', $this->esqueleto);
    }

    public function atualizar(): void
    {
        $this->esqueletoArray = explode(',', $this->esqueleto);
        $this->musica['esqueleto'] = $this->esqueletoArray;
    }

    public function apagar(): void{
        $this->titulo = '';
        $this->cifra = '';
        $this->musica = [];
        $this->notas = [];
        $this->esqueleto = '';
        $this->esqueletoArray = [];
        $this->tom = '';
    }

    public function voltar()
    {
        return redirect()->route('Ver cifras');
    }
};
?>

<div class="main">
    <div class="criar-cifra">
        <h1>Cria/Altera Cifras</h1>
        <button wire:click="voltar">Voltar</button>
        <br>
        <div class="card justify-between">
            <div class="campos" style="--width:28%;">
                <label for="titulo" class="mr-1">Título:</label>
                <input
                    class="w-100"
                    type="text"
                    name="titulo"
                    id="titulo"
                    wire:model="titulo"
                >
            </div>
            <div class="campos" style="--width:5%;">
                <label for="tom" class="mr-1">Tom:</label>
                <input
                    class="w-10"
                    type="text"
                    name="tom"
                    id="tom"
                    wire:model="tom"
                >
            </div>
            <div class="campos" style="--width:60%;">
                <label for="esqueleto" class="mr-1">Esqueleto:</label>
                <input
                    class="w-100"
                    type="text"
                    name="esqueleto"
                    id="esqueleto"
                    wire:model="esqueleto"
                    value="{{$esqueleto}}"
                >
                <button class="botao" wire:click="atualizar">Atualizar</button>
            </div>
            <button class="botao" wire:click="salvar">Salvar</button>
        </div>
        <div class="card">
            <div class="campos w-100">
                <h3>Cole aqui:</h3>
                <button wire:click="apagar">Apagar</button>
                <button wire:click="atualizaVizual">Vizualiar</button>
            </div>
            <div class="cifra-comparativo w-100">
                <textarea
                    placeholder="quadro de apoio"
                    rows="20"
                    wire:model="cifra"></textarea>
                <div class="cifra-demonstrativo">
                    <div class="cifra">
                        @if($musica)
                            @foreach($esqueletoArray as $e)
                                <p>[{{ucfirst($e)}}]</p>
                                @foreach($musica['musica'][$e] as $p)
                                    @foreach($p['notas'] as $nota)
                                        <span class="notas" style="--posicao:{{$nota['posicao']*3}}px">{{$notas[$nota['nota']]}}</span>
                                    @endforeach
                                    @if(isset($p['letra']))
                                        <p>{{$p['letra']}}</p>
                                    @endif
                                @endforeach
                                <br>
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
