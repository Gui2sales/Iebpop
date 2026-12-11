<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AcaoSocialCadastro extends Model
{
    protected $table = 'cadastro_acao_social';
    protected $primaryKey = 'id';

    protected $fillable = [
        'nome',
        'cpf',
        'telefone',
        'endereco',
        'created_at',
        'updated_at',
    ];
}
