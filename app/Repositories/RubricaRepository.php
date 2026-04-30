<?php

namespace App\Repositories;

use App\Models\Rubrica;

class RubricaRepository
{
    public function listar($filters, $perPage)
    {
        return Rubrica::query()
            ->buscar($filters['search'] ?? null) // usa scope
            ->ativas() // importante!
            ->orderBy('Descricao')
            ->paginate($perPage);
    }

    public function buscar($id)
    {
        return Rubrica::find($id);
    }

    public function criar($data)
    {
        return Rubrica::create([
            'Descricao' => $data['description'],
            'Status' => 1
        ]);
    }

    public function atualizar($id, $data)
    {
        $rubrica = Rubrica::find($id);

        if (!$rubrica) return false;

        $rubrica->update([
            'Descricao' => $data['description']
        ]);

        return $rubrica;
    }

    public function deletar($id)
    {
        $rubrica = Rubrica::find($id);

        if (!$rubrica) return false;

        return $rubrica->update(['Status' => 0]);
    }

    public function ativar($id)
    {
        $rubrica = Rubrica::find($id);

        if (!$rubrica) return false;

        return $rubrica->update(['Status' => 1]);
    }
}