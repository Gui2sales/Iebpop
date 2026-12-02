<?php

use Livewire\Component;

new class extends Component
{
    public array $cadastro = [];

    public function salvar()
    {
        dd($this->cadastro);
    }
};
?>

<div class="caixa-flutuante">
    <div class="formulario">
        <div class=""><label for="nome">Nome:</label><input type="text" name="nome" id="nome" wire:model="cadastro['nome']"></div>
        <div class=""><label for="cfp">CPF:</label><input type="text" name="cfp" id="cfp" wire:model="cadastro['cfp']"></div>
        <div class=""><label for="telefone">Telefone:</label><input type="text" name="telefone" id="telefone" wire:model="cadastro['telefone']"></div>
        <div class=""><label for="endereco">Endereço:</label><input type="text" name="endereco" id="endereco" wire:model="cadastro['endereco']"></div>
        <div class=""><label for="nascimento">Data de Nascimento:</label><input type="text" name="nascimento" id="nascimento" wire:model="cadastro['nascimento']"></div>
        <div class=""><label for="quantas_pessoas">Quantas pessoas moram na casa?</label><input type="text" name="quantas_pessoas" id="quantas_pessoas" wire:model="cadastro['quantas_pessoas']"></div>
        <div class=""><label for="trablhando">Está trablhando?</label><input type="text" name="trablhando" id="trablhando" wire:model="cadastro['trablhando']"></div>
        <div class=""><label for="profissao">Profissao:</label><input type="text" name="profissao" id="profissao" wire:model="cadastro['profissao']"></div>
        <div class=""><label for="mais_alguem_trabalha">Mais alguém trabalha na casa?</label><input type="text" name="mais_alguem_trabalha" id="mais_alguem_trabalha" wire:model="cadastro['mais_alguem_trabalha']"></div>
        <div class=""><label for="casa_propria">Casa própria?</label><input type="text" name="casa_propria" id="casa_propria" wire:model="cadastro['casa_propria']"></div>
        <div class=""><label for="familia">Familia</label><input type="text" name="familia" id="familia" wire:model="cadastro['familia']"></div>
        <div class=""><label for="renda_familiar">Renda familiar:</label><input type="text" name="renda_familiar" id="renda_familiar" wire:model="cadastro['renda_familiar']"></div>
        <div class=""><label for="auxilio_governo">Recebe auxilio do governo?</label><input type="text" name="auxilio_governo" id="auxilio_governo" wire:model="cadastro['auxilio_governo']"></div>
        <div class=""><label for="auxilio_quanto">Qual valor:</label><input type="text" name="auxilio_quanto" id="auxilio_quanto" wire:model="cadastro['auxilio_quanto']"></div>
        <div class=""><label for="renda_familiar">Renda familiar:</label><input type="text" name="renda_familiar" id="renda_familiar" wire:model="cadastro['renda_familiar']"></div>
        <div class=""><label for="quem_realizou">Quem realizou o cadastro?</label><input type="text" name="quem_realizou" id="quem_realizou" wire:model="cadastro['quem_realizou']"></div>
    </div>

    <button wire:click="salvar"> Salvar </button>
</div>
