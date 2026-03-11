<?php

namespace App\Services;

use App\Repositories\PessoaJFRepository;

class PessoaJFService
{
    protected $repo;

    public function __construct(PessoaJFRepository $repo)
    {
        $this->repo = $repo;
    }

    public function createPartners($idPessoa, $partners)
    {
        if (!$partners) {
            $this->repo->deleteAll($idPessoa);
            return true;
        }

        $data = [];

        foreach ($partners as $partner) {

            $data[] = [
                'idPessoa' => $idPessoa,
                'idPessoaF' => $partner['idperson']
            ];
        }

        $this->repo->deleteAll($idPessoa);

        return $this->repo->createBatch($data);
    }
}