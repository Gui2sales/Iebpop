<?php

use App\Support\Tons;
use function Illuminate\Support\enum_value;

if (! function_exists('altera_tonalidade')) {
    function altera_tonalidade(string $tom, string $novo_tom, array $notas) {

        $novas_notas = [];
        $tons =  Tons::MAIORES;
//        dump($tons[$tom]);
        foreach ($notas as $nota) {
            $restante = '';
            $nota_separada2 = '';

//            dump('Nota: ' . $nota . 'é numerico? ' . is_numeric(substr($nota, 1, 1)) . ' E a segunda regra? ' . (substr($nota, 2, 2) == null));
            if ((is_numeric(substr($nota, 1, 1)) && substr($nota, 2, 2) == null) || substr($nota, 1, 1) === '(') {
                $nota_separada = substr($nota, 0, 1);
                $restante = substr($nota, 1);
//                dump('Nota: ' . $nota_separada . '  // Restante:' . $restante);
            } elseif (substr($nota, 2, 3) == 'm' || substr($nota, 1, 2) == 'm') {
                $nota_separada = $nota;
//                dump('Nota: ' . $nota_separada . '  // Restante:' . $restante);
            } elseif (str_contains($nota, '/')) {
                $posicao = strpos($nota, '/');
                $nota_separada = substr($nota, 0, $posicao);
                $nota_separada2 = substr($nota, $posicao + 1);
                if (is_numeric(substr($nota_separada, 1)) || substr($nota_separada2, $posicao) == '/') {
                    $restante = substr($nota, $posicao - 1);
                    $nota_separada2 = '';
                }
//                dump('nota: ' . $nota_separada . '   // Nota separada2: ' . $nota_separada2 . '  // Restante: ' . $restante);
            } elseif ((substr($nota, 1) == '#' || substr($nota, 1) == 'm' || substr($nota, 1) == '#m') && !str_contains($nota, '/')) {
                $nota_separada = $nota;
//                dump('Nota: ' . $nota . ' // Nota Separada: ' . $nota_separada . '  // Restante:' . $restante);
            }
            else {
                $nota_separada = substr($nota, 0, 1);
                $restante = substr($nota, 1);
//                dump('Nota: ' . $nota . ' // Nota Separada: ' . $nota_separada . '  // Restante:' . $restante);
            }

            if ($nota_separada2 !== '') {
                $restante = array_search_like($nota_separada2, $tons[$tom]);
                $restante = '/' . $tons[$novo_tom][$restante];
                $nota_separada2 = '';
            }

            $base = array_search($nota_separada, $tons[$tom]);
            $nota_nova = $tons[$novo_tom][$base];

            $novas_notas[] = $nota_nova.$restante;
//            dump('Nota Original:' . $nota . ' // Nota Separada:'.$nota_separada . " // numero: ".$base . " // nota nova:".$nota_nova . " // tom de :" . $tom . " // tom para:" . $novo_tom);
        }
//        dump($novas_notas);
        return $novas_notas;
    }

    function array_search_like(string $termo, array $array) {
        foreach ($array as $indice => $valor) {
            if (stripos((string)$valor, $termo) !== false) {
                return $indice;
            }
        }
        return false;
    }
}
