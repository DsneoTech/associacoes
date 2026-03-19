<?php

namespace App\Services;

use App\Repositories\MarcaRepository;

class MarcaService
{
    protected MarcaRepository $marcaRepository;

    public function __construct(MarcaRepository $marcaRepository)
    {
        $this->marcaRepository = $marcaRepository;
    }

    /**
     * Lista marcas com filtros
     */
    // public function listar(array $filters = [], int $perPage = 10)
    // {
    //     return $this->marcaRepository->getAll($filters, $perPage);
    // }
    public function listar($filters = [], $perPage = 10)
    {
        $query = \App\Models\Marca::where('Status', 1);

        if (!empty($filters['search'])) {
            $query->where('Descricao', 'like', '%' . $filters['search'] . '%');
        }

        return $query->paginate($perPage);
    }

    /**
     * Busca por ID
     */
    public function buscar(int $id)
    {
        return $this->marcaRepository->findById($id);
    }

    /**
     * Cria nova marca
     */
    public function criar(array $data)
    {
        return $this->marcaRepository->create([
            'Descricao' => $data['description'],
            'Status' => 1
        ]);
    }

    /**
     * Atualiza marca
     */
    public function atualizar(int $id, array $data)
    {
        return $this->marcaRepository->update($id, [
            'Descricao' => $data['description']
        ]);
    }

    /**
     * Desativa marca
     */
    public function deletar(int $id)
    {
        return $this->marcaRepository->delete($id);
    }

    /**
     * Reativa marca
     */
    public function ativar(int $id)
    {
        return $this->marcaRepository->activate($id);
    }
}