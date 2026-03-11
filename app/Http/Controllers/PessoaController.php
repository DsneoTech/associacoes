<?php

namespace App\Http\Controllers;

use App\Services\PessoaService;
use Illuminate\Http\Request;

class PessoaController extends Controller
{

    private $service;

    public function __construct(PessoaService $service)
    {
        $this->service = $service;
    }

    public function counters()
    {
        return response()->json(
            $this->service->getCounters()
        );
    }

    public function birthdays()
    {
        return response()->json(
            $this->service->getBirthdays()
        );
    }

    public function show($id)
    {
        return response()->json(
            $this->service->find($id)
        );
    }

}