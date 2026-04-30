<?php

namespace App\Services;

use App\Repositories\RubricaRepository;

class RubricaService
{
    protected $repository;

    public function __construct(RubricaRepository $repository)
    {
        $this->repository = $repository;
    }

    public function listar($filters, $perPage = 10)
    {
        return $this->repository->listar($filters, $perPage);
    }

    public function buscar($id)
    {
        return $this->repository->buscar($id);
    }

    public function criar($data)
    {
        // regra: padronizar descrição
        $data['description'] = strtoupper(trim($data['description']));

        return $this->repository->criar($data);
    }

    public function atualizar($id, $data)
    {
        $rubrica = $this->repository->buscar($id);

        if (!$rubrica) {
            throw new \Exception('Rubrica não encontrada');
        }

        $data['description'] = strtoupper(trim($data['description']));

        return $this->repository->atualizar($id, $data);
    }

    public function deletar($id)
    {
        $rubrica = $this->repository->buscar($id);

        if (!$rubrica) {
            throw new \Exception('Rubrica não encontrada');
        }

        return $this->repository->deletar($id);
    }

    public function ativar($id)
    {
        $rubrica = $this->repository->buscar($id);

        if (!$rubrica) {
            throw new \Exception('Rubrica não encontrada');
        }

        return $this->repository->ativar($id);
    }
}