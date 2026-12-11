<?php

use Livewire\Attributes\On;
use Livewire\Component;

new class extends Component {

    public bool $cadastro = false;

    public function abrirModal(string $modal)
    {
        $this->$modal = true;
    }

    #[On('fechar-cadastro')]
    public function fecharModal()
    {
        $this->cadastro = false;
    }
};
?>

<div class="main">

    <h1>Ação Social</h1>

    <button wire:click="abrirModal('cadastro')">Cadastrar</button>
    <button>Lista de Cadastrados</button>
    <button>Montar nova chamada</button>

    <livewire:acao_social.lista_atual/>

    @if($cadastro)
        <livewire:acao_social.cadastro/>
    @endif

    <livewire:box-warning/>
</div>
