<?php

namespace App\Repositories;

use App\Models\Modelo;

class ModeloRepository
{
    /**
     * Busca modelos com filtro por descrição OU marca
     */
    public function getAll($filters = [])
    {
        $query = Modelo::with('marca')
            ->where('Status', 1);

        if (!empty($filters['search'])) {

            $search = $filters['search'];

            $query->where(function ($q) use ($search) {

                // 🔍 busca na descrição do modelo
                $q->where('Descricao', 'like', "%{$search}%")

                // 🔍 busca na descrição da marca
                ->orWhereHas('marca', function ($q2) use ($search) {
                    $q2->where('Descricao', 'like', "%{$search}%");
                });

            });
        }

        return $query
            ->orderBy('Descricao')
            ->paginate(10);
    }

    /**
     * Buscar por ID
     */
    public function getOne($id)
    {
        return Modelo::with('marca')->find($id);
    }

    /**
     * Criar
     */
    public function create(array $data)
    {
        return Modelo::create($data);
    }

    /**
     * Atualizar
     */
    public function update($id, array $data)
    {
        $modelo = Modelo::find($id);

        if ($modelo) {
            $modelo->update($data);
        }

        return $modelo;
    }

    /**
     * Soft delete
     */
    public function delete($id)
    {
        return Modelo::where('idModeloVeiculo', $id)
            ->update(['Status' => 0]);
    }

    /**
     * Undo delete
     */
    public function undo($id)
    {
        return Modelo::where('idModeloVeiculo', $id)
            ->update(['Status' => 1]);
    }

    public function getActiveForSelect()
    {
        return Modelo::with('marca')
            ->where('Status', 1)
            ->orderBy('Descricao')
            ->get();
    }
}