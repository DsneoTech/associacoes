<?php

namespace App\Repositories;

use App\Models\Pessoa;
use App\Models\Motorista;
use Illuminate\Support\Facades\DB;

class HomeRepository
{
    public function totalAssociates(): int
    {
        return Pessoa::where('Status', 1)
            ->where('TipoPessoa', 0)
            ->count();
    }

    public function totalEmployees(): int
    {
        return Pessoa::where('Status', 1)
            ->where('TipoPessoa', 1)
            ->count();
    }

    public function totalDrivers(): int
    {
        return Motorista::query()
            ->join('tb_Pessoa', 'tb_Pessoa.idPessoa', '=', 'tb_Motorista.idPessoa')
            ->where('tb_Pessoa.Status', 1)
            ->count();
    }

    public function totalAssociatePF(): int
    {
        return Pessoa::where('Status', 1)
            ->where('TipoPessoa', 0)
            ->count();
    }

    public function totalAssociatePJ(): int
    {
        return Pessoa::where('Status', 1)
            ->where('TipoPessoa', 3)
            ->count();
    }

    public function totalVehicles(): int
    {
        return DB::table('tb_Veiculo')
            ->where('Status', 1)
            ->count();
    }
}