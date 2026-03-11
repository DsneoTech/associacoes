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

    public function listar()
    {
        return $this->repository->getAll();
    }

    public function buscar($id)
    {
        return $this->repository->getOne($id);
    }

    public function criar($data)
    {
        return $this->repository->create($data);
    }

    public function atualizar($data)
    {
        return $this->repository->update($data);
    }

    public function deletar($id)
    {
        return $this->repository->delete($id);
    }

    public function desfazer($id)
    {
        return $this->repository->undo($id);
    }

}