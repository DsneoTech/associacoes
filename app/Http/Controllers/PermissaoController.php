<?php

namespace App\Http\Controllers;

use App\Services\PermissaoService;
use Illuminate\Http\Request;

class PermissaoController extends Controller
{
    public function __construct(
        private PermissaoService $service
    ) {
    }

    public function index()
    {
        $profiles = $this->service->getProfiles();

        return view('permission.list', compact('profiles'));
    }

    public function create()
    {
        $permission = [
            'name' => '',
            'menu' => $this->service->getMenu(),
        ];

        return view('permission.create', compact('permission'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:45',
            'menu' => 'required|array',
        ]);

        $this->service->create($request->all());

        return redirect()
            ->route('permission.index')
            ->with('success', 'Permissão cadastrada com sucesso.');
    }

    public function edit($id)
    {
        $permission = $this->service->find($id);

        if (!$permission) {
            return redirect()
                ->route('permission.index')
                ->with('error', 'Permissão não encontrada.');
        }

        return view('permission.edit', compact('permission'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:45',
            'menu' => 'required|array',
        ]);

        $updated = $this->service->update($id, $request->all());

        if (!$updated) {
            return redirect()
                ->route('permission.index')
                ->with('error', 'Permissão não encontrada.');
        }

        return redirect()
            ->route('permission.index')
            ->with('success', 'Permissão atualizada com sucesso.');
    }

    public function destroy($id)
    {
        $deleted = $this->service->delete($id);

        if (!$deleted) {
            return redirect()
                ->route('permission.index')
                ->with('error', 'Usuários cadastrados com essa permissão.');
        }

        return redirect()
            ->route('permission.index')
            ->with('success', 'Permissão excluída com sucesso.');
    }
}