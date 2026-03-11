<?php

namespace App\Repositories;

use App\Models\PessoaJ;

class PessoaJRepository
{
    public function create(array $data)
    {
        return PessoaJ::create($data);
    }

    public function update($idPessoa, array $data)
    {
        $pessoaJ = PessoaJ::where('idPessoa', $idPessoa)->firstOrFail();
        $pessoaJ->update($data);

        return $pessoaJ;
    }

    public function findByCnpj($cnpj, $ignoreId = null)
    {
        $query = PessoaJ::where('Cnpj', $cnpj);

        if ($ignoreId) {
            $query->where('idPessoa', '!=', $ignoreId);
        }

        return $query->get();
    }

    public function getOne($id)
    {
        return PessoaJ::where('idPessoa', $id)->first();
    }
}