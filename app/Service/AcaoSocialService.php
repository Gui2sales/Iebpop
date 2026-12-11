<?php

namespace App\Service;

use App\Models\AcaoSocialCadastro;
use App\Models\AcaoSocialCadastroComplementar;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AcaoSocialService
{
    public function create(array $data): AcaoSocialCadastroComplementar
    {
        return DB::transaction(function () use ($data) {

            $dados = [
                'nome' => $data['nome'],
                'cpf' => $data['cpf'],
                'telefone' => $data['telefone'],
                'endereco' => $data['endereco'],
                'created_at' => now(),
                'updated_at' => now(),
            ];

            $cadastro = AcaoSocialCadastro::create($dados);

            return $this->createComplementar(
                $data,
                $cadastro->id
            );
        });
    }

    public function createComplementar(
        array $data,
        int $id
    ): AcaoSocialCadastroComplementar {

        return AcaoSocialCadastroComplementar::create([
            'pessoa_id' => $id,
            'dados' => $data,
        ]);
    }
}
