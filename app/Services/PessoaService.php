<?php

namespace App\Services;

use App\Repositories\PessoaRepository;

class PessoaService
{

    private $repository;

    public function __construct(PessoaRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getCounters()
    {
        return [
            'totalassociate' => $this->repository->countActive(),
            'totalassociatepf' => $this->repository->countPF(),
            'totalassociatepj' => $this->repository->countPJ(),
        ];
    }

    public function getBirthdays()
    {
        return $this->repository->getBirthdaysToday();
    }

    public function find($id)
    {
        return $this->repository->find($id);
    }

    public function getActiveForSelect()
    {
        return $this->repository->getActiveForSelect();
    }

}