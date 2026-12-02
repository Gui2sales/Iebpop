<?php

use Livewire\Component;

new class extends Component {

};
?>

<div class="main">

    <h1>Ação Social</h1>

    <button>Cadastrar</button>
    <button>Lista de Cadastrados</button>
    <button>Montar nova chamada</button>

    <livewire:acao_social.lista_atual/>
    <livewire:acao_social.cadastro/>
</div>
