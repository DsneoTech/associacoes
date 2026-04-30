<?php

namespace App\Http\Controllers;

use App\Services\SubRubricaService;
use App\Models\Rubrica;
use Illuminate\Http\Request;

class SubRubricaController extends Controller
{
    private $service;

    public function __construct(SubRubricaService $service)
    {
        $this->service = $service;
    }

   public function index(Request $request)
    {
        $filters = [
            'search' => $request->get('search'),
        ];

        $subrubricas = $this->service->listar($filters, 10);

        if ($request->ajax()) {
            return view('subrubrica.partials.table', compact('subrubricas', 'filters'));
        }

        return view('subrubrica.list', compact('subrubricas', 'filters'));
    }

    public function create()
    {
        $rubricas = Rubrica::where('Status', 1)
            ->orderBy('Descricao')
            ->get();

        return view('subrubrica.create', compact('rubricas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'description' => 'required|string|max:255',
            'idrubric'   => 'required|exists:tb_Rubrica,idRubrica'
        ]);

        $this->service->criar($request->all());

        return redirect()
            ->route('subrubrica.list')
            ->with('success', 'SubRúbrica cadastrada com sucesso!');
    }

    public function show($id)
    {
        $subrubrica = $this->service->buscar($id);

        if (!$subrubrica) {
            return redirect()
                ->route('subrubrica.list')
                ->with('error', 'SubRúbrica não encontrada');
        }

        return view('subrubrica.show', compact('subrubrica'));
    }

    public function edit($id)
    {
        $subrubrica = $this->service->buscar($id);

        if (!$subrubrica) {
            return redirect()
                ->route('subrubrica.list')
                ->with('error', 'SubRúbrica não encontrada');
        }

        $rubricas = Rubrica::where('Status', 1)
            ->orderBy('Descricao')
            ->get();

        return view('subrubrica.edit', compact('subrubrica', 'rubricas'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'description' => 'required|string|max:255',
            'idrubric'   => 'required|exists:tb_Rubrica,idRubrica'
        ]);

        $subrubrica = $this->service->atualizar($id, $request->all());

        if (!$subrubrica) {
            return redirect()
                ->route('subrubrica.list')
                ->with('error', 'SubRúbrica não encontrada');
        }

        return redirect()
            ->route('subrubrica.list')
            ->with('success', 'Atualizada com sucesso!');
    }

    public function destroy($id)
    {
        $this->service->deletar($id);

        return redirect()
            ->route('subrubrica.list')
            ->with('success', 'SubRúbrica desativada!');
    }

    // (opcional)
    public function ativar($id)
    {
        $this->service->desfazer($id);

        return redirect()
            ->route('subrubrica.list')
            ->with('success', 'SubRúbrica ativada!');
    }
}