<?php

namespace App\Http\Controllers;

use App\Services\ModeloService;
use App\Models\Marca;
use Illuminate\Http\Request;

class ModeloController extends Controller
{
    private $service;

    public function __construct(ModeloService $service)
    {
        $this->service = $service;
    }

    /**
     * Listagem com filtro + paginação + AJAX
     */
    public function index(Request $request)
    {
        $filters = [
            'search' => $request->get('search'),
        ];

        $modelos = $this->service->listar($filters, 10);

        // 🔥 AJAX (igual marca)
        if ($request->ajax()) {
            return view('modelo.partials.table', compact('modelos', 'filters'));
        }

        return view('modelo.list', compact('modelos', 'filters'));
    }

    /**
     * Form create
     */
    public function create()
    {
        $marcas = Marca::where('Status',1)
            ->orderBy('Descricao')
            ->get();

        return view('modelo.create', compact('marcas'));
    }

    /**
     * Salvar
     */
    public function store(Request $request)
    {
        $request->validate([
            'description' => 'required|string|max:255',
            'idbrandvehicle' => 'required|exists:tb_MarcaVeiculo,idMarcaVeiculo'
        ]);

        $this->service->criar($request->all());

        return redirect()
            ->route('modelo.list')
            ->with('success', 'Modelo cadastrado com sucesso!');
    }

    /**
     * Visualizar
     */
    public function show($id)
    {
        $modelo = $this->service->buscar($id);

        if (!$modelo) {
            return redirect()->route('modelo.list')
                ->with('error', 'Modelo não encontrado');
        }

        return view('modelo.show', compact('modelo'));
    }

    /**
     * Form edit
     */
    public function edit($id)
    {
        $modelo = $this->service->buscar($id);

        if (!$modelo) {
            return redirect()->route('modelo.list')
                ->with('error', 'Modelo não encontrado');
        }

        $marcas = Marca::where('Status',1)
            ->orderBy('Descricao')
            ->get();

        return view('modelo.edit', compact('modelo','marcas'));
    }

    /**
     * Atualizar
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'description' => 'required|string|max:255',
            'idbrandvehicle' => 'required|exists:tb_MarcaVeiculo,idMarcaVeiculo'
        ]);

        $modelo = $this->service->atualizar($id, $request->all());

        if (!$modelo) {
            return redirect()->route('modelo.list')
                ->with('error', 'Modelo não encontrado');
        }

        return redirect()
            ->route('modelo.list')
            ->with('success', 'Modelo atualizado com sucesso!');
    }

    /**
     * Soft delete
     */
    public function delete($id)
    {
        $this->service->deletar($id);

        return redirect()
            ->route('modelo.list')
            ->with('success', 'Modelo desativado com sucesso!');
    }

    /**
     * Undo delete
     */
    public function undo($id)
    {
        $this->service->desfazer($id);

        return redirect()
            ->route('modelo.list')
            ->with('success', 'Ação desfeita!');
    }
}