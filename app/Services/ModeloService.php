<?php

namespace App\Services;

use App\Repositories\ModeloRepository;

class ModeloService
{
    private $repository;

    public function __construct(ModeloRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Listar com filtros e paginação
     */
    public function listar($filters = [], $perPage = 10)
    {
        return $this->repository->getAll($filters, $perPage);
    }

    /**
     * Buscar por ID
     */
    public function buscar($id)
    {
        return $this->repository->getOne($id);
    }

    /**
     * Criar modelo
     */
    public function criar($data)
    {
        return $this->repository->create([
            'Descricao' => $data['description'],
            'idMarcaVeiculo' => $data['idbrandvehicle'],
            'Status' => 1
        ]);
    }

    /**
     * Atualizar modelo
     */
    public function atualizar($id, $data)
    {
        return $this->repository->update($id, [
            'Descricao' => $data['description'],
            'idMarcaVeiculo' => $data['idbrandvehicle']
        ]);
    }

    /**
     * Soft delete
     */
    public function deletar($id)
    {
        return $this->repository->delete($id);
    }

    /**
     * Undo delete
     */
    public function desfazer($id)
    {
        return $this->repository->undo($id);
    }

    public function getActiveForSelect()
    {
        return $this->repository->getActiveForSelect();
    }
}