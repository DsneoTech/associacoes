<?php

namespace App\Repositories;

use App\Models\Veiculo;
use App\Models\Pessoa;
use App\Models\Motorista;

class HomeRepository
{

    // public function totalVehicles()
    // {
    //     return Veiculo::where('Status',1)->count();
    // }

    public function totalAssociates()
    {
        return Pessoa::where('Status',1)->count();
    }

    // public function totalDrivers()
    // {
    //     return Motorista::where('Status',1)->count();
    // }

    // public function totalVehiclesWithEngine()
    // {
    //     return Veiculo::where('Motor',1)->count();
    // }

    // public function totalVehiclesWithoutEngine()
    // {
    //     return Veiculo::where('Motor',0)->count();
    // }

    // public function totalVehiclesWithBlocker()
    // {
    //     return Veiculo::where('Bloqueador',1)->count();
    // }

    public function totalAssociatePF()
    {
        return Pessoa::where('TipoPessoa','F')->count();
    }

    public function totalAssociatePJ()
    {
        return Pessoa::where('TipoPessoa','J')->count();
    }

}