<?php

use Livewire\Component;

new class extends Component
{
    public string $tom;
    public array $notas;
    public string $novoTom = '';

    public function alteraTom (string $novoTom): void
    {
        $novasNotas = altera_tonalidadev2($this->tom, $novoTom, $this->notas);
        $this->tom = $novoTom;
        $this->notas = $novasNotas;

        $this->dispatch('tom-alterado', tom: $novoTom, notas: $novasNotas);
    }

    public function fechar()
    {
        $this->dispatch('tom-alterado', tom: $this->tom, notas: $this->notas);
    }
};
?>

<div>
    <div class="box-seleciona-tons" wire:click.outside="fechar">
        <table>
            <tr>
                <td wire:click="alteraTom('C')">C</td>
                <td wire:click="alteraTom('Db')">Db</td>
                <td wire:click="alteraTom('D')">D</td>
            </tr>
            <tr>
                <td wire:click="alteraTom('Eb')">Eb</td>
                <td wire:click="alteraTom('E')">E</td>
                <td wire:click="alteraTom('F')">F</td>
            </tr>
            <tr>
                <td wire:click="alteraTom('F#')">F#</td>
                <td wire:click="alteraTom('G')">G</td>
                <td wire:click="alteraTom('Ab')">Ab</td>
            </tr>
            <tr>
                <td wire:click="alteraTom('A')">A</td>
                <td wire:click="alteraTom('Bb')">Bb</td>
                <td wire:click="alteraTom('B')">B</td>
            </tr>
        </table>
    </div>
</div>
