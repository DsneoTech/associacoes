<?php

namespace App\Http\Controllers;

use App\Services\VeiculoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\PessoaService;
use App\Services\TipoVeiculoService;
use App\Services\ModeloService;
use App\Models\Cidade;
use App\Models\Estado;

class VeiculoController extends Controller
{
    public function __construct(
        private VeiculoService $service,
        private PessoaService $pessoaService,
        private TipoVeiculoService $tipoVeiculoService,
        private ModeloService $modeloService,
    ) {
    }

    public function index(
        Request $request
    ) {
        $filters = [
            'search' =>
                $request->get('search'),
        ];

        $vehicles = $this->service->paginate(
            $filters,
            10
        );

        if ($request->ajax()) {
            return view(
                'vehicle.partials.table',
                compact(
                    'vehicles',
                    'filters'
                )
            );
        }

        return view(
            'vehicle.list',
            compact(
                'vehicles',
                'filters'
            )
        );
    }

    public function disabled(
        Request $request
    ) {
        $filters = [
            'search' =>
                $request->get('search'),
        ];

        $vehicles =
            $this->service
                ->paginateDisabled(
                    $filters,
                    10
                );

        if ($request->ajax()) {
            return view(
                'vehicle.partials.disabled-table',
                compact(
                    'vehicles',
                    'filters'
                )
            );
        }

        return view(
            'vehicle.disabled',
            compact(
                'vehicles',
                'filters'
            )
        );
    }

    // public function create()
    // {
    //     return view(
    //         'vehicle.create'
    //     );
    // }

    public function create()
    {
        return view(
            'vehicle.create',
            $this->getFormData()
        );
    }

    public function store(
        Request $request
    ) {
        $validated =
            $this->validateVehicle(
                $request
            );

        $vehicle =
            $this->service->create(
                $validated
            );

        return redirect()
            ->route(
                'vehicle.show',
                $vehicle->idVeiculo
            )
            ->with(
                'success',
                'Veículo cadastrado com sucesso.'
            );
    }

    public function show(
        int $id
    ) {
        $vehicle =
            $this->service->find(
                $id
            );

        if (!$vehicle) {
            return redirect()
                ->route(
                    'vehicle.index'
                )
                ->with(
                    'error',
                    'Veículo não encontrado.'
                );
        }

        return view(
            'vehicle.show',
            compact('vehicle')
        );
    }

    public function edit(int $id)
    {
        $vehicle =
            $this->service->find($id);

        if (!$vehicle) {
            return redirect()
                ->route('vehicle.index')
                ->with(
                    'error',
                    'Veículo não encontrado.'
                );
        }

        if ((int) $vehicle->status !== 1) {
            return $this->disabledVehicleRedirect($id);
        }

        $data =
            $this->getFormData($id);

        $data['vehicle'] =
            $vehicle;

        return view(
            'vehicle.edit',
            $data
        );
    }

    public function update(
        Request $request,
        int $id
    ) {
        $vehicle =
            $this->service->find($id);

        if ($vehicle && (int) $vehicle->status !== 1) {
            return $this->disabledVehicleRedirect($id);
        }

        $validated =
            $this->validateVehicle(
                $request
            );

        $updated =
            $this->service->update(
                $id,
                $validated
            );

        if (!$updated) {
            return redirect()
                ->route(
                    'vehicle.index'
                )
                ->with(
                    'error',
                    'Veículo não encontrado.'
                );
        }

        return redirect()
            ->route(
                'vehicle.show',
                $id
            )
            ->with(
                'success',
                'Veículo atualizado com sucesso.'
            );
    }

    public function destroy(
        Request $request,
        int $id
    ) {
        $validated =
            $request->validate([
                'description' =>
                    'required|string|max:200',
            ]);

        $user = Auth::user();

        $requestedBy =
            $user?->pessoa?->Nome
            ?? $user?->Email
            ?? 'Sistema';

        $deleted =
            $this->service->destroy(
                $id,
                $validated['description'],
                $requestedBy
            );

        if (!$deleted) {
            return redirect()
                ->route(
                    'vehicle.index'
                )
                ->with(
                    'error',
                    'Veículo não encontrado.'
                );
        }

        return redirect()
            ->route(
                'vehicle.index'
            )
            ->with(
                'success',
                'Veículo desativado com sucesso.'
            );
    }

