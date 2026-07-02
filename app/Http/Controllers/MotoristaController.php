<?php

namespace App\Http\Controllers;

use App\Services\MotoristaService;
use Illuminate\Http\Request;

class MotoristaController extends Controller
{
    private MotoristaService $service;

    public function __construct(MotoristaService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $filters = [
            'search' => $request->get('search'),
        ];

        $motorists = $this->service->paginate($filters, 10);

        if ($request->ajax()) {
            return view('motorist.partials.table', compact('motorists', 'filters'));
        }

        return view('motorist.list', compact('motorists', 'filters'));
    }

    public function create()
    {
        $states = $this->service->getStates();

        return view('motorist.create', compact('states'));
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'firstname' => 'required|string|max:100',
            'lastname'  => 'required|string|max:200',
            'cpf'       => 'required|string|max:45',
            'cnh'       => 'nullable|string|max:45',
            'idstate'   => 'required|integer|exists:tb_Estado,idEstado',
            'idcity'    => 'required|integer|exists:tb_Cidade,idCidade',
            'address'   => 'nullable|string|max:300',
            'number'    => 'nullable|string|max:45',
            'district'  => 'nullable|string|max:45',
            'complement'=> 'nullable|string|max:45',
            'cep'       => 'nullable|string|max:45',
            'contacts'  => 'nullable|array',
        ]);

        $this->service->create($request->all());

        return redirect()
            ->route('motorist.index')
            ->with('success', 'Motorista cadastrado com sucesso.');
    }

    public function show($id)
    {
        $motorist = $this->service->find($id);

        if (!$motorist) {
            return redirect()
                ->route('motorist.index')
                ->with('error', 'Motorista não encontrado.');
        }

        return view('motorist.show', compact('motorist'));
    }

    public function edit($id)
    {
        $motorist = $this->service->find($id);

        if (!$motorist) {
            return redirect()
                ->route('motorist.index')
                ->with('error', 'Motorista não encontrado.');
        }

        $states = $this->service->getStates();
        $cities = $this->service->getCitiesByState((int) $motorist->idstate);

        return view('motorist.edit', compact('motorist', 'states', 'cities'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'firstname' => 'required|string|max:100',
            'lastname'  => 'required|string|max:200',
            'cpf'       => 'nullable|string|max:45',
            'cnh'       => 'nullable|string|max:45',
            'idstate'   => 'required|integer|exists:tb_Estado,idEstado',
            'idcity'    => 'required|integer|exists:tb_Cidade,idCidade',
            'address'   => 'nullable|string|max:300',
            'number'    => 'nullable|string|max:45',
            'district'  => 'nullable|string|max:45',
            'complement'=> 'nullable|string|max:45',
            'cep'       => 'nullable|string|max:45',
            'contacts'  => 'nullable|array',
        ]);

        $updated = $this->service->update($id, $request->all());

        if (!$updated) {
            return redirect()
                ->route('motorist.index')
                ->with('error', 'Motorista não encontrado.');
        }

        return redirect()
            ->route('motorist.index')
            ->with('success', 'Motorista atualizado com sucesso.');
    }

    public function destroy($id)
    {
        $this->service->destroy($id);

        return redirect()
            ->route('motorist.index')
            ->with('success', 'Motorista desativado com sucesso.');
    }

    public function restore($id)
    {
        $this->service->restore($id);

        return redirect()
            ->route('motorist.index')
            ->with('success', 'Motorista restaurado com sucesso.');
    }

    public function citiesByState($idState)
    {
        return response()->json(
            $this->service->getCitiesByState((int) $idState)
        );
    }
}