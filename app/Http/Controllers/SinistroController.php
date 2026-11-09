<?php

namespace App\Http\Controllers;

use App\Services\SinistroService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

class SinistroController extends Controller
{
    public function __construct(
        private SinistroService $service
    ) {
    }

    public function index(Request $request)
    {
        $filters = [
            'search' => $request->get('search'),
        ];

        $sinisters = $this->service->paginate(
            $filters,
            15
        );

        if ($request->ajax()) {
            return view(
                'sinister.partials.table',
                compact('sinisters', 'filters')
            );
        }

        return view(
            'sinister.list',
            compact('sinisters', 'filters')
        );
    }

    public function create()
    {
        $sinisterTypes = $this->service->getSinisterTypes();

        return view(
            'sinister.create',
            compact('sinisterTypes')
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'datesinister' => [
                'required',
                'date_format:d/m/Y',
            ],
            'idperson' => [
                'required',
                'integer',
                'exists:tb_Pessoa,idPessoa',
            ],
            'boards' => [
                'required',
                'array',
                'min:1',
            ],
            'boards.*.idvehicle' => [
                'required',
                'integer',
                'distinct',
                'exists:tb_Veiculo,idVeiculo',
            ],
            'boards.*.sinistertype' => [
                'required',
                'integer',
                'in:' . implode(',', array_keys(
                    $this->service->getSinisterTypes()
                )),
            ],
        ], [
            'datesinister.required' =>
                'Informe a data do sinistro.',

            'datesinister.date_format' =>
                'Data do sinistro inválida. Use dd/mm/aaaa.',

            'idperson.required' =>
                'Selecione o associado.',

            'idperson.exists' =>
                'O associado selecionado não foi encontrado.',

            'boards.required' =>
                'Para criar o sinistro deve-se ter pelo menos um veículo.',

            'boards.min' =>
                'Para criar o sinistro deve-se ter pelo menos um veículo.',

            'boards.*.idvehicle.distinct' =>
                'Há veículos repetidos na lista.',

            'boards.*.idvehicle.exists' =>
                'Um dos veículos da lista não foi encontrado.',

            'boards.*.sinistertype.required' =>
                'Selecione o tipo de sinistro de todos os veículos.',

            'boards.*.sinistertype.in' =>
                'Tipo de sinistro inválido.',
        ]);

        $sinister = $this->service->create($validated);

        $redirect = Route::has('sinister.show')
            ? redirect()->route('sinister.show', $sinister->idSinistro)
            : redirect()->route('sinister.index');

