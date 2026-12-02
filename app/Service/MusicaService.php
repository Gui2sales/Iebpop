<?php

namespace App\Service;

use App\Models\Musicas;

class MusicaService
{
    public function create(array $data): Musicas
    {
        return Musicas::create($data);
    }
}
