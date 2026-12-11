<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ListaAcaoSocial extends Model
{
    protected $table = 'lista_acao_social';

    protected $primaryKey = 'pessoa_id';

    public $incrementing = false;

    protected $keyType = 'int';

    protected $fillable = [
        'pessoa_id',
        'cesta',
        'data',
        'hora',
        'retirou',
        'created_at',
        'updated_at',
    ];
}
