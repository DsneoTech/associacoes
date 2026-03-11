<?php

namespace App\Http\Controllers;

use App\Services\ModeloService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ModeloController extends Controller
{

    private $service;

    public function __construct(ModeloService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        $modelos = $this->service->listar();

        return view('modelo.list', compact('modelos'));
    }

    public function create()
    {
        $marcas = DB::table('tb_MarcaVeiculo')
            ->where('Status',1)
            ->orderBy('Descricao')
            ->get();

        return view('modelo.create', compact('marcas'));
    }

    public function store(Request $request)
    {

        $this->service->criar([
            'Descricao' => $request->description,
            'idMarcaVeiculo' => $request->idbrandvehicle,
            'Status' => 1
        ]);

        return redirect()->route('modelo.list');
    }

    public function show($id)
    {

        $modelo = $this->service->buscar($id);

        return view('modelo.show', compact('modelo'));
    }

    public function edit($id)
    {

        $modelo = $this->service->buscar($id);

        $marcas = DB::table('tb_MarcaVeiculo')
            ->where('Status',1)
            ->orderBy('Descricao')
            ->get();

        return view('modelo.edit', compact('modelo','marcas'));
    }

    public function update(Request $request, $id)
    {

        $this->service->atualizar([
            'idModeloVeiculo' => $id,
            'Descricao' => $request->description,
            'idMarcaVeiculo' => $request->idbrandvehicle
        ]);

        return redirect()->route('modelo.list');
    }

    public function delete($id)
    {

        $this->service->deletar($id);

        return redirect()->route('modelo.list');
    }

    public function undo($id)
    {

        $this->service->desfazer($id);

        return redirect()->route('modelo.list');
    }

}