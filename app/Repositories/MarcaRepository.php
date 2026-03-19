<?php

namespace App\Repositories;

use App\Models\Marca;

class MarcaRepository
{
    /**
     * Lista marcas com filtros e paginação
     */
    public function getAll(array $filters = [], int $perPage = 10)
    {
        $query = Marca::query();

        // Apenas ativos
        $query->where('Status', 1);

        // Filtro por descrição
        $query->when($filters['search'] ?? null, function ($q, $search) {
            $q->where('Descricao', 'like', "%{$search}%");
        });

        return $query->orderBy('Descricao')
                     ->paginate($perPage);
    }

    /**
     * Busca por ID
     */
    public function findById(int $id)
    {
        return Marca::find($id);
    }

    /**
     * Cria registro
     */
    public function create(array $data)
    {
        return Marca::create($data);
    }

    /**
     * Atualiza registro
     */
    public function update(int $id, array $data)
    {
        $marca = Marca::find($id);

        if ($marca) {
            $marca->update($data);
        }

        return $marca;
    }

    /**
     * Desativa registro
     */
    public function delete(int $id)
    {
        $marca = Marca::find($id);

        if ($marca) {
            $marca->update(['Status' => 0]);
        }

        return $marca;
    }

    /**
     * Reativa registro
     */
    public function activate(int $id)
    {
        $marca = Marca::find($id);

        if ($marca) {
            $marca->update(['Status' => 1]);
        }

        return $marca;
    }
}