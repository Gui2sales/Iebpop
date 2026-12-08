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


if (! function_exists('altera_tonalidadev2')) {
    function altera_tonalidadev2(string $tom, string $novo_tom, array $notas) {

        $novas_notas = [];
        $tom_de =  Tons::VALORES_NOTAS[$tom];
        $tom_para = Tons::VALORES_NOTAS[$novo_tom];
        $tp = $tom_para - $tom_de;

        foreach ($notas as $nota) {
            $restante1 = '';
            $restante2 = '';
            $nota_separada1 = '';
            $nota_separada2 = '';
            $nota_montada = '';

            if (str_contains($nota, '/'))
            {
                $pos = strpos($nota, '/');
                $nota_separada1 = substr($nota, 0, $pos);
                $nota_separada2 = substr($nota, $pos + 1);
                $retorno1 = validaQuantidadeNotas($nota_separada1);
                $retorno2 = validaQuantidadeNotas($nota_separada2);

                $notas_limpa1 = somaNotas($retorno1['notaSeparada'], $tp);
                $notas_limpa2 = somaNotas($retorno2['notaSeparada'], $tp);

                $nota_montada = $notas_limpa1.$retorno1['restante'] .
                    '/' . $notas_limpa2.$retorno2['restante'];
            }
            elseif (str_contains($nota, '('))
            {
                $pos1 = strpos($nota, '(');
                $pos2 = strpos($nota, ')');
                $nota_separada1 = substr($nota, 0, $pos1);
                $nota_separada2 = substr($nota, $pos1 + 1 , $pos2 - $pos1);

                $retorno = validaQuantidadeNotas($nota);
            }
            else
            {
                $retorno = validaQuantidadeNotas($nota);
                $notas_limpa1 = somaNotas($retorno['notaSeparada'], $tp);
                $nota_montada = $notas_limpa1.$retorno['restante'];
            }

            $novas_notas[] = $nota_montada;
        }

        return $novas_notas;
    }

    function validaQuantidadeNotas (string $nota)
    {
        $nota_separada1 = '';
        $nota_separada2 = '';
        $restante = '';

        if ( mb_strlen($nota, 'UTF-8') == 1)
        {
            $nota_separada1 = $nota;
        }
        elseif (mb_strlen($nota, 'UTF-8') == 2)
        {
            if (
                (str_contains($nota, '#') && strpos($nota, '#') == 1)
                ||
                (str_contains($nota, 'b') && strpos($nota, 'b') == 1)
            )
            {
                $nota_separada1 = $nota;
            }
            elseif (
                (str_contains($nota, 'm') && strpos($nota, 'm') == 1)
                ||
                (is_numeric(mb_substr($nota, 1,1)))
            )
            {
                $nota_separada1 = mb_substr($nota, 0, 1);
                $restante = mb_substr($nota, 1, 1);
            }
        }
        elseif (mb_strlen($nota, 'UTF-8') > 2)
        {
            if (
                (str_contains($nota, '#') && strpos($nota, '#') == 1)
                ||
                (str_contains($nota, 'b') && strpos($nota, 'b') == 1)
            )
            {
                $nota_separada1 = mb_substr($nota, 0, 2);
                $restante = mb_substr($nota, 2, 5);
            }
            elseif (
                (str_contains($nota, 'm') && strpos($nota, 'm') == 1)
                ||
                (is_numeric(mb_substr($nota,1,1)))
                )
            {
                $nota_separada1 = mb_substr($nota, 0, 1);
                $restante = mb_substr($nota, 1, 5);
            }
            elseif (is_numeric(mb_substr($nota,2,1)))
            {
                $nota_separada1 = mb_substr($nota, 0, 2);
                $restante = mb_substr($nota, 2, 5);
            }
            elseif (str_contains($nota, 'sus'))
            {
                $pos = strpos($nota, 'sus');
                $nota_separada1 = mb_substr($nota, 0, $pos);
                $restante = mb_substr($nota, $pos, 10);
            }
        }

        return [ 'notaSeparada' => $nota_separada1, 'restante' => $restante];
    }

    function somaNotas (string $nota, int $soma)
    {
        $nova_nota = Tons::VALORES_NOTAS[$nota];
        $nova_nota = $nova_nota + $soma;

        if ($nova_nota > 12) { $nova_nota -= 12; }
        if ($nova_nota < 1) { $nova_nota += 12; }

        $nova_nota = Tons::NOTAS_VALORES[$nova_nota];

        return $nova_nota;
    }
}
