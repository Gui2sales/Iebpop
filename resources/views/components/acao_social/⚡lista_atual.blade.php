<?php

use Livewire\Component;

new class extends Component
{
    public array $lista = [];
    public string $filtro = '';
    public string $entregue = '';
    public string $cor = 'withe';

    public function mount(): void
    {
        $this->lista = DB::table('lista_acao_social')
            ->leftJoin('cadastro_acao_social', 'cadastro_acao_social.id', 'lista_acao_social.pessoa_id')
            ->get()
            ->toArray();
    }

    public function limpar(): void
    {
        $this->filtro = '';
    }

    public function marcarEntrega(string $cpf): void
    {
        $this->entregue = 'Ok';
        $this->cor = '#14d82c';
    }
};
?>

<div class="card">
    <h2>chamada atual</h2>
    <div>
        <input
            class="pesquisa"
            type="text"
            name="filtro"
            id="filtro"
            placeholder="Nome ou documento"
            wire:model.live="filtro"
        >
        <button class="ml-5" wire:click="limpar"> Limpar</button>
    </div>
    <div class="tabela">
        <div class="tabela-cabeca">
            <div class="linha">
                <div class="td" style="--tamanho: 42%; --celular: calc(100% - 277px);">Nome</div>
                <div class="td" style="--tamanho: 22%; --celular: 100px;">CPF</div>
                <div class="td" style="--tamanho: 15%; --celular: 79px;">Cesta</div>
                <div class="td" style="--tamanho: 10%; --celular: 58px;">Horário</div>
                <div class="td" style="--tamanho: 11%; --celular: 40px;"></div>
            </div>
        </div>
        <div class="tabela-corpo">
            @forelse($lista as $l)
                <div class="linha" style="--cor: {{$cor}};">
                    <div class="td" style="--tamanho: 42%; --celular: calc(100% - 277px);">{{$l->nome}}</div>
                    <div class="td" style="--tamanho: 22%; --celular: 100px;">{{$l->cpf}}</div>
                    <div class="td" style="--tamanho: 15%; --celular: 79px;">{{$l->cesta}}</div>
                    <div class="td" style="--tamanho: 10%; --celular: 58px;">{{$l->hora}}</div>
                    <div class="td botao" style="--tamanho: 11%; --celular: 40px;" wire:click="marcarEntrega({{$l->cpf}})">{{$l->retirou}}</div>
                </div>
            @empty
                <div class="linha" style="--cor: {{$cor}};">
                    <div class="td" style="--tamanho: 100%; --celular: 100%;">Nenhuma lista ativa no momento.</div>
                </div>
            @endforelse
        </div>
    </div>
</div>
