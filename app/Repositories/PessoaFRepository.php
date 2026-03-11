<?php

namespace App\Repositories;

use App\Models\PessoaF;

class PessoaFRepository
{
    public function create(array $data)
    {
        return PessoaF::create($data);
    }

    public function update($idPessoa, array $data)
    {
        $pessoaF = PessoaF::where('idPessoa', $idPessoa)->firstOrFail();
        $pessoaF->update($data);

        return $pessoaF;
    }

    public function findByCpf($cpf, $ignoreId = null)
    {
        $query = PessoaF::where('Cpf', $cpf);

        if ($ignoreId) {
            $query->where('idPessoa', '!=', $ignoreId);
        }

        return $query->get();
    }

    public function getOne($id)
    {
        return PessoaF::where('idPessoa', $id)->first();
    }
}