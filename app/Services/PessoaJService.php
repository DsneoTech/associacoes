<?php

namespace App\Services;

use App\Repositories\PessoaRepository;
use App\Repositories\PessoaJRepository;
use App\Services\PessoaJFService;
use Illuminate\Support\Facades\DB;

class PessoaJService
{
    protected $pessoaRepo;
    protected $pessoaJRepo;
    protected $pessoaJFService;

    public function __construct(
        PessoaRepository $pessoaRepo,
        PessoaJRepository $pessoaJRepo,
        PessoaJFService $pessoaJFService
    ) {
        $this->pessoaRepo = $pessoaRepo;
        $this->pessoaJRepo = $pessoaJRepo;
        $this->pessoaJFService = $pessoaJFService;
    }

    public function create(array $data, $socios)
    {
        $this->validate($data);

        return DB::transaction(function () use ($data, $socios) {

            $pessoa = $this->pessoaRepo->create([
                'Nome' => $data['Nome'],
                'Status' => 1,
                'TipoPessoa' => 'J'
            ]);

            $this->pessoaJRepo->create([
                'idPessoa' => $pessoa->idPessoa,
                'RazaoSocial' => $data['RazaoSocial'],
                'Cnpj' => $data['Cnpj'],
                'Ie' => $data['Ie'] ?? null
            ]);

            $this->pessoaJFService->createPartners($pessoa->idPessoa, $socios);

            return $pessoa;
        });
    }

    private function validate($data)
    {
        if (empty($data['Nome']) || empty($data['Cnpj']) || empty($data['RazaoSocial'])) {
            throw new \Exception("Falta informação obrigatória");
        }
    }
}