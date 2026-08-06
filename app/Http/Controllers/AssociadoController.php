<?php

namespace App\Http\Controllers;

use App\Services\AssociadoService;
use Illuminate\Http\Request;

class AssociadoController extends Controller
{
    public function __construct(
        private AssociadoService $service
    ) {
    }

    /**
     * Lista associados ativos.
     */
    public function index(Request $request)
    {
        $filters = [
            'search' => $request->get('search'),
        ];

        $associates = $this->service->paginate(
            $filters,
            10
        );

        if ($request->ajax()) {
            return view(
                'associate.partials.table',
                compact('associates', 'filters')
            );
        }

        return view(
            'associate.list',
            compact('associates', 'filters')
        );
    }

    /**
     * Lista associados desativados.
     */
    public function disabled(Request $request)
    {
        $filters = [
            'search' => $request->get('search'),
        ];

        $associates = $this->service->paginateDisabled(
            $filters,
            10
        );

        if ($request->ajax()) {
            return view(
                'associate.partials.disabled-table',
                compact('associates', 'filters')
            );
        }

        return view(
            'associate.disabled',
            compact('associates', 'filters')
        );
    }

    /**
     * Formulário de cadastro.
     */
    public function create()
    {
        $states = $this->service->getStates();
        $availablePartners = $this->service->getAvailablePartners();

        return view(
            'associate.create',
            compact('states', 'availablePartners')
        );
    }

    /**
     * Salva o associado.
     */
    public function store(Request $request)
    {
        $validated = $this->validateAssociate($request);

        $this->service->create($validated);

        return redirect()
            ->route('associate.index')
            ->with(
                'success',
                'Associado cadastrado com sucesso.'
            );
    }

    /**
     * Visualiza o associado.
     */
    public function show($id)
    {
        $associate = $this->service->find((int) $id);

        if (!$associate) {
            return redirect()
                ->route('associate.index')
                ->with(
                    'error',
                    'Associado não encontrado.'
                );
        }

        return view(
            'associate.show',
            compact('associate')
        );
    }

    /**
     * Formulário de edição.
     */
    public function edit($id)
    {
        $associate = $this->service->find((int) $id);

        if (!$associate) {
            return redirect()
                ->route('associate.index')
                ->with('error', 'Associado não encontrado.');
        }

        $states = $this->service->getStates();

        $cities = $this->service->getCitiesByState(
            (int) $associate->state
        );

        $availablePartners = $this->service->getAvailablePartners();

        return view(
            'associate.edit',
            compact(
                'associate',
                'states',
                'cities',
                'availablePartners'
            )
        );
    }

    /**
     * Atualiza o associado.
     */
    public function update(Request $request, $id)
    {
        $validated = $this->validateAssociate($request);

        $associate = $this->service->find((int) $id);

        if (!$associate) {
            return redirect()
                ->route('associate.index')
                ->with('error', 'Associado não encontrado.');
        }

        // Mantém o tipo original e impede troca de PF para PJ ou PJ para PF
        $validated['person'] = (int) $associate->person;

        $updated = $this->service->update(
            (int) $id,
            $validated
        );

        if (!$updated) {
            return redirect()
                ->route('associate.index')
                ->with('error', 'Associado não encontrado.');
        }

        return redirect()
            ->route('associate.index')
            ->with('success', 'Associado atualizado com sucesso.');
    }

    /**
     * Desativa o associado e registra o motivo.
     */
    public function destroy(
        Request $request,
        $id
    ) {
        $validated = $request->validate([
            'description' => [
                'required',
                'string',
                'max:200',
            ],
            'type' => [
                'required',
                'integer',
                'in:3,4',
            ],
        ], [
            'description.required' =>
                'Informe o motivo da desativação.',

            'type.required' =>
                'Informe o tipo da desativação.',

            'type.in' =>
                'O tipo da desativação é inválido.',
        ]);

        $destroyed = $this->service->destroy(
            (int) $id,
            $validated['description'],
            (int) $validated['type']
        );

        if (!$destroyed) {
            return redirect()
                ->route('associate.index')
                ->with(
                    'error',
                    'Associado não encontrado.'
                );
        }

        return redirect()
            ->route('associate.index')
            ->with(
                'success',
                'Associado desativado com sucesso.'
            );
    }