        return $redirect->with(
            'success',
            'Sinistro cadastrado com sucesso.'
        );
    }

    public function searchAssociates(Request $request)
    {
        $validated = $request->validate([
            'search' => [
                'required',
                'string',
                'min:2',
                'max:100',
            ],
        ]);

        return response()->json(
            $this->service->searchAssociates(
                $validated['search']
            )
        );
    }

    public function vehicleByBoard(Request $request)
    {
        $validated = $request->validate([
            'board' => [
                'required',
                'string',
                'max:20',
            ],
        ]);

        $vehicle = $this->service->findVehicleByBoard(
            $validated['board']
        );

        if (!$vehicle) {
            return response()->json([
                'message' => 'Veículo não encontrado.',
            ], 404);
        }

        return response()->json($vehicle);
    }

    public function associateVehicles(
        Request $request,
        $idPerson
    ) {
        return response()->json(
            $this->service->getAssociateVehicles(
                (int) $idPerson,
                $request->get('date')
            )
        );
    }

    public function show($id)
    {
        $sinister = $this->service->find((int) $id);

        if (!$sinister) {
            return redirect()
                ->route('sinister.index')
                ->with('error', 'Sinistro não encontrado.');
        }

        $sinisterTypes = $this->service->getSinisterTypes();
        $progressTypes = $this->service->getProgressTypes();

        return view(
            'sinister.show',
            compact(
                'sinister',
                'sinisterTypes',
                'progressTypes'
            )
        );
    }

    public function edit($id)
    {
        $error = $this->service->editBlockReason((int) $id);

        if ($error) {
            return $this->editBlockedRedirect((int) $id, $error);
        }

        $sinister = $this->service->find((int) $id);
        $sinisterTypes = $this->service->getSinisterTypes();

        return view(
            'sinister.edit',
            compact('sinister', 'sinisterTypes')
        );
    }

    public function update(
        Request $request,
        $id
    ) {
        $validated = $request->validate([
            'datesinister' => [
                'required',
                'date_format:d/m/Y',
            ],
        ], [
            'datesinister.required' =>
                'Informe a data do sinistro.',

            'datesinister.date_format' =>
                'Data do sinistro inválida. Use dd/mm/aaaa.',
        ]);

        $error = $this->service->update(
            (int) $id,
            $validated
        );

        if ($error) {
            return $this->editBlockedRedirect((int) $id, $error);
        }

        return redirect()
            ->route('sinister.show', $id)
            ->with('success', 'Sinistro salvo com sucesso.');
    }

    private function editBlockedRedirect(int $id, string $error)
    {
        $route = $error === 'Sinistro não encontrado.'
            ? redirect()->route('sinister.index')
            : redirect()->route('sinister.show', $id);

        return $route->with('error', $error);
    }

    public function storeProgress(
        Request $request,
        $id
    ) {
        $validated = $request->validate([
            'typeprogress' => [
                'required',
                'integer',
                'in:2,3',
            ],
            'title' => [
                'required_if:typeprogress,2',
                'nullable',
                'string',
                'max:100',
            ],
            'description' => [
                'required_if:typeprogress,2',
                'nullable',
                'string',
            ],
            'files' => [
                'nullable',
                'array',
            ],
            'files.*' => [
                'file',
                'max:10240',
                'mimes:jpg,jpeg,png,pdf,doc,docx,xls,xlsx',
            ],
        ], [
            'typeprogress.required' =>
                'Selecione o tipo de andamento.',

            'typeprogress.in' =>
                'Tipo de andamento inválido.',

            'title.required_if' =>
                'Informe o título do andamento.',

            'title.max' =>
                'O título deve ter no máximo 100 caracteres.',

            'description.required_if' =>
                'Informe a descrição do andamento.',

            'files.*.max' =>
                'Cada arquivo deve possuir no máximo 10 MB.',

            'files.*.mimes' =>
                'Há um arquivo com formato não permitido.',

            'files.*.file' =>
                'Não foi possível enviar um dos arquivos.',
        ]);

        $error = $this->service->createProgress(
            (int) $id,
            $validated,
            $request->file('files', [])
        );

        if ($error) {
            return $this->progressRedirect((int) $id, $error)
                ->with('error', $error);
        }

        return redirect()
            ->route('sinister.show', $id)
            ->with(
                'success',
                (int) $validated['typeprogress'] === 3
                    ? 'Sinistro encerrado com sucesso.'
                    : 'Andamento cadastrado com sucesso.'
            );
    }

    public function destroyProgress(
        $id,
        $idProgress
    ) {
        $error = $this->service->destroyProgress(
            (int) $id,
            (int) $idProgress
        );

        if ($error) {
            return $this->progressRedirect((int) $id, $error)
                ->with('error', $error);
        }

        return redirect()
            ->route('sinister.show', $id)
            ->with('success', 'Andamento desativado com sucesso.')
            ->with('undoprogress', (int) $idProgress);
    }

    public function restoreProgress(
        $id,
        $idProgress
    ) {
        $error = $this->service->restoreProgress(
            (int) $id,
            (int) $idProgress
        );

        if ($error) {
            return $this->progressRedirect((int) $id, $error)
                ->with('error', $error);
        }

        return redirect()
            ->route('sinister.show', $id)
            ->with('success', 'Ação desfeita.');
    }

    private function progressRedirect(int $id, string $error)
    {
        return $error === 'Sinistro não encontrado.'
            ? redirect()->route('sinister.index')
            : redirect()->route('sinister.show', $id);
    }

    public function destroy($id)
    {
        $error = $this->service->destroy((int) $id);

        if ($error) {
            return redirect()
                ->route('sinister.index')
                ->with('error', $error);
        }

        return redirect()
            ->route('sinister.index')
            ->with('success', 'Sinistro desativado com sucesso.')
            ->with('undo', (int) $id);
    }

    public function restore($id)
    {
        $restored = $this->service->restore((int) $id);

        if (!$restored) {
            return redirect()
                ->route('sinister.index')
                ->with('error', 'Sinistro não encontrado.');
        }

        return redirect()
            ->route('sinister.index')
            ->with('success', 'Ação desfeita.');
    }
}
