<?php

use App\Service\AcaoSocialService;
use Livewire\Component;

new class extends Component {

    public array $cadastro = [];
    public string|array $mensagem = [];
    public string $cor = '';
    public bool $visivel = false;

    public function salvar()
    {
        $this->mensagem = [];
        $this->valida();

        if (empty($this->mensagem)) {
            $service = new AcaoSocialService();

            $cadastro = $service->create($this->cadastro);

            $this->dispatch(
                'mostrar-aviso',
                dados: $this->cadastro['nome'] . ' cadastrado(a) com sucesso!',
                cor: 'green'
            );

            $this->fechaModal();
        }
    }

    private function valida(): void
    {
        $regras = [
            'nome' => 'required|string',
            'cpf' => 'required|numeric',
            'telefone' => 'required|numeric',
            'nascimento' => 'required|date',
            'endereco' => 'required|string',
        ];

        $mensagens = [
            'nome.required' => 'O Nome é obrigatório.',
            'cpf.required' => 'O CPF é obrigatório.',
            'cpf.numeric' => 'O CPF só aceita NÚMEROS.',
            'telefone.required' => 'O Telefone é obrigatório.',
            'telefone.numeric' => 'O Telefone só aceita NÚMEROS.',
            'nascimento.required' => 'A Data de nascimento é obrigatória.',
            'endereco.required' => 'O Endereço é obrigatório.',
        ];

        $validator = Validator::make(
            $this->cadastro,
            $regras,
            $mensagens
        );

        $this->mensagem = $validator->errors()->all();

        $this->dispatch(
            'mostrar-aviso',
            dados: $this->mensagem,
            cor: 'red'
        );
    }

    public function fechaModal()
    {
        $this->dispatch('fechar-cadastro');
    }
};
?>

<div class="caixa-flutuante">
    <div class="cabecalho">
        <span>Cadastro de Pessoas</span>
        <span class="fechar" wire:click="fechaModal">X</span>
    </div>
    <form action="" class="formulario">
        <div class="campo" style="--tm: span 4;">
            <label for="nome">Nome:</label>
            <input type="text" name="nome" id="nome" wire:model="cadastro['nome']" placeholder="Digite o nome ...">
        </div>
        <div class="campo" style="--tm: span 3;">
            <label for="cpf">CPF:</label>
            <input type="text" name="cpf" id="cpf" wire:model="cadastro['cpf']" placeholder="Ex: 12345678900">
        </div>
        <div class="campo" style="--tm: span 3;">
            <label for="telefone">Telefone:</label>
            <input type="text" name="telefone" id="telefone" wire:model="cadastro['telefone']" placeholder="Ex: 11912345678">
        </div>
        <div class="campo" style="--tm: span 4;">
            <label for="nascimento">Data de Nascimento:</label>
            <input type="date" name="nascimento" id="nascimento" wire:model="cadastro['nascimento']">
        </div>
        <div class="campo" style="--tm: span 4;">
            <label for="endereco">Endereço:</label>
            <input type="text" name="endereco" id="endereco" wire:model="cadastro['endereco']" placeholder="Ex: Rua, numero - bairro - compl">
        </div>
        <div class="campo" style="--tm: span 3;">
            <label for="casa_propria">Casa própria?</label>
            <select name="casa_propria" id="casa_propria" wire:model="cadastro['casa_propria']">
                <option>Sim</option>
                <option>Não</option>
            </select>
        </div>
        <div class="campo" style="--tm: span 4;">
            <label for="quantas_pessoas">Quantas pessoas moram na casa?</label>
            <input type="number" name="quantas_pessoas" id="quantas_pessoas" wire:model="cadastro['quantas_pessoas']" placeholder="Ex: 0, 1">
        </div>
        <div class="campo" style="--tm: span 3;">
            <label for="profissao">Profissao:</label>
            <input type="text" name="profissao" id="profissao" wire:model="cadastro['profissao']" placeholder="Digite a profissão">
        </div>
        <div class="campo" style="--tm: span 3;">
            <label for="trablhando">Está trablhando?</label>
            <select name="trablhando" id="trablhando" wire:model="cadastro['trablhando']">
                <option>Sim</option>
                <option>Não</option>
            </select>
        </div>
        <div class="campo" style="--tm: span 3;">
            <label for="renda_familiar">Renda familiar:</label>
            <input type="number" name="renda_familiar" id="renda_familiar" wire:model="cadastro['renda_familiar']" placeholder="Ex: 2000">
        </div>
        <div class="campo" style="--tm: span 4;">
            <label for="familia">Familia</label>
            <input type="text" name="familia" id="familia" wire:model="cadastro['familia']" placeholder="Ex: parentesco - nome - idade">
        </div>
        <div class="campo" style="--tm: span 4;">
            <label for="mais_alguem_trabalha">Mais alguém trabalha na casa?</label>
            <select name="mais_alguem_trabalha" id="mais_alguem_trabalha" wire:model="cadastro['mais_alguem_trabalha']">
                <option>Sim</option>
                <option>Não</option>
            </select>
        </div>
        <div class="campo" style="--tm: span 4;">
            <label for="auxilio_governo">Recebe auxilio do governo?</label>
            <select name="auxilio_governo" id="auxilio_governo" wire:model="cadastro['auxilio_governo']">
                <option>Sim</option>
                <option>Não</option>
            </select>
        </div>
        <div class="campo" style="--tm: span 4;">
            <label for="auxilio_quanto">Qual a somatória dos Auxílios?</label>
            <input type="number" name="auxilio_quanto" id="auxilio_quanto" wire:model="cadastro['auxilio_quanto']" placeholder="Ex: 500">
        </div>
        <div class="campo" style="--tm: span 5;">
            <label for="quem_realizou">Quem realizou o cadastro?</label>
            <input type="text" name="quem_realizou" id="quem_realizou" wire:model="cadastro['quem_realizou']" placeholder="Digite SEU nome.">
        </div>
    </form>

    <button wire:click="salvar">Salvar</button>
</div>
