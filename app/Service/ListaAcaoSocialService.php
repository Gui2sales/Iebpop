<?php

namespace App\Service;

use App\Models\ListaAcaoSocial;

class ListaAcaoSocialService
{
    public function update(int $id, array $data): ?ListaAcaoSocial
    {
        $lista = ListaAcaoSocial::where('pessoa_id', $id,)->first();

        if (!$lista) {
            return null;
        }

        $lista->update([
            'cesta'   => $data['cesta'] ?? $lista->cesta,
            'data'    => $data['data'] ?? $lista->data,
            'hora'    => $data['hora'] ?? $lista->hora,
            'retirou' => $data['retirou'] ?? $lista->retirou,
        ]);

        return $lista->fresh();
    }
}
