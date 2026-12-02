@if($modaAlterarTom)
    <livewire:selecionar-tom :$tom :$notas/>
@endif

<div class="cifra">
    <h1>{{$titulo}}</h1>
    <h2>Tom: <span class="cursor-pointer" wire:click="abrirModal">{{$tom}}</span></h2>
    @foreach($musica['esqueleto'] as $e)
        <p>[{{ucfirst($e)}}]</p>
        @foreach($musica['musica'][$e] as $p)
            @foreach($p['notas'] as $nota)
                <span class="notas" style="--posicao:{{$nota['posicao']}}px">{{$notas[$nota['nota']]}}</span>
            @endforeach
            @if(isset($p['letra']))
                <p>{{$p['letra']}}</p>
            @endif
        @endforeach
        <br>
    @endforeach
</div>
