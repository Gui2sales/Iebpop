<?php

use App\Models\Musicas;
use App\Models\Playlist;
use App\Service\PlaylistService;
use Livewire\Component;

new class extends Component {

    public array $musicas = [];
    public array $playlists = [];
    public string $filtro = "";

    public function mount(): void
    {
        $this->montaArrayMusicas();
        $this->getPlaylistAtual();
    }

    private function montaArrayMusicas(string $filtro = ""): void
    {
        $this->musicas = Musicas::whereLike('titulo', '%' . $filtro . '%')->orderBy('titulo')->get()->toArray();
    }

    private function getPlaylistAtual(): void
    {
        $playlist = Playlist::select('musicas')->orderBy('id', 'desc')->first()->toArray();
        $playlist = str_replace(']','',(str_replace('[','',$playlist['musicas'])));
        $musicas = Musicas::whereIn('id', explode(',',$playlist))->get()->toArray();
        $this->playlists = $musicas;
    }

    public function updatedFiltro(): void
    {
        $this->montaArrayMusicas($this->filtro);
    }

    public function vaiPara(string $rota, int $id = 0): \Illuminate\Http\RedirectResponse
    {
        if ($id == 0) {
            return redirect()->route($rota);
        }

        return redirect()->route($rota, ['id' => $id]);
    }

    public function limpar()
    {
        $this->filtro = "";
        $this->montaArrayMusicas();
    }

    public function atualizarPlaylist($id, $position, $grupo): void
    {
        if ($grupo !== 'quadro') {
            return;
        }

        $id = (int)$id;

        $indiceAtual = array_search(
            $id,
            array_column($this->playlists, 'id')
        );

        if ($indiceAtual !== false) {
            $musica = $this->playlists[$indiceAtual];
            array_splice(
                $this->playlists,
                $indiceAtual,
                1
            );

        } else {
            $musica = Musicas::findOrFail($id)->toArray();

        }

        $position = max(0, min((int)$position, count($this->playlists)));

        array_splice(
            $this->playlists,
            $position,
            0,
            [$musica]
        );
    }

    public function ordenarDisponiveis($id, $position): void
    {
        $this->playlists = array_values(
            array_filter(
                $this->playlists,
                fn($musica) => (int)$musica['id'] !== (int)$id
            )
        );
    }

    public function salvaPlaylist(Playlist $playlist): void
    {
        $musicas = array_column($this->playlists, 'id');
        $playlist::insert(['data' => now()->format('Y-m-d'), 'musicas' => json_encode($musicas)]);
    }
};
?>

<div class="main">

    <div class="cabecalho-playlist">
        <h1 class="mr-5">Cifras</h1>
        <button class="h-10" wire:click="vaiPara('home',0)"> Home</button>
    </div>

    <div class="card">
        <button wire:click="vaiPara('Criar cifras',0)"> Criar Músicas</button>
        <button class="ml-5" wire:click="salvaPlaylist"> Criar Playlist</button>
    </div>

    <div class="card">
        <h2>Músicas cadastradas</h2>
        <div>
            <input
                class="pesquisa"
                type="text"
                name="titulo"
                id="titulo"
                placeholder="Pesquise pelo nome da música..."
                wire:model.live="filtro"
            >
            <button class="ml-5" wire:click="limpar"> Limpar</button>
        </div>

        <div class="w-100 agrupar">
            <div
                class="w-50 quadro"
                wire:sort="ordenarDisponiveis"
                wire:sort:group="musicas"
                wire:sort:group-id="disponiveis"
            >
                @forelse($musicas as $m)
                    <div
                        wire:key="musica-{{ $m['id'] }}"
                        wire:sort:item="{{ $m['id'] }}"
                        wire:click="vaiPara('cifra', {{ $m['id'] }})"
                        class="musicas-selecionar"
                    >
                        {{ $m['titulo'] }} ({{ $m['musica']['tom'] ?? '' }})
                    </div>
                @empty
                    <div class="center"> Nada encontrado.</div>
                @endforelse
            </div>

            <div
                class="w-50 quadro"
                wire:sort="atualizarPlaylist"
                wire:sort:group="musicas"
                wire:sort:group-id="quadro"
                wire:sort:handle
            >
                <div wire:sort:ignore wire:click="vaiPara('Playlists')">Tocar a Playlist</div>
                @forelse($playlists as $p)
                    <div
                        wire:key="playlist-{{ $p['id'] }}"
                        wire:sort:item="{{ $p['id'] }}"
                        wire:click="vaiPara('cifra', {{ $m['id'] }})"
                        class="musicas-selecionar"
                    >
                        {{ $p['titulo'] }} ({{ $p['musica']['tom'] ?? '' }})
                    </div>
                @empty
                    <div class="center">
                        Arraste as músicas para cá.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
