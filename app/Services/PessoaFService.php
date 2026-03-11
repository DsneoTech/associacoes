<?php

namespace App\Services;

use App\Repositories\PessoaRepository;
use App\Repositories\PessoaFRepository;
use Illuminate\Support\Facades\DB;

class PessoaFService
{
    protected $pessoaRepo;
    protected $pessoaFRepo;

    public function __construct(
        PessoaRepository $pessoaRepo,
        PessoaFRepository $pessoaFRepo
    ) {
        $this->pessoaRepo = $pessoaRepo;
        $this->pessoaFRepo = $pessoaFRepo;
    }

    public function create(array $data)
    {
        $this->validate($data);

        return DB::transaction(function () use ($data) {

            $pessoa = $this->pessoaRepo->create([
                'Nome' => $data['Nome'],
                'Status' => 1,
                'TipoPessoa' => 'F'
            ]);

            $this->pessoaFRepo->create([
                'idPessoa' => $pessoa->idPessoa,
                'Sobrenome' => $data['Sobrenome'],
                'Cpf' => $data['Cpf'],
                'Rg' => $data['Rg'] ?? null,
                'Filiacao' => $data['Filiacao'] ?? null,
                'EstadoCivil' => $data['EstadoCivil'] ?? null,
                'Naturalidade' => $data['Naturalidade'] ?? null
            ]);

            return $pessoa;
        });
    }

    private function validate($data)
    {
        if (empty($data['Nome']) || empty($data['Cpf']) || empty($data['Sobrenome'])) {
            throw new \Exception("Falta informação obrigatória");
        }
    }
}