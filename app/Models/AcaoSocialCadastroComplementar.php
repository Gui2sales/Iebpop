<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AcaoSocialCadastroComplementar extends Model
{
    protected $table = 'cadastro_complementar_acao_social';

    protected $fillable = [
        'pessoa_id',
        'dados',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'dados' => 'array',
    ];
}
