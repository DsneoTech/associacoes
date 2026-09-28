<?php

namespace App\Services;

use App\Jobs\AtualizarFipeVeiculoJob;
use App\Models\Veiculo;
use App\Repositories\VeiculoRepository;
use App\Services\Fipe\FipeProviderInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class VeiculoService
{
    private const STATUS_ACTIVE = 1;
    private const STATUS_INACTIVE = 0;

    private const PERMISSION_ASSOCIATE = 2;

    private const FUEL_WITHOUT_FIPE = 6;

    public function __construct(
        private VeiculoRepository $repository,
        private EventoService $eventoService,
        private FipeProviderInterface $fipeProvider
    ) {
    }

   public function paginate(
        array $filters = [],
        int $perPage = 15
    ) {
        $vehicles = $this->repository->paginate(
            $filters,
            self::STATUS_ACTIVE,
            $perPage
        );

        $vehicles->getCollection()->transform(
            function ($vehicle) {
                $vehicle->annex =
                    $this->repository->getLinkedVehicles(
                        $vehicle->idvehicle
                    );

                return $vehicle;
            }
        );

        return $vehicles;
    }

    public function paginateDisabled(
        array $filters = [],
        int $perPage = 15
    ) {
        return $this->repository->paginate(
            $filters,
            self::STATUS_INACTIVE,
            $perPage
        );
    }

    public function find(
        int $idVehicle
    ) {
        $vehicle = $this->repository->find(
            $idVehicle
        );

        if (!$vehicle) {
            return null;
        }

        $vehicle->setAttribute(
            'fipe',
            $this->repository->findFipe(
                $idVehicle
            )
        );

        $vehicle->setAttribute(
            'annex',
            $this->repository->getLinkedVehicles(
                $idVehicle
            )
        );

        $vehicle->setAttribute(
            'parents',
            $this->repository->getParentVehicles(
                $idVehicle
            )
        );

        return $vehicle;
    }

    public function create(
        array $data
    ): Veiculo {
        $this->validateUniqueFields(
            $data
        );

        $fipeResult = $this->prepareFipeData(
            $data
        );

        return DB::transaction(function () use (
            $data,
            $fipeResult
        ) {
            $vehicle = $this->repository->create(
                $this->vehicleData(
                    $data,
                    $fipeResult['quota'],
                    true
                )
            );

            $this->repository->updateOwnerPermission(
                (int) $data['idperson'],
                self::PERMISSION_ASSOCIATE
            );

            if ($fipeResult['fipe']) {
                $this->repository->saveFipe(
                    $vehicle->idVeiculo,
                    $fipeResult['fipe']
                );
            }

            $this->validateLinkedVehicles(
                $vehicle->idVeiculo,
                $data['annex'] ?? []
            );

            $this->repository->syncLinkedVehicles(
                $vehicle->idVeiculo,
                $data['annex'] ?? []
            );

            return $vehicle;
        });
    }

    public function update(
        int $idVehicle,
        array $data
    ): bool {
        $vehicle = $this->repository->find(
            $idVehicle
        );

        if (!$vehicle) {
            return false;
        }

        $this->validateUniqueFields(
            $data,
            $idVehicle
        );

        $this->validateLinkedVehicles(
            $idVehicle,
            $data['annex'] ?? []
        );

        $fipeResult = $this->prepareFipeData(
            $data
        );

        return DB::transaction(function () use (
            $idVehicle,
            $data,
            $fipeResult
        ) {
            $updated = $this->repository->update(
                $idVehicle,
                $this->vehicleData(
                    $data,
                    $fipeResult['quota'],
                    false
                )
            );

            if (
                (int) ($data['fuel'] ?? 0)
                === self::FUEL_WITHOUT_FIPE
            ) {
                $this->repository->deleteFipe(
                    $idVehicle
                );
            } elseif ($fipeResult['fipe']) {
                $this->repository->saveFipe(
                    $idVehicle,
                    $fipeResult['fipe']
                );
            }

            $this->repository->syncLinkedVehicles(
                $idVehicle,
                $data['annex'] ?? []
            );

            $this->repository->updateOwnerPermission(
                (int) $data['idperson'],
                self::PERMISSION_ASSOCIATE
            );

            return $updated;
        });
    }

    public function destroy(
        int $idVehicle,
        string $description,
        string $requestedBy
    ): bool {
        $vehicle = $this->repository->find(
            $idVehicle
        );

        if (!$vehicle) {
            return false;
        }

        return DB::transaction(function () use (
            $idVehicle,
            $description,
            $requestedBy,
            $vehicle
        ) {
            $this->repository->disableActiveReasons(
                $idVehicle
            );

            $this->repository->createDisableReason(
                $idVehicle,
                $description
            );

            $updated = $this->repository->changeStatus(
                $idVehicle,
                self::STATUS_INACTIVE
            );

            $this->repository->removePrincipalLinks(
                $idVehicle
            );

            $this->eventoService->create([
                'title' =>
                    'Desativação do veículo: '
                    . ($vehicle->board ?? '')
                    . ' Solicitado por: '
                    . $requestedBy,

                'eventtype' => 3,

                'idperson' =>
                    (int) $vehicle->idperson,

                'responsible' => 'Sistema',

                'dateevent' =>
                    now()->format('d/m/Y'),
            ]);

            return $updated;
        });
    }

    public function restore(
        int $idVehicle
    ): bool {
        $vehicle = $this->repository->find(
            $idVehicle
        );

        if (!$vehicle) {
            return false;
        }

        return DB::transaction(function () use (
            $idVehicle,
            $vehicle
        ) {
            $this->repository->disableActiveReasons(
                $idVehicle
            );

            $restored = $this->repository->changeStatus(
                $idVehicle,
                self::STATUS_ACTIVE
            );

            if ($restored) {
                $this->repository->updateOwnerPermission(
                    (int) $vehicle->idperson,
                    self::PERMISSION_ASSOCIATE
                );
            }

            return $restored;
        });
    }

    public function getDisableReason(
        int $idVehicle
    ) {
        return $this->repository->getDisableReason(
            $idVehicle
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Atualização FIPE
    |--------------------------------------------------------------------------
    */

    public function updateFipe(
        int $idVehicle
    ): array {
        $vehicle = $this->repository->find(
            $idVehicle
        );

        if (!$vehicle) {
            throw ValidationException::withMessages([
                'vehicle' =>
                    'Veículo não encontrado.',
            ]);
        }

        $fipe = $this->repository->findFipe(
            $idVehicle
        );

        if (
            !$fipe
            || empty($fipe->CodigoFipe)
        ) {
            throw ValidationException::withMessages([
                'fipe' =>
                    'Veículo não possui código FIPE cadastrado.',
            ]);
        }

        if (empty($fipe->YearModel)) {
            throw ValidationException::withMessages([
                'fipe' =>
                    'Veículo não possui ano FIPE cadastrado.',
            ]);
        }

        $vehicleType = $this->resolveFipeVehicleType(
            (int) $vehicle->idtypevehicle
        );

        $result = $this->fipeProvider->getByCode(
            $fipe->CodigoFipe,
            $fipe->YearModel,
            $vehicleType
        );

        $price = $this->normalizeMoney(
            $result['price'] ?? null
        );

        if ($price === null) {
            throw ValidationException::withMessages([
                'fipe' =>
                    'A consulta FIPE não retornou um preço válido.',
            ]);
        }

        $additional = (float) (
            $fipe->Adicional ?? 0
        );

        if ($additional != 0) {
            $price += (
                $price * $additional / 100
            );
        }

        $price = round(
            $price,
            2
        );

        $priceNinety = round(
            $price * 0.90,
            2
        );

        $quota = $this->calculateFipeQuota(
            $priceNinety
        );

        if (!$vehicle->cover) {
            $quota = 0;
        }

        DB::transaction(function () use (
            $idVehicle,
            $fipe,
            $result,
            $price,
            $priceNinety,
            $quota
        ) {
            $this->repository->saveFipe(
                $idVehicle,
                [
                    'CodigoFipe' =>
                        $result['codeFipe']
                        ?? $fipe->CodigoFipe,

                    'AnoModelo' =>
                        $result['modelYear']
                        ?? $fipe->AnoModelo,

                    /*
                     * Mantemos o identificador completo,
                     * ex.: 2014-3.
                     */
                    'YearModel' =>
                        $fipe->YearModel,

                    'Preco' =>
                        $price,

                    'PrecoNoventa' =>
                        $priceNinety,

                    'Quota' =>
                        $quota,

                    'Referencia' =>
                        $result['referenceMonth']
                        ?? $fipe->Referencia,

                    'Name' =>
                        $result['model']
                        ?? $fipe->Name,

                    'Marca' =>
                        $result['brand']
                        ?? $fipe->Marca,

                    'Adicional' =>
                        $fipe->Adicional,

                    'UltimaAtualizacao' =>
                        now()->format('Y-m-d'),
                ]
            );

            $this->repository->updateVehicleQuota(
                $idVehicle,
                $quota
            );
        });

        return [
            'idvehicle' => $idVehicle,
            'board' => $vehicle->board,
            'price' => $price,
            'priceninety' => $priceNinety,
            'quota' => $quota,
        ];
    }

    public function dispatchDailyFipeUpdate(): array
    {
        $limit = (int) config(
            'services.fipe.daily_update_limit',
            900
        );

        $vehicles = $this->repository
            ->getVehiclesPendingFipeUpdate(
                $limit
            );

        foreach ($vehicles as $vehicle) {
            AtualizarFipeVeiculoJob::dispatch(
                (int) $vehicle->idVeiculo
            )->onQueue('fipe');
        }

        return [
            'total' => $vehicles->count(),
        ];
    }

    private function calculateFipeQuota(
        float $priceNinety
    ): int {
        return max(
            1,
            (int) round(
                $priceNinety / 10000
            )
        );
    }

    private function resolveFipeVehicleType(
        int $idTypeVehicle
    ): string {
        $map = config(
            'services.fipe.vehicle_type_map',
            []
        );

        $type = $map[$idTypeVehicle]
            ?? config(
                'services.fipe.default_vehicle_type',
                'cars'
            );

        if (
            !in_array(
                $type,
                [
                    'cars',
                    'motorcycles',
                    'trucks',
                ],
                true
            )
        ) {
            throw ValidationException::withMessages([
                'fipe' =>
                    'Tipo de veículo inválido para consulta FIPE.',
            ]);
        }

        return $type;
    }

    /*
    |--------------------------------------------------------------------------
    | FIPE no cadastro/edição
    |--------------------------------------------------------------------------
    */

    private function prepareFipeData(
        array $data
    ): array {
        $fuel = (int) (
            $data['fuel'] ?? 0
        );

        $cover = $this->toBoolean(
            $data['cover'] ?? true
        );

        /*
         * Combustível 6 no sistema antigo:
         * veículo sem FIPE.
         */
        if (
            $fuel === self::FUEL_WITHOUT_FIPE
        ) {
            $quota = $this
                ->calculateWithoutFipeQuota(
                    (float) (
                        $data['value']
                        ?? 0
                    )
                );

            if (!$cover) {
                $quota = 0;
            }

            return [
                'quota' => $quota,
                'fipe' => null,
            ];
        }

        $fipe = $data['fipe'] ?? [];
        $result = $data['result'] ?? [];

        $manual = $this->toBoolean(
            $data['fipemanual'] ?? false
        );

        if ($manual) {
            $fipeData = $this->manualFipe(
                $fipe
            );

            $quota = (int) (
                $fipe['quota']
                ?? 0
            );
        } elseif (
            !empty($fipe)
            && !empty($result)
        ) {
            $fipeData = $this->resultFipe(
                $fipe,
                $result
            );

            $quota = (int) (
                $result['quota']
                ?? 0
            );
        } elseif (!empty($result)) {
            $fipeData = $this->existingFipe(
                $result
            );

            $quota = (int) (
                $result['quota']
                ?? 0
            );
        } else {
            throw ValidationException::withMessages([
                'fipe' =>
                    'Informe os dados da FIPE.',
            ]);
        }

        if (!$cover) {
            $quota = 0;
        }

        $fipeData['Quota'] = $quota;

        return [
            'quota' => $quota,
            'fipe' => $fipeData,
        ];
    }

    private function manualFipe(
        array $fipe
    ): array {
        $modelYear =
            $fipe['ano_modelo']
            ?? null;

        $yearModel =
            $fipe['year_model']
            ?? $fipe['yearModel']
            ?? null;

        return [
            'AnoModelo' =>
                $modelYear,

            'YearModel' =>
                $yearModel,

            'Adicional' =>
                $fipe['additional']
                ?? null,

            'CodigoFipe' =>
                $fipe['fipe_codigo']
                ?? null,

            'Name' =>
                $fipe['name']
                ?? null,

            'Marca' =>
                $fipe['marca']
                ?? null,

            'Referencia' =>
                $fipe['referencia']
                ?? null,

            'Preco' =>
                $this->normalizeMoney(
                    $fipe['preco']
                    ?? null
                ),

            'PrecoNoventa' =>
                $this->normalizeMoney(
                    $fipe['preco_noventa']
                    ?? null
                ),

            'UltimaAtualizacao' =>
                now()->format('Y-m-d'),
        ];
    }

    private function resultFipe(
        array $fipe,
        array $result
    ): array {

        return [
            'AnoModelo' =>
                $result['ano_modelo']
                ?? $result['modelYear']
                ?? $fipe['ano_modelo']
                ?? null,

            'YearModel' =>
                $result['yearId']
                ?? $result['yearModel']
                ?? $result['YearModel']
                ?? $fipe['year_model']
                ?? $fipe['yearModel']
                ?? null,

            'Adicional' =>
                $this->normalizeMoney(
                    $result['additional']
                    ?? $fipe['additional']
                    ?? 0
                ),

            'CodigoFipe' =>
                $result['fipe_codigo']
                ?? $result['codeFipe']
                ?? $fipe['fipe_codigo']
                ?? null,

            'Name' =>
                $result['name']
                ?? $result['model']
                ?? null,

            'Marca' =>
                $result['marca']
                ?? $result['brand']
                ?? null,

            'Referencia' =>
                $result['referencia']
                ?? $result['referenceMonth']
                ?? null,

            'Preco' =>
                $this->normalizeMoney(
                    $result['preco']
                    ?? $result['price']
                    ?? null
                ),

            'PrecoNoventa' =>
                $this->normalizeMoney(
                    $result['preco_noventa']
                    ?? null
                ),

            'UltimaAtualizacao' =>
                now()->format('Y-m-d'),
        ];
    }

    private function existingFipe(
        array $result
    ): array {
        return [
            'AnoModelo' =>
                $result['modelYear']
                ?? $result['ano_modelo']
                ?? $result['AnoModelo']
                ?? null,

            'YearModel' =>
                $result['yearId']
                ?? $result['yearModel']
                ?? $result['YearModel']
                ?? null,

            'Adicional' =>
                $result['additional']
                ?? $result['Adicional']
                ?? null,

            'CodigoFipe' =>
                $result['codeFipe']
                ?? $result['fipe_codigo']
                ?? $result['CodigoFipe']
                ?? null,

            'Name' =>
                $result['model']
                ?? $result['name']
                ?? $result['Name']
                ?? null,

            'Marca' =>
                $result['brand']
                ?? $result['marca']
                ?? $result['Marca']
                ?? null,

            'Referencia' =>
                $result['referenceMonth']
                ?? $result['referencia']
                ?? $result['Referencia']
                ?? null,

            'Preco' =>
                $this->normalizeMoney(
                    $result['price']
                    ?? $result['preco']
                    ?? $result['Preco']
                    ?? null
                ),

            'PrecoNoventa' =>
                $this->normalizeMoney(
                    $result['preco_noventa']
                    ?? $result['PrecoNoventa']
                    ?? null
                ),

            'UltimaAtualizacao' =>
                now()->format('Y-m-d'),
        ];
    }

    private function calculateWithoutFipeQuota(
        float $value
    ): int {
        $association = strtolower(
            (string) config(
                'app.association_name',
                ''
            )
        );

        if ($association === 'aproctec') {
            $quota = (int) ceil(
                $value / 10000
            );
        } else {
            $quota = (int) round(
                ($value * 0.90) / 10000
            );
        }

        return max(
            1,
            $quota
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Dados do veículo
    |--------------------------------------------------------------------------
    */

    private function vehicleData(
        array $data,
        int $quota,
        bool $creating
    ): array {
        $vehicle = [
            'idTipoVeiculo' =>
                $data['idtypevehicle'],

            'idModeloVeiculo' =>
                $data['idmodelvehicle'],

            'Combustivel' =>
                $data['fuel'] ?? null,

            'Placa' =>
                $this->normalizeBoard(
                    $data['board']
                    ?? null
                ),

            'CategoriaPlaca' =>
                $data['categoryboard']
                ?? null,

            'NomeDut' =>
                $data['namedut']
                ?? null,

            'NumeroDut' =>
                $data['numberdut']
                ?? null,

            'CpfCnpjDut' =>
                $this->onlyNumbers(
                    $data['cpfcnpjdut']
                    ?? null
                ),

            'Chassi' =>
                $this->normalizeText(
                    $data['frame']
                    ?? null
                ),

            'Renavan' =>
                $this->onlyNumbers(
                    $data['renavan']
                    ?? null
                ),

            'Cor' =>
                $data['color']
                ?? null,

            'QtdePortas' =>
                $data['qtydoors']
                ?? null,

            'Capacidade' =>
                $data['capacity']
                ?? null,

            'idCidade' =>
                $data['idcity'],

            'NumeroMotor' =>
                $data['numbermotor']
                ?? null,

            'MarcaCarroceria' =>
                $data['brandbody']
                ?? null,

            'TipoCarroceria' =>
                $data['typebody']
                ?? null,

            'MaterialCarroceria' =>
                $data['bodymaterial']
                ?? null,

            'NumeroCarroceria' =>
                $data['numberbody']
                ?? null,

            'idPessoa' =>
                $data['idperson'],

            'Status' =>
                self::STATUS_ACTIVE,

            'NumeroCambio' =>
                $data['numberexchange']
                ?? null,

            'TipoCambio' =>
                $data['typeexchange']
                ?? null,

            'BombaInjetora' =>
                $data['injectionpump']
                ?? null,

            'Cilindros' =>
                $data['cylinders']
                ?? null,

            'VeiculoTransformado' =>
                $this->toDatabaseBoolean(
                    $data['transformedvehicle']
                    ?? false
                ),

            'QtdeMarchas' =>
                $data['qtygear']
                ?? null,

            'Obs' =>
                $data['obsvehicle']
                ?? null,

            'NumeroDocumento' =>
                $data['documentnumber']
                ?? null,

            'Mensalidade' =>
                $data['monthlypayment']
                ?? null,

            'Valor' =>
                $data['value']
                ?? null,

            'Quota' =>
                $quota,

            'AnoFabricacao' =>
                $data['manufactureyear']
                ?? null,

            'AnoModelo' =>
                $data['modelyear']
                ?? null,

            'NumeroAdesivo' =>
                $data['adhesivenumber']
                ?? null,

            'Cover' =>
                $this->toDatabaseBoolean(
                    $data['cover']
                    ?? true
                ),

            'Rastreamento' =>
                $this->toDatabaseBoolean(
                    $data['tracking']
                    ?? false
                ),

            'TaxaAdministrativa' =>
                $data['admintax']
                ?? null,

            'NumeroDiferencial' =>
                $data['differentialnumber']
                ?? null,

            'VeiculoComBloqueador' =>
                $this->toDatabaseBoolean(
                    $data['vehiclewithblocker']
                    ?? false
                ),

            'CabineMarcada' =>
                $this->toDatabaseBoolean(
                    $data['markedcabin']
                    ?? false
                ),
        ];

        if ($creating) {
            $vehicle['DataCadastro'] =
                now()->format('Y-m-d');
        }

        return $vehicle;
    }

    /*
    |--------------------------------------------------------------------------
    | Validações
    |--------------------------------------------------------------------------
    */

    private function validateUniqueFields(
        array $data,
        ?int $ignoreId = null
    ): void {
        $board = $this->normalizeBoard(
            $data['board'] ?? null
        );

        if (
            $board
            && $this->repository->boardExists(
                $board,
                $ignoreId
            )
        ) {
            throw ValidationException::withMessages([
                'board' =>
                    'Placa já cadastrada.',
            ]);
        }

        $frame = $this->normalizeText(
            $data['frame'] ?? null
        );

        if (
            $frame
            && $this->repository->chassisExists(
                $frame,
                $ignoreId
            )
        ) {
            throw ValidationException::withMessages([
                'frame' =>
                    'Chassi já cadastrado.',
            ]);
        }

        $renavan = $this->onlyNumbers(
            $data['renavan'] ?? null
        );

        if (
            $renavan
            && $this->repository->renavanExists(
                $renavan,
                $ignoreId
            )
        ) {
            throw ValidationException::withMessages([
                'renavan' =>
                    'Renavam já cadastrado.',
            ]);
        }
    }

    private function validateLinkedVehicles(
        int $idPrincipal,
        array $vehicles
    ): void {
        foreach ($vehicles as $vehicle) {
            $idAnnex = (int) (
                $vehicle['idvehicle']
                ?? 0
            );

            if (!$idAnnex) {
                continue;
            }

            if ($idAnnex === $idPrincipal) {
                throw ValidationException::withMessages([
                    'annex' =>
                        'O veículo não pode ser vinculado a ele mesmo.',
                ]);
            }
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Utilitários
    |--------------------------------------------------------------------------
    */

    private function normalizeBoard(
        ?string $value
    ): ?string {
        if (!$value) {
            return null;
        }

        return strtoupper(
            preg_replace(
                '/[^A-Za-z0-9]/',
                '',
                $value
            )
        );
    }

    private function normalizeText(
        ?string $value
    ): ?string {
        if (!$value) {
            return null;
        }

        return strtoupper(
            trim($value)
        );
    }

    private function onlyNumbers(
        ?string $value
    ): ?string {
        if (!$value) {
            return null;
        }

        return preg_replace(
            '/\D/',
            '',
            $value
        );
    }

    private function normalizeMoney(
        mixed $value
    ): ?float {
        if (
            $value === null
            || $value === ''
        ) {
            return null;
        }

        if (is_numeric($value)) {
            return (float) $value;
        }

        $value = str_replace(
            [
                'R$',
                ' ',
                '.',
            ],
            '',
            (string) $value
        );

        $value = str_replace(
            ',',
            '.',
            $value
        );

        return is_numeric($value)
            ? (float) $value
            : null;
    }

    private function toBoolean(
        mixed $value
    ): bool {
        if (
            $value === true
            || $value === 1
            || $value === '1'
        ) {
            return true;
        }

        return filter_var(
            $value,
            FILTER_VALIDATE_BOOLEAN
        );
    }

    private function toDatabaseBoolean(
        mixed $value
    ): int {
        return $this->toBoolean(
            $value
        ) ? 1 : 0;
    }

    public function getAvailableLinkedVehicles(
        ?int $idVehicle = null
    ) {
        return $this->repository
            ->getAvailableLinkedVehicles(
                $idVehicle
            );
    }

    public function calculateFipe(
        string $fipeCode,
        string $yearId,
        int $idTypeVehicle,
        float $additional = 0
    ): array {

        $vehicleType =
            $this->resolveFipeVehicleType(
                $idTypeVehicle
            );

        $result =
            $this->fipeProvider->getByCode(
                $fipeCode,
                $yearId,
                $vehicleType
            );

        $price =
            $this->normalizeMoney(
                $result['price']
                ?? $result['preco']
                ?? 0
            );

        $total =
            $price + $additional;

        $priceNinety =
            $total * 0.90;

        $association =
            strtolower(
                (string) config(
                    'app.association_name',
                    ''
                )
            );

        if ($association === 'aproctec') {

            $quota =
                (int) ceil(
                    $total / 10000
                );

        } else {

            $quota =
                (int) round(
                    $priceNinety / 10000
                );
        }

        $quota =
            max(
                1,
                $quota
            );

        return [
            'fipe_codigo' =>
                $result['codeFipe']
                ?? $result['fipe_codigo']
                ?? $fipeCode,

            'marca' =>
                $result['brand']
                ?? $result['marca']
                ?? '',

            'name' =>
                $result['model']
                ?? $result['name']
                ?? '',

            'preco' =>
                $price,

            'preco_noventa' =>
                $priceNinety,

            'quota' =>
                $quota,

            'referencia' =>
                $result['referenceMonth']
                ?? $result['referencia']
                ?? '',

            'ano_modelo' =>
                $result['modelYear']
                ?? $result['ano_modelo']
                ?? '',

            'yearModel' =>
                $yearId,

            'additional' =>
                $additional,
        ];
    }

    public function getFipeYears(
        string $fipeCode,
        int $idTypeVehicle
    ): array {
        $vehicleType =
            $this->resolveFipeVehicleType(
                $idTypeVehicle
            );

        return $this->fipeProvider->getYears(
            $fipeCode,
            $vehicleType
        );
    }

}