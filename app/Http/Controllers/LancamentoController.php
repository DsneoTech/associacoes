<?php

namespace App\Http\Controllers;

use App\Services\LancamentoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

class LancamentoController extends Controller
{
    public function __construct(
        private LancamentoService $service
    ) {
    }

    public function index(Request $request)
    {
        $filters = [
            'search' => $request->get('search'),
        ];

        $entries = $this->service->paginate($filters, 15);
        $entryTypes = $this->service->getEntryTypes();

        if ($request->ajax()) {
            return view(
                'entry.partials.table',
                compact('entries', 'filters', 'entryTypes')
            );
        }

        return view(
            'entry.list',
            compact('entries', 'filters', 'entryTypes')
        );
    }

    public function create(Request $request)
    {
        return view('entry.create', [
            'entryTypes' => $this->service->getEntryTypes(),
            'rubrics' => $this->service->getRubrics(),
            'movements' => $this->service->getMovements(),
            'oldItems' => $this->service->hydrateOldItems(
                (array) $request->old('items', [])
            ),
        ]);
    }

    public function store(Request $request)
    {
        /* No cadastro nenhum item é existente/quitado no banco */
        $request->merge([
            'items' => collect((array) $request->input('items', []))
                ->map(fn ($item) => array_merge(
                    array_diff_key((array) $item, ['id' => true]),
                    ['locked' => 0]
                ))
                ->all(),
        ]);

        $validated = $request->validate(
            $this->rules(),
            $this->messages()
        );

        $entry = $this->service->create($validated);

        $redirect = Route::has('entry.show')
            ? redirect()->route('entry.show', $entry->idLancamentos)
            : redirect()->route('entry.index');

        return $redirect->with(
            'success',
            'Lançamento inserido com sucesso.'
        );
    }

    public function show($id)
    {
        $entry = $this->service->find((int) $id);

        if (!$entry) {
            return redirect()
                ->route('entry.index')
                ->with('error', 'Lançamento não encontrado.');
        }

        $entryTypes = $this->service->getEntryTypes();

        return view(
            'entry.show',
            compact('entry', 'entryTypes')
        );
    }

    public function edit(Request $request, $id)
    {
        $entry = $this->service->find((int) $id);

        if (!$entry) {
            return redirect()
                ->route('entry.index')
                ->with('error', 'Lançamento não encontrado.');
        }

        $initialItems = $request->old('items') !== null
            ? $this->service->hydrateOldItems(
                (array) $request->old('items', []),
                (int) $id
            )
            : $this->service->editItems($entry);

        return view('entry.edit', [
            'entry' => $entry,
            'entryTypes' => $this->service->getEntryTypes(),
            'rubrics' => $this->service->getRubrics(),
            'movements' => $this->service->getMovements(),
            'initialItems' => $initialItems,
        ]);
    }

    public function update(Request $request, $id)
    {
        if (!$this->service->find((int) $id)) {
            return redirect()
                ->route('entry.index')
                ->with('error', 'Lançamento não encontrado.');
        }

        /*
         * Itens já quitados não são editáveis: quem decide é o banco,
         * e eles ficam fora da validação dos campos.
         */
        $paidIds = $this->service->paidItemIds((int) $id);

        $items = collect((array) $request->input('items', []))
            ->map(function ($item) use ($paidIds) {
                $item = (array) $item;
                $item['locked'] = in_array((int) ($item['id'] ?? 0), $paidIds, true) ? 1 : 0;

                return $item;
            })
            ->all();

        $request->merge(['items' => $items]);

        $validated = $request->validate(
            $this->rules(),
            $this->messages()
        );

        $this->service->update((int) $id, $validated);

        return redirect()
            ->route('entry.show', $id)
            ->with('success', 'Lançamento salvo com sucesso.');
    }

    public function subRubrics($idRubric)
    {
        return response()->json(
            $this->service->getSubRubrics((int) $idRubric)
        );
    }

    private function rules(): array
    {
        return [
            'typerelease' => [
                'required',
                'integer',
                'in:' . implode(',', array_keys($this->service->getEntryTypes())),
            ],
            'generaldescription' => [
                'required',
                'string',
                'max:1000',
            ],
            'items' => [
                'required',
                'array',
                'min:1',
            ],
            'items.*.id' => [
                'nullable',
                'integer',
            ],
            'items.*.locked' => [
                'nullable',
                'in:0,1',
            ],
            'items.*.idsubrubric' => [
                'exclude_if:items.*.locked,1',
                'required',
                'integer',
                'exists:tb_SubRubrica,idSubRubrica',
            ],
            'items.*.idmovement' => [
                'exclude_if:items.*.locked,1',
                'required',
                'integer',
                'exists:tb_Movimento,idMovimento',
            ],
            'items.*.duedate' => [
                'exclude_if:items.*.locked,1',
                'required',
                'date_format:d/m/Y',
            ],
            'items.*.value' => [
                'exclude_if:items.*.locked,1',
                'required',
                'numeric',
                'min:0',
                'max:999999999',
            ],
            'items.*.obs' => [
                'exclude_if:items.*.locked,1',
                'nullable',
                'string',
                'max:1000',
            ],
            'items.*.paydate' => [
                'exclude_if:items.*.locked,1',
                'nullable',
                'date_format:d/m/Y',
            ],
            'items.*.mulct' => [
                'exclude_if:items.*.locked,1',
                'nullable',
                'numeric',
                'min:0',
            ],
            'items.*.discount' => [
                'exclude_if:items.*.locked,1',
                'nullable',
                'numeric',
                'min:0',
            ],
        ];
    }

    private function messages(): array
    {
        return [
            'typerelease.required' => 'Selecione o tipo de lançamento.',
            'typerelease.in' => 'Tipo de lançamento inválido.',
            'generaldescription.required' => 'Informe a descrição.',
            'items.required' => 'É necessário ao menos um item para salvar o lançamento.',
            'items.min' => 'É necessário ao menos um item para salvar o lançamento.',
            'items.*.idsubrubric.required' => 'Selecione a sub rubrica de todos os itens.',
            'items.*.idsubrubric.exists' => 'Sub rubrica não encontrada em um dos itens.',
            'items.*.idmovement.required' => 'Selecione a movimentação de todos os itens.',
            'items.*.idmovement.exists' => 'Movimentação não encontrada em um dos itens.',
            'items.*.duedate.required' => 'Informe a data de vencimento de todos os itens.',
            'items.*.duedate.date_format' => 'Data de vencimento inválida em um dos itens.',
            'items.*.value.required' => 'Informe o valor de todos os itens.',
            'items.*.value.numeric' => 'Valor inválido em um dos itens.',
            'items.*.value.min' => 'O valor dos itens não pode ser negativo.',
            'items.*.paydate.date_format' => 'Data de pagamento inválida em um dos itens.',
            'items.*.mulct.numeric' => 'Multa inválida em um dos itens.',
            'items.*.discount.numeric' => 'Desconto inválido em um dos itens.',
        ];
    }

    public function destroy($id)
    {
        if (!$this->service->destroy((int) $id)) {
            return redirect()
                ->route('entry.index')
                ->with('error', 'Lançamento não encontrado.');
        }

        return redirect()
            ->route('entry.index')
            ->with('success', 'Lançamento desativado com sucesso.')
            ->with('undo', (int) $id);
    }

    public function restore($id)
    {
        if (!$this->service->restore((int) $id)) {
            return redirect()
                ->route('entry.index')
                ->with('error', 'Lançamento não encontrado.');
        }

        return redirect()
            ->route('entry.index')
            ->with('success', 'Ação desfeita.');
    }
}
