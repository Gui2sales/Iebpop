<?php

use Livewire\Attributes\On;
use Livewire\Attributes\Reactive;
use Livewire\Component;

new class extends Component {

    public array|string $dados;
    public string $cor = 'red';
    public bool $visivel = false;

    #[On('mostrar-aviso')]
    public function mostrar(array|string $dados = [], string $cor = 'red'): void
    {
        $this->dados = $dados;
        $this->cor = $cor;
        $this->visivel= true;
    }

    public function fechaModal(): void
    {
        $this->visivel = !$this->visivel;
    }
};
?>

<div>
    @if($visivel)
        <div class="caixa-avisos">
            <div class="text-right">
                <span class="fechar" wire:click="fechaModal">X</span>
            </div>
            @if(is_array($dados))
                @foreach($dados as $d)
                    <div style="color: {{$cor}};">{{$d}}</div>
                @endforeach
            @else
                <div style="color: {{$cor}};">{{$dados}}</div>
            @endif
        </div>
    @endif
</div>
