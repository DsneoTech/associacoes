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
        return response()->json(
            $this->service
                ->getDisableReason(
                    $id
                )
        );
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

            'monthlypayment' =>
                'nullable|numeric|min:0',

            'value' =>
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

            'result' =>
                'nullable|array',

            'fipe.ano_modelo' =>
                'nullable|string|max:45',

            'fipe.year_model' =>
                'nullable|string|max:45',

            'fipe.yearModel' =>
                'nullable|string|max:45',

            'fipe.additional' =>
                'nullable|numeric',

            'fipe.fipe_codigo' =>
                'nullable|string|max:45',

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

            'fipe.quota' =>
                'nullable|integer|min:0',

            'result.modelYear' =>
                'nullable',

            'result.yearId' =>
                'nullable|string|max:45',

            'result.codeFipe' =>
                'nullable|string|max:45',

            'result.model' =>
                'nullable|string|max:100',

            'result.brand' =>
                'nullable|string|max:100',

            'result.referenceMonth' =>
                'nullable|string|max:100',

            'result.price' =>
                'nullable',

            'result.quota' =>
                'nullable|integer|min:0',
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
}