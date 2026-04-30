<?php

namespace App\Services;

use App\Repositories\SubRubricaRepository;

class SubRubricaService
{
    private $repository;

    public function __construct(SubRubricaRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Listar com filtros + paginação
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
     * Criar
     */
    public function criar($data)
    {
        return $this->repository->create([
            'idRubrica' => $data['idrubric'],
            'descricao' => $data['description'],
            'Status' => 1
        ]);
    }

    /**
     * Atualizar
     */
    public function atualizar($id, $data)
    {
        return $this->repository->update($id, [
            'descricao' => $data['description'],
            'idRubrica' => $data['idrubric']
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
}