<?php

namespace App\Repositories;

use App\Models\SubRubrica;

class SubRubricaRepository
{
    /**
     * Listagem com filtro + paginação
     */
    public function getAll($filters = [], $perPage = 10)
    {
        return SubRubrica::with('rubrica')

            ->where('Status', 1)

            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($q) use ($search) {

                    $q->where('descricao', 'like', "%{$search}%")
                      ->orWhereHas('rubrica', function ($q2) use ($search) {
                          $q2->where('Descricao', 'like', "%{$search}%");
                      });

                });
            })

            ->orderBy('descricao')
            ->paginate($perPage);
    }

    /**
     * Buscar por ID
     */
    public function getOne($id)
    {
        return SubRubrica::with('rubrica')->find($id);
    }

    /**
     * Criar
     */
    public function create($data)
    {
        return SubRubrica::create($data);
    }

    /**
     * Atualizar
     */
    public function update($id, $data)
    {
        $item = SubRubrica::find($id);

        if (!$item) return null;

        $item->update($data);

        return $item;
    }

    /**
     * Soft delete
     */
    public function delete($id)
    {
        $item = SubRubrica::find($id);

        if ($item) {
            $item->Status = 0;
            $item->save();
        }

        return $item;
    }

    /**
     * Undo delete
     */
    public function undo($id)
    {
        $item = SubRubrica::find($id);

        if ($item) {
            $item->Status = 1;
            $item->save();
        }

        return $item;
    }
}