    public function restore(
        int $id
    ) {
        $restored =
            $this->service->restore(
                $id
            );

        if (!$restored) {
            return redirect()
                ->route(
                    'vehicle.disabled'
                )
                ->with(
                    'error',
                    'Veículo não encontrado.'
                );
        }

        return redirect()
            ->route(
                'vehicle.disabled'
            )
            ->with(
                'success',
                'Veículo ativado com sucesso.'
            );
    }

    public function disableReason(
        int $id
    ) {
        $reason =
            $this->service
                ->getDisableReason(
                    $id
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

    public function motoristContacts(
        int $idPerson
    ) {
        $contacts =
            $this->service
                ->getMotoristContacts(
                    $idPerson
                );

        if ($contacts === null) {
            return response()->json([
                'message' =>
                    'Motorista não encontrado.',
            ], 404);
        }

        return response()->json([
            'contacts' => $contacts,
        ]);
    }

    public function updateFipe(
        int $id
    ) {
        $this->service->updateFipe(
            $id
        );

        return redirect()
            ->route(
                'vehicle.show',
                $id
            )
            ->with(
                'success',
                'FIPE atualizada com sucesso.'
            );
    }

    /**
     * Tela "Atualizar FIPE" (sistema antigo: /atualizar-fipe).
     */
    public function fipe()
    {
        return view(
            'vehicle.fipe',
            $this->service->fipeUpdateSummary()
        );
    }

    /**
     * Processa um lote da atualização FIPE (chamado pela tela
     * em sequência até não restar veículos pendentes).
     */
    public function updateFipeBatch(
        Request $request
    ) {
        $validated = $request->validate([
            'skip' => 'nullable|array',
            'skip.*' => 'integer',
        ]);

        // Cada consulta à API pode demorar; evita estourar o tempo do PHP
        set_time_limit(300);

        return response()->json(
            $this->service->processFipeBatch(
                5,
                $validated['skip'] ?? []
            )
        );
    }

    public function updateAllFipe()
    {
        $result =
            $this->service
                ->dispatchDailyFipeUpdate();

        return redirect()
            ->route(
                'vehicle.index'
            )
            ->with(
                'success',
                $result['total']
                . ' veículos foram enviados para atualização da FIPE.'
            );
    }

    /**
     * Veículo desativado não pode ser editado: salvar o
     * reativaria sem passar pela reativação.
     */
    private function disabledVehicleRedirect(
        int $id
    ) {
        return redirect()
            ->route(
                'vehicle.show',
                $id
            )
            ->with(
                'error',
                'Veículo desativado não pode ser editado. Reative-o primeiro.'
            );
    }

    private function validateVehicle(
        Request $request
    ): array {
        return $request->validate([
            'idperson' =>
                'required|integer|exists:tb_Pessoa,idPessoa',

            'idtypevehicle' =>
                'required|integer|exists:tb_TipoVeiculo,idTipoVeiculo',

            'idmodelvehicle' =>
                'required|integer|exists:tb_ModeloVeiculo,idModeloVeiculo',

            'fuel' =>
                'required|integer',

            'board' =>
                'nullable|string|max:45',

            'categoryboard' =>
                'nullable|string|max:45',

            'namedut' =>
                'nullable|string|max:300',

            'numberdut' =>
                'nullable|string|max:45',

            'cpfcnpjdut' =>
                'nullable|string|max:45',

            'frame' =>
                'nullable|string|max:50',

            'renavan' =>
                'nullable|string|max:45',

            'color' =>
                'nullable|string|max:45',

            'qtydoors' =>
                'nullable|integer',

            'capacity' =>
                'nullable|string|max:45',

            'idcity' =>
                'required|integer|exists:tb_Cidade,idCidade',

            'numbermotor' =>
                'nullable|string|max:45',

            'brandbody' =>
                'nullable|string|max:45',

            'typebody' =>
                'nullable|integer',

            'bodymaterial' =>
                'nullable|integer',

            'numberbody' =>
                'nullable|string|max:45',

            'numberexchange' =>
                'nullable|string|max:45',

            'typeexchange' =>
                'nullable|integer',

            'injectionpump' =>
                'nullable|string|max:45',

            'cylinders' =>
                'nullable|integer',

            'transformedvehicle' =>
                'nullable|boolean',

            'qtygear' =>
                'nullable|integer',

            'obsvehicle' =>
                'nullable|string',

            'documentnumber' =>
                'nullable|string|max:45',

            // Sistema antigo: mensalidade sempre obrigatória
            'monthlypayment' =>
                'required|numeric|min:0',

            // Sistema antigo: valor obrigatório para "Sem Motor"
            'value' =>
                'nullable|required_if:fuel,6|numeric|min:0',

            // Sistema antigo: usado apenas na aproctec
            'admintax' =>
                'nullable|numeric|min:0',

            'manufactureyear' =>
                'nullable|string|max:45',

            'modelyear' =>
                'nullable|string|max:45',

            'adhesivenumber' =>
                'nullable|integer',

            'cover' =>
                'nullable|boolean',

            'tracking' =>
                'nullable|boolean',

            'admintax' =>
                'nullable|numeric|min:0',

            'differentialnumber' =>
                'nullable|string|max:45',

            'vehiclewithblocker' =>
                'nullable|boolean',

            'markedcabin' =>
                'nullable|boolean',

            'annex' =>
                'nullable|array',

            'annex.*.idvehicle' =>
                'required|integer|exists:tb_Veiculo,idVeiculo',

            'fipemanual' =>
                'nullable|boolean',

            'fipe' =>
                'nullable|array',

            'fipe.fipe_codigo' =>
                'nullable|string|max:45',

            'fipe.ano_modelo' =>
                'nullable|string|max:45',

            'fipe.year_model' =>
                'nullable|string|max:45',

            'fipe.yearModel' =>
                'nullable|string|max:45',

            'fipe.additional' =>
                'nullable|numeric|min:0',

            'fipe.quota' =>
                'nullable|integer|min:0',

            'fipe.name' =>
                'nullable|string|max:50',

            'fipe.marca' =>
                'nullable|string|max:45',

            'fipe.referencia' =>
                'nullable|string|max:45',

            'fipe.preco' =>
                'nullable',

            'fipe.preco_noventa' =>
                'nullable',

            'result' =>
                'nullable|array',

            'result.fipe_codigo' =>
                'nullable|string|max:45',

            'result.marca' =>
                'nullable|string|max:45',

            'result.name' =>
                'nullable|string|max:50',

            'result.preco' =>
                'nullable|numeric|min:0',

            'result.preco_noventa' =>
                'nullable|numeric|min:0',

            'result.additional' =>
                'nullable|numeric|min:0',

            'result.quota' =>
                'nullable|integer|min:0',

            'result.referencia' =>
                'nullable|string|max:45',

            'result.ano_modelo' =>
                'nullable|string|max:45',
        ], [
            'value.required_if' =>
                'O valor é obrigatório para veículos sem motor.',

            'monthlypayment.required' =>
                'Informe a mensalidade.',
        ]);
    }

    private function getFormData(
        ?int $idVehicle = null
    ): array {

        $associates =
            $this->pessoaService
                ->getActiveForSelect();

        $vehicleTypes =
            $this->tipoVeiculoService
                ->getActiveForSelect();

        $models =
            $this->modeloService
                ->getActiveForSelect();

        $brands =
            $models
                ->pluck('marca')
                ->filter()
                ->unique('idMarcaVeiculo')
                ->sortBy('Descricao')
                ->values();

        $states =
            Estado::query()
                ->orderBy('nome')
                ->get();

        $cities =
            Cidade::with('state')
                ->orderBy('nome')
                ->get();

        $availableAnnexVehicles =
            $this->service
                ->getAvailableLinkedVehicles(
                    $idVehicle
                );

        return compact(
            'associates',
            'vehicleTypes',
            'brands',
            'models',
            'states',
            'cities',
            'availableAnnexVehicles'
        );
    }

    public function calculateFipe(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string',
            'year' => 'required|string',
            'idtypevehicle' => 'required|integer',
            'additional' => 'nullable|numeric|min:0',
        ]);

        try {

            $result = $this->service->calculateFipe(
                $validated['code'],
                $validated['year'],
                (int) $validated['idtypevehicle'],
                (float) ($validated['additional'] ?? 0)
            );

            return response()->json($result);

        } catch (\Throwable $e) {

            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function fipeYears(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string',
            'idtypevehicle' => 'required|integer',
        ]);

        return response()->json(
            $this->service->getFipeYears(
                $validated['code'],
                (int) $validated['idtypevehicle']
            )
        );
    }

}