<?php

namespace App\Service;

class AcordeParse
{
    private array $acordesPendentes = [];
    private array $valoresDasNotas = [];

    public function parse(string $texto): array
    {
        $this->acordesPendentes = [];
        $this->valoresDasNotas = [];
        $linhas = preg_split('/\r\n|\r|\n/', $texto);

        $resultado = [
            'esqueleto' => [],
            'musica' => [],
        ];
        $secaoAtual = 'estrofe';
        $linhasDaSecao = [];

        foreach ($linhas as $linha) {
            // Linha vazia: encerra o parágrafo.
            if (trim($linha) === '') {
                $this->finalizarSecao($resultado, $secaoAtual, $linhasDaSecao);
                $this->acordesPendentes = [];

                continue;
            }

            if (preg_match('/^\[(.*?)]$/u', trim($linha), $matches)) {

                $this->finalizarSecao($resultado, $secaoAtual, $linhasDaSecao);
                $secaoAtual = mb_strtolower(trim($matches[1]), 'UTF-8');

                $this->acordesPendentes = [];

                continue;
            }

            if ($this->ehLinhaDeAcordes($linha)) {

                $acordes = $this->extrairAcordes($linha);
                if (in_array($secaoAtual, ['intro', 'solo', 'interludio'], true)) {
                    $linhasDaSecao[] = [
                        'letra' => '',
                        'notas' => array_map(static fn (array $acorde): array => [
                            'nota' => $acorde['nota'],
                            'posicao' => 0,
                        ], $acordes),
                    ];
                } else {
                    $this->acordesPendentes = array_merge($this->acordesPendentes, $acordes);
                }

                continue;
            }

            // Linha de letra: associa os acordes pendentes.
            $notas = $this->acordesPendentes;

            $linhasDaSecao[] = [
                'letra' => $linha,
                'notas' => $notas,
            ];

            $this->acordesPendentes = [];
        }

        $this->finalizarSecao($resultado, $secaoAtual, $linhasDaSecao);
        $this->acordesPendentes = [];

        $notasArray = [];

        foreach ($this->valoresDasNotas as $nota => $valor) {
            $notasArray[] = $nota;
        }

        return [
            'esqueleto' => $resultado['esqueleto'],
            'musica' => $resultado['musica'],
            'notas' => $notasArray,
        ];
    }

    private function ehLinhaDeAcordes(string $linha): bool
    {
        preg_match_all('/\S+/u', $linha, $matches);

        if (empty($matches[0])) {
            return false;
        }

        foreach ($matches[0] as $token) {
            // Permite observações como (passagem).
            if (preg_match('/^\(.*\)$/u', $token)) {
                continue;
            }

            if (!$this->ehAcorde($token)) {
                return false;
            }
        }

        return true;
    }

    private function ehAcorde(string $acorde): bool
    {
        return (bool) preg_match(
            '/^[A-G](?:#|b)?(?:[a-zA-Z0-9+#b°ø()\/]*)$/u',
            $acorde
        );
    }

    private function extrairAcordes(string $linha): array
    {
        preg_match_all(
            '/\S+/u',
            $linha,
            $matches,
            PREG_OFFSET_CAPTURE
        );

        $acordes = [];

        foreach ($matches[0] as [$token, $offset]) {

            if (!$this->ehAcorde($token)) {
                continue;
            }

            $acordes[] = [
                'nota' => $this->valorDaNota($token),
                'posicao' => mb_strlen(
                    substr($linha, 0, $offset),
                    'UTF-8'
                ),
            ];
        }

        return $acordes;
    }

    private function valorDaNota(string $nota): int
    {
        if (!array_key_exists($nota, $this->valoresDasNotas)) {
            $this->valoresDasNotas[$nota] = count($this->valoresDasNotas);
        }

        return $this->valoresDasNotas[$nota];
    }

    private function finalizarSecao(
        array &$resultado,
        string $secao,
        array &$linhas
    ): void {
        if ($linhas === []) {
            return;
        }

        if (!array_key_exists($secao, $resultado['musica'])) {
            $resultado['esqueleto'][] = $secao;
            $resultado['musica'][$secao] = [];
        }

        array_push($resultado['musica'][$secao], ...$linhas);
        $linhas = [];
    }
}
