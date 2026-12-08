<?php

namespace App\Support;

class Tons
{
    public const MAIORES = [
        'C'  => ['C', 'Dm', 'Em', 'F', 'G', 'Am', 'Bdim'],
        'Db' => ['Db', 'Ebm', 'Fm', 'Gb', 'Ab', 'Bbm', 'Cdim'],
        'D'  => ['D', 'Em', 'F#m', 'G', 'A', 'Bm', 'C#dim'],
        'Eb' => ['Eb', 'Fm', 'Gm', 'Ab', 'Bb', 'Cm', 'Ddim'],
        'E'  => ['E', 'F#m', 'G#m', 'A', 'B', 'C#m', 'D#dim'],
        'F'  => ['F', 'Gm', 'Am', 'Bb', 'C', 'Dm', 'Edim'],
        'F#' => ['F#', 'G#m', 'A#m', 'B', 'C#', 'D#m', 'E#dim'],
        'G'  => ['G', 'Am', 'Bm', 'C', 'D', 'Em', 'F#dim'],
        'Ab' => ['Ab', 'Bbm', 'Cm', 'Db', 'Eb', 'Fm', 'Gdim'],
        'A'  => ['A', 'Bm', 'C#m', 'D', 'E', 'F#m', 'G#dim'],
        'Bb' => ['Bb', 'Cm', 'Dm', 'Eb', 'F', 'Gm', 'Adim'],
        'B'  => ['B', 'C#m', 'D#m', 'E', 'F#', 'G#m', 'A#dim'],
    ];

    public const NOTAS_VALORES = [
        1   => 'C' ,
        2   => 'C#',
        3   => 'D' ,
        4   => 'D#',
        5   => 'E' ,
        6   => 'F' ,
        7   => 'F#',
        8   => 'G' ,
        9   => 'G#',
        10  => 'A' ,
        11  => 'A#',
        12  => 'B' ,
    ];

    public const VALORES_NOTAS = [
        'C'  => 1,
        'C#' => 2,
        'Db' => 2,
        'D'  => 3,
        'D#' => 4,
        'Eb' => 4,
        'E'  => 5,
        'F'  => 6,
        'F#' => 7,
        'Gb' => 7,
        'G'  => 8,
        'G#' => 9,
        'Ab' => 9,
        'A'  => 10,
        'A#' => 11,
        'Bb' => 11,
        'B'  => 12,
    ];
}
