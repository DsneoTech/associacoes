<?php

namespace App\Repositories;

use App\Models\PessoaJF;

class PessoaJFRepository
{
    public function deleteAll($idPessoa)
    {
        PessoaJF::where('idPessoa', $idPessoa)->delete();
    }

    public function createBatch(array $data)
    {
        return PessoaJF::insert($data);
    }

    public function getPartners($idPessoa)
    {
        return PessoaJF::where('idPessoa', $idPessoa)->get();
    }
}