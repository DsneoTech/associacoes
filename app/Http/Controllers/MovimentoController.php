<?php

namespace App\Http\Controllers;

use App\Services\MovimentoService;
use Illuminate\Http\Request;

class MovimentoController extends Controller
{
    public function __construct(
        private MovimentoService $service
    ) {
    }

    public function index(Request $request)
    {
        $filters = [
            'search' => $request->get('search'),
        ];

        $movements = $this->service->paginate($filters, 10);

        if ($request->ajax()) {
            return view('movement.partials.table', compact('movements', 'filters'));
        }

        return view('movement.list', compact('movements', 'filters'));
    }

    public function create()
    {
        return view('movement.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'description' => 'required|string|max:60',
        ]);

        $this->service->create($request->all());

        return redirect()
            ->route('movement.index')
            ->with('success', 'Movimento cadastrado com sucesso.');
    }

    public function edit($id)
    {
        $movement = $this->service->find($id);


        if (!$movement) {

            return redirect()
                ->route('movement.index')
                ->with('error','Movimento não encontrado.');

        }


        return view('movement.edit', compact('movement'));
    }


    public function update(Request $request, $id)
    {

        $request->validate([
            'description' => 'required|string|max:60',
        ]);


        $updated = $this->service->update(
            $id,
            $request->all()
        );


        if (!$updated) {

            return redirect()
                ->route('movement.index')
                ->with('error','Erro ao atualizar movimento.');

        }


        return redirect()
            ->route('movement.index')
            ->with('success','Movimento atualizado com sucesso.');

    }

    public function show($id)
    {
        $movement = $this->service->find($id);

        if (!$movement) {
            return redirect()
                ->route('movement.index')
                ->with('error', 'Movimento não encontrado.');
        }

        return view('movement.show', compact('movement'));
    }

    public function destroy($id)
    {
        $this->service->destroy($id);

        return redirect()
            ->route('movement.index')
            ->with('success', 'Movimento desativado com sucesso.');
    }

    public function restore($id)
    {
        $this->service->restore($id);

        return redirect()
            ->route('movement.index')
            ->with('success', 'Movimento restaurado com sucesso.');
    }

    public function enable($id)
    {
        $this->service->enable($id);

        return redirect()
            ->route('movement.index')
            ->with('success', 'Movimento habilitado com sucesso.');
    }

    public function disable($id)
    {
        $this->service->disable($id);

        return redirect()
            ->route('movement.index')
            ->with('success', 'Movimento desabilitado com sucesso.');
    }
}