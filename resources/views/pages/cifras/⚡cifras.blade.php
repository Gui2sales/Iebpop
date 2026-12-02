<?php

use App\Models\Musicas;
use Livewire\Attributes\On;
use Livewire\Component;

new class extends Component {

    public int $id;
    public array $notas;
    public string $tom;
    public string $titulo;
    public array $musica;

    public bool $modaAlterarTom = false;

    public function mount(int $id): void
    {
        $this->id = $id;
        $musica = Musicas::findOrFail($this->id)->toArray();
        $this->musica = $musica['musica'];
        $this->notas = $this->musica['notas'];
        $this->tom = $this->musica['tom'];
        $this->titulo = $musica['titulo'];
    }

    public function abrirModal(): void
    {
        $this->modaAlterarTom = true;
    }

    #[On('tom-alterado')]
    public function atualizaTom(string $tom, array $notas): void
    {
        $this->tom = $tom;
        $this->notas = $notas;
        $this->fecharModal();
    }

    public function fecharModal(): void
    {
        $this->modaAlterarTom = false;
    }
};
?>

<div>
    @if(!route('Playlists'))
        <a href="{{route('Ver cifras')}}"><button>Início</button></a>
    @endif

    @include('components.⚡view-cifras')
</div>
