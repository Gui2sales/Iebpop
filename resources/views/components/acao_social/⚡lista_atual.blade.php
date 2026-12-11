<?php

use App\Service\ListaAcaoSocialService;
use Livewire\Component;

new class extends Component {
    public array $lista = [];
    public string $filtro = '';
    public string $cor = 'withe';

    public function mount(): void
    {
        $this->buscaDados();
    }

    private function buscaDados()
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

    public function marcarEntrega(
        ListaAcaoSocialService $service,
        string $pessoa_id,
        bool $retirou
    ): void
    {
        if(!$retirou)
        {
            $lista = $service->update($pessoa_id, ['retirou' => true]);
        }
        else
        {
            $lista = $service->update($pessoa_id, ['retirou' => false]);
        }
        $this->buscaDados();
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
                <div class="td" style="--tm: span 7; --celular: span 8;">Nome</div>
                <div class="td" style="--tm: span 5; --celular: span 6;">CPF</div>
                <div class="td" style="--tm: span 5; --celular: span 3;">Cesta</div>
                <div class="td" style="--tm: span 5; --celular: span 5;">Horário</div>
                <div class="td only-pc" style="--tm: span 1;"></div>
            </div>
        </div>
        <div class="tabela-corpo">
            @forelse($lista as $l)
                <div class="linha" style="--cor: @if($l->retirou === 0) white @else #14d82c @endif;">
                    <div class="td" style="--tm: span 7; --celular: span 8;">{{$l->nome}}</div>
                    <div class="td" style="--tm: span 5; --celular: span 6;">{{$l->cpf}}</div>
                    <div class="td" style="--tm: span 5; --celular: span 3;">{{$l->cesta}}</div>
                    <div class="td" style="--tm: span 5; --celular: span 5;">{{$l->hora}}</div>
                    <div class="td only-pc" style="--tm: span 1;">
                        <svg class="icone check"
                             wire:click="marcarEntrega({{$l->pessoa_id}}, {{$l->retirou}})"
                             xmlns="http://www.w3.org/2000/svg"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke-width="1.5"
                             stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                        </svg>
                        <svg class="icone"
                             xmlns="http://www.w3.org/2000/svg"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke-width="1.5"
                             stroke="currentColor"
                        >
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"/>
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                        </svg>
                    </div>
                </div>
            @empty
                <div class="linha" style="--cor: {{$cor}};">
                    <div class="td" style="--tamanho: 100%; --celular: 100%;">Nenhuma lista ativa no momento.</div>
                </div>
            @endforelse
        </div>
    </div>
</div>
