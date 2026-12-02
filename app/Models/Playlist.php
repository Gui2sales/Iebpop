<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Playlist extends Model
{
    protected $table = 'musicas_playlist';
    protected $primaryKey = 'id';

    protected $fillable = [
        'data',
        'musicas',
    ];
}
