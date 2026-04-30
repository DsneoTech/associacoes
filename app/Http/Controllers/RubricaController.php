<?php

namespace App\Http\Controllers;

use App\Services\RubricaService;
use Illuminate\Http\Request;

class RubricaController extends Controller
{
    private $service;

    public function __construct(RubricaService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $filters = [
            'search' => $request->get('search'),
        ];

        $rubricas = $this->service->listar($filters, 10);

        if ($request->ajax()) {
            return view('rubrica.partials.table', compact('rubricas', 'filters'));
        }

        return view('rubrica.list', compact('rubricas', 'filters'));
    }

    public function create()
    {
        return view('rubrica.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'description' => 'required|string|max:255'
        ]);

        $this->service->criar($request->all());

        return redirect()
            ->route('rubrica.list')
            ->with('success', 'Cadastrado com sucesso!');
    }

    public function edit($id)
    {
        $rubrica = $this->service->buscar($id);

        return view('rubrica.edit', compact('rubrica'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'description' => 'required|string|max:255'
        ]);

        $this->service->atualizar($id, $request->all());

        return redirect()
            ->route('rubrica.list')
            ->with('success', 'Atualizado com sucesso!');
    }

    public function delete($id)
    {
        $this->service->deletar($id);

        return redirect()->route('rubrica.list');
    }

    public function undo($id)
    {
        $this->service->ativar($id);

        return redirect()->route('rubrica.list');
    }

    public function show($id)
    {
        $rubrica = $this->service->buscar($id);

        if (!$rubrica) {
            return redirect()->route('rubrica.list');
        }

        return view('rubrica.show', compact('rubrica'));
    }
}