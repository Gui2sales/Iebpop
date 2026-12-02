<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Musicas extends Model
{
    protected $table = 'musicas';
    protected $primaryKey = 'id';

    protected $fillable = [
        'titulo',
        'musica',
    ];

    protected function casts(): array
    {
        return [
            'notas' => 'array',
            'musica' => 'array',
        ];
    }
}
