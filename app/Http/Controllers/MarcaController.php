<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\MarcaService;

class MarcaController extends Controller
{
    protected MarcaService $marcaService;

    /**
     * Injeta o service de Marca
     */
    public function __construct(MarcaService $marcaService)
    {
        $this->marcaService = $marcaService;
    }

    /**
     * Lista marcas com filtros e paginação
     */
    public function index(Request $request)
    {
        $filters = $request->only(['search']);

        $marcas = $this->marcaService->listar($filters, 10);

        // 🔥 ESSENCIAL PRO AJAX FUNCIONAR
        if ($request->ajax()) {
            return view('marca.partials.table', compact('marcas', 'filters'));
        }

        return view('marca.list', compact('marcas', 'filters'));
    }

    /**
     * Exibe formulário de criação
     */
    public function create()
    {
        return view('marca.create');
    }

    /**
     * Salva uma nova marca
     */
    public function store(Request $request)
    {
        $request->validate([
            'description' => 'required|string|max:255'
        ]);

        $this->marcaService->criar($request->all());

        return redirect()
            ->route('marca.index')
            ->with('success', 'Marca cadastrada com sucesso!');
    }

    /**
     * Exibe formulário de edição
     */
    public function edit(int $id)
    {
        $marca = $this->marcaService->buscar($id);

        if (!$marca) {
            return redirect()
                ->route('marca.index')
                ->with('error', 'Marca não encontrada');
        }

        return view('marca.edit', compact('marca'));
    }

    /**
     * Atualiza uma marca
     */
    public function update(Request $request, int $id)
    {
        $request->validate([
            'description' => 'required|string|max:255'
        ]);

        $marca = $this->marcaService->atualizar($id, $request->all());

        if (!$marca) {
            return redirect()
                ->route('marca.index')
                ->with('error', 'Marca não encontrada');
        }

        return redirect()
            ->route('marca.index')
            ->with('success', 'Marca atualizada com sucesso!');
    }

    /**
     * Desativa uma marca (soft delete)
     */
    public function destroy(int $id)
    {
        $this->marcaService->deletar($id);

        return redirect()
            ->route('marca.index')
            ->with('success', 'Marca desativada com sucesso!');
    }

    /**
     * Reativa uma marca
     */
    public function activate(int $id)
    {
        $this->marcaService->ativar($id);

        return redirect()
            ->route('marca.index')
            ->with('success', 'Marca ativada com sucesso!');
    }

    /**
     * Exibe detalhes da marca
     */
    public function show(int $id)
    {
        $marca = $this->marcaService->buscar($id);

        if (!$marca) {
            return redirect()
                ->route('marca.index')
                ->with('error', 'Marca não encontrada');
        }

        return view('marca.show', compact('marca'));
    }
}