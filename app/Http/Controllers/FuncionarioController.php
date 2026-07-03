<?php

namespace App\Http\Controllers;

use App\Services\FuncionarioService;
use Illuminate\Http\Request;

class FuncionarioController extends Controller
{
    private FuncionarioService $service;

    public function __construct(FuncionarioService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $filters = [
            'search' => $request->get('search'),
        ];

        $employees = $this->service->paginate($filters, 10);

        if ($request->ajax()) {
            return view('employee.partials.table', compact('employees', 'filters'));
        }

        return view('employee.list', compact('employees', 'filters'));
    }

    public function create()
    {
        $profiles = $this->service->getProfiles();
        $states = $this->service->getStates();

        return view('employee.create', compact('profiles', 'states'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'firstname'  => 'required|string|max:100',
            'lastname'   => 'required|string|max:200',
            'cpf'        => 'required|string|max:45',
            'rg'         => 'nullable|string|max:45',
            'email'      => 'required|email|max:300|unique:tb_Usuario,Email',
            'permission' => 'required|integer|exists:tb_TipoPermissao,idTipoPermissao',
            'state'      => 'required|integer|exists:tb_Estado,idEstado',
            'city'       => 'required|integer|exists:tb_Cidade,idCidade',
            'address'    => 'nullable|string|max:300',
            'district'   => 'nullable|string|max:45',
            'number'     => 'nullable|string|max:45',
            'complement' => 'nullable|string|max:45',
            'contacts'   => 'nullable|array',
        ]);

        $this->service->create($request->all());

        return redirect()
            ->route('employee.index')
            ->with('success', 'Funcionário cadastrado com sucesso.');
    }

    public function show($id)
    {
        $employee = $this->service->find($id);

        if (!$employee) {
            return redirect()
                ->route('employee.index')
                ->with('error', 'Funcionário não encontrado.');
        }

        return view('employee.show', compact('employee'));
    }

    public function edit($id)
    {
        $employee = $this->service->find($id);

        if (!$employee) {
            return redirect()
                ->route('employee.index')
                ->with('error', 'Funcionário não encontrado.');
        }

        $profiles = $this->service->getProfiles();
        $states = $this->service->getStates();
        $cities = $this->service->getCitiesByState((int) $employee->state);

        return view('employee.edit', compact('employee', 'profiles', 'states', 'cities'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'firstname'  => 'required|string|max:100',
            'lastname'   => 'required|string|max:200',
            'cpf'        => 'required|string|max:45',
            'rg'         => 'nullable|string|max:45',
            'email'      => 'required|email|max:300|unique:tb_Usuario,Email,' . $id . ',idPessoa',
            'permission' => 'required|integer|exists:tb_TipoPermissao,idTipoPermissao',
            'state'      => 'required|integer|exists:tb_Estado,idEstado',
            'city'       => 'required|integer|exists:tb_Cidade,idCidade',
            'address'    => 'nullable|string|max:300',
            'district'   => 'nullable|string|max:45',
            'number'     => 'nullable|string|max:45',
            'complement' => 'nullable|string|max:45',
            'contacts'   => 'nullable|array',
        ]);

        $updated = $this->service->update($id, $request->all());

        if (!$updated) {
            return redirect()
                ->route('employee.index')
                ->with('error', 'Funcionário não encontrado.');
        }

        return redirect()
            ->route('employee.index')
            ->with('success', 'Funcionário atualizado com sucesso.');
    }

    public function destroy($id)
    {
        $this->service->destroy($id);

        return redirect()
            ->route('employee.index')
            ->with('success', 'Funcionário desativado com sucesso.');
    }

    public function restore($id)
    {
        $this->service->restore($id);

        return redirect()
            ->route('employee.index')
            ->with('success', 'Funcionário restaurado com sucesso.');
    }

    public function resetPassword($id)
    {
        $this->service->resetPassword($id);

        return redirect()
            ->route('employee.index')
            ->with('success', 'Senha resetada com sucesso. Nova senha: 123456');
    }

    public function citiesByState($idState)
    {
        return response()->json(
            $this->service->getCitiesByState((int) $idState)
        );
    }
}