    /**
     * Reativa o associado.
     */
    public function restore($id)
    {
        $restored = $this->service->restore(
            (int) $id
        );

        if (!$restored) {
            return redirect()
                ->route('associate.disabled')
                ->with(
                    'error',
                    'Associado não encontrado.'
                );
        }

        return redirect()
            ->route('associate.disabled')
            ->with(
                'success',
                'Associado reativado com sucesso.'
            );
    }

    /**
     * Retorna o motivo atual da desativação.
     */
    public function disableReason($id)
    {
        $reason = $this->service->getDisableReason(
            (int) $id
        );

        if (!$reason) {
            return response()->json([
                'message' =>
                    'Motivo de desativação não encontrado.',
            ], 404);
        }

        return response()->json([
            'id' => $reason->idMotivoExclusao,
            'description' => $reason->descricao,
            'date' => $reason->data,
        ]);
    }

    /**
     * Retorna cidades por estado.
     */
    public function citiesByState($idState)
    {
        return response()->json(
            $this->service->getCitiesByState(
                (int) $idState
            )
        );
    }

    /**
     * Validação comum de cadastro e edição.
     */
    private function validateAssociate(
        Request $request
    ): array {
        return $request->validate([
            'person' => [
                'required',
                'integer',
                'in:1,2',
            ],

            'firstname' => [
                'required',
                'string',
                'max:100',
            ],

            'email' => [
                'nullable',
                'email',
                'max:300',
            ],

            'state' => [
                'required',
                'integer',
                'exists:tb_Estado,idEstado',
            ],

            'city' => [
                'required',
                'integer',
                'exists:tb_Cidade,idCidade',
            ],

            'cep' => [
                'nullable',
                'string',
                'max:45',
            ],

            'address' => [
                'nullable',
                'string',
                'max:300',
            ],

            'district' => [
                'nullable',
                'string',
                'max:45',
            ],

            'number' => [
                'nullable',
                'string',
                'max:45',
            ],

            'complement' => [
                'nullable',
                'string',
                'max:45',
            ],

            'birthday' => [
                'nullable',
                'string',
            ],

            /*
             * Campos de pessoa física.
             */
            'lastname' => [
                'required_if:person,1',
                'nullable',
                'string',
                'max:200',
            ],

            'cpf' => [
                'required_if:person,1',
                'nullable',
                'string',
                'max:45',
            ],

            'rg' => [
                'nullable',
                'string',
                'max:45',
            ],

            'filiation' => [
                'nullable',
                'string',
                'max:255',
            ],

            'marital_status' => [
                'nullable',
                'string',
                'max:100',
            ],

            'citizenship' => [
                'nullable',
                'string',
                'max:100',
            ],

            /*
             * Campos de pessoa jurídica.
             */
            'rs' => [
                'required_if:person,2',
                'nullable',
                'string',
                'max:255',
            ],

            'cnpj' => [
                'required_if:person,2',
                'nullable',
                'string',
                'max:45',
            ],

            'ie' => [
                'nullable',
                'string',
                'max:45',
            ],

            /*
             * Contatos.
             */
            'contacts' => [
                'nullable',
                'array',
            ],

            'contacts.*.idcontact' => [
                'nullable',
                'integer',
            ],

            'contacts.*.typecontact' => [
                'required',
                'integer',
                'in:1,2',
            ],

            'contacts.*.name' => [
                'nullable',
                'string',
                'max:200',
            ],

            'contacts.*.office' => [
                'nullable',
                'string',
                'max:45',
            ],

            'contacts.*.typenum' => [
                'nullable',
                'string',
                'max:45',
            ],

            'contacts.*.number' => [
                'nullable',
                'string',
                'max:45',
            ],

            'contacts.*.obs' => [
                'nullable',
                'string',
            ],

            'contacts.*.email' => [
                'nullable',
                'email',
                'max:300',
            ],

            /*
             * Sócios da pessoa jurídica.
             */
            'partners' => [
                'required_if:person,2',
                'array',
                'min:1',
            ],

            'partners.*.idpartner' => [
                'nullable',
                'integer',
            ],

            'partners.*.idperson' => [
                'required_without:partners.*.idpartner',
                'nullable',
                'integer',
                'exists:tb_PessoaF,idPessoaF',
            ],
        ]);
    }
}