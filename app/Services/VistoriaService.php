<?php

namespace App\Services;

use App\Repositories\VistoriaRepository;
use App\Repositories\VeiculoRepository;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class VistoriaService
{
    public function __construct(
        private VistoriaRepository $repository,
        private VeiculoRepository $vehicleRepository
    ) {
    }

    public function paginate(
        array $filters = [],
        int $perPage = 15
    ) {
        $result = $this->repository->paginate(
            $filters,
            $perPage
        );

        $result->getCollection()
            ->transform(function ($item) {
                $item->descriptioninspection =
                    $this->typeDescription(
                        (int) $item->typeinspection
                    );

                $item->lecturer = trim(
                    ($item->firstname ?? '')
                    . ' '
                    . ($item->lastname ?? '')
                );

                return $item;
            });

        return $result;
    }

    public function createPreRegistration(
        int $idVehicle
    ) {
        $vehicle = $this->vehicleRepository->find(
            $idVehicle
        );

        if (!$vehicle) {
            throw ValidationException::withMessages([
                'vehicle' =>
                    'Veículo não encontrado.',
            ]);
        }

        return DB::transaction(
            fn () =>
                $this->repository
                    ->createPreRegistration(
                        $idVehicle
                    )
        );
    }

    public function getCreateData(
        int $idInspection
    ): array {
        $inspection = $this->repository->find(
            $idInspection
        );

        if (
            !$inspection
            || $inspection->PreCadastro != 1
        ) {
            throw ValidationException::withMessages([
                'inspection' =>
                    'Pré-cadastro de vistoria não encontrado.',
            ]);
        }

        return $this->buildInspectionData(
            $inspection->idVeiculo,
            $inspection->idVistoria
        );
    }

    public function create(
        int $idInspection,
        int $idPerson,
        int $type,
        ?string $other,
        array $items
    ): bool {
        if (
            $type === 9
            && empty(trim((string) $other))
        ) {
            throw ValidationException::withMessages([
                'inspectionothers' =>
                    'Informe o tipo da vistoria.',
            ]);
        }

        return DB::transaction(function () use (
            $idInspection,
            $idPerson,
            $type,
            $other,
            $items
        ) {
            $updated =
                $this->repository
                    ->completeInspection(
                        $idInspection,
                        $idPerson,
                        $type,
                        $other
                    );

            if (!$updated) {
                throw ValidationException::withMessages([
                    'inspection' =>
                        'Vistoria não encontrada ou já concluída.',
                ]);
            }

            $this->repository
                ->deleteInspectionItems(
                    $idInspection
                );

            $rows = $this->mapItems(
                $idInspection,
                $items
            );

            $this->repository
                ->insertInspectionItems(
                    $rows
                );

            return true;
        });
    }

    public function find(
        int $idInspection
    ): array {
        $inspection =
            $this->repository->find(
                $idInspection
            );

        if (!$inspection) {
            throw ValidationException::withMessages([
                'inspection' =>
                    'Vistoria não encontrada.',
            ]);
        }

        $data = $this->buildInspectionData(
            $inspection->idVeiculo,
            $inspection->idVistoria
        );

        $data['idinspection'] =
            $inspection->idVistoria;

        $data['idtypeinspection'] =
            $inspection->Tipo;

        $data['descriptioninspection'] =
            $this->typeDescription(
                (int) $inspection->Tipo
            );

        $data['inspectionothers'] =
            $inspection->Outro;

        $data['dateinspection'] =
            optional($inspection->Data)
                ->format('d/m/Y');

        $data['imgs'] =
            $inspection->fotos
                ->map(fn ($photo) => [
                    'id' => $photo->idFotoVistoria,
                    'url' => $photo->Url,
                    'thumb' => $photo->Thumb,
                ])
                ->values()
                ->all();

        $data['inspectionitems'] =
            $this->mergeSavedItems(
                $inspection->itens
                    ->groupBy('idItemVistoria')
            );

        return $data;
    }

    public function addPhotos(
        int $idInspection,
        array $photos
    ): void {
        $inspection =
            $this->repository->find(
                $idInspection
            );

        if (!$inspection) {
            throw ValidationException::withMessages([
                'inspection' =>
                    'Vistoria não encontrada.',
            ]);
        }

        foreach ($photos as $photo) {
            if (!$photo instanceof UploadedFile) {
                continue;
            }

            $path = $photo->store(
                "vistorias/{$idInspection}",
                'public'
            );

            /*
             * Por enquanto usamos a própria imagem como preview.
             * Depois podemos gerar thumbnail real.
             */
            $this->repository->addPhoto(
                $idInspection,
                $path,
                $path
            );
        }
    }

    public function inspectionTypes(): array
    {
        return [
            1 => 'Novo',
            2 => 'Inclusão Cobertura',
            3 => 'Parcela em Atraso',
            4 => 'Substituição',
            5 => 'Renovação',
            6 => 'Inclusão de Acessórios',
            7 => 'Exc. de Avarias',
            8 => 'Aumento IS',
            9 => 'Outros',
            10 => 'Pós sinistro',
        ];
    }

    private function typeDescription(
        int $type
    ): string {
        return $this->inspectionTypes()[$type]
            ?? '';
    }

    private function buildInspectionData(
        int $idVehicle,
        ?int $idInspection = null
    ): array {
        $vehicle =
            $this->repository
                ->getVehicleData(
                    $idVehicle
                );

        if (!$vehicle) {
            throw ValidationException::withMessages([
                'vehicle' =>
                    'Veículo não encontrado.',
            ]);
        }

        $fipe =
            $this->vehicleRepository
                ->findFipe(
                    $idVehicle
                );

        $annex =
            $this->vehicleRepository
                ->getLinkedVehicles(
                    $idVehicle
                );

        $owner = $this->repository
            ->getOwnerData(
                $vehicle->idPessoa
            );

        $phone = $this->repository
            ->getOwnerPhone(
                $vehicle->idPessoa
            );

        return [
            'idinspection' => $idInspection,

            'idvehicle' =>
                $vehicle->idVeiculo,

            'adhesivenumber' =>
                $vehicle->NumeroAdesivo,

            'descriptiontypevehicle' =>
                $vehicle->descriptiontypevehicle,

            'descriptionmodelvehicle' =>
                $vehicle->descriptionmodelvehicle,

            'descriptionbrandvehicle' =>
                $vehicle->descriptionbrandvehicle,

            'yearmodel' =>
                ($vehicle->AnoFabricacao ?? '')
                . '/'
                . ($vehicle->AnoModelo ?? ''),

            'fuel' =>
                $vehicle->Combustivel,

            'board' =>
                $vehicle->Placa,

            'categoryboard' =>
                $vehicle->CategoriaPlaca,

            'namedut' =>
                $vehicle->NomeDut,

            'numberdut' =>
                $vehicle->NumeroDut,

            'cpfcnpjdut' =>
                $vehicle->CpfCnpjDut,

            'frame' =>
                $vehicle->Chassi,

            'renavan' =>
                $vehicle->Renavan,

            'color' =>
                $vehicle->Cor,

            'capacity' =>
                $vehicle->Capacidade,

            'qtydoors' =>
                $vehicle->QtdePortas,

            'numbermotor' =>
                $vehicle->NumeroMotor,

            'brandbody' =>
                $vehicle->MarcaCarroceria,

            'numberbody' =>
                $vehicle->NumeroCarroceria,

            'differentialnumber' =>
                $vehicle->NumeroDiferencial,

            'typebody' =>
                $vehicle->TipoCarroceria,

            'materialsbody' =>
                $vehicle->MaterialCarroceria,

            'address' =>
                trim(
                    ($vehicle->Endereco ?? '')
                    . ' '
                    . ($vehicle->Numero ?? '')
                ),

            'district' =>
                $vehicle->Bairro,

            'descriptioncity' =>
                $vehicle->descriptioncity,

            'descriptionstate' =>
                $vehicle->descriptionstate,

            'uf' =>
                $vehicle->uf,

            'cep' =>
                $vehicle->cepperson,

            'obsvehicle' =>
                $vehicle->Obs,

            'qtygear' =>
                $vehicle->QtdeMarchas,

            'numberexchange' =>
                $vehicle->NumeroCambio,

            'injectionpump' =>
                $vehicle->BombaInjetora,

            'cylinders' =>
                $vehicle->Cilindros,

            'typeexchange' =>
                $vehicle->TipoCambio,

            'value' =>
                $vehicle->Valor,

            'quota' =>
                $vehicle->Quota,

            'transformedvehicle' =>
                (bool) $vehicle->VeiculoTransformado,

            'annex' =>
                $annex,

             'returnfipe' => $fipe
                ? [
                    'preco' => $fipe->Preco,
                    'additional' => $fipe->Adicional,
                    'quota' => $fipe->Quota,
                ]
                : null,

            'typeinspection' =>
                collect(
                    $this->inspectionTypes()
                )
                    ->map(
                        fn ($description, $id) => [
                            'id' => $id,
                            'descriptioninspection' =>
                                $description,
                        ]
                    )
                    ->values()
                    ->all(),

            'inspectionitems' =>
                $this->defaultItems(),

            'fullname' =>
                $vehicle->TipoPessoa == 1
                    ? trim(
                        ($owner->Nome ?? '')
                        . ' '
                        . ($owner->Sobrenome ?? '')
                    )
                    : ($owner->Nome ?? ''),

            'cpfcnpj' =>
                $owner->cpfcnpj ?? '',

            'persondescriptioncity' =>
                $owner->city ?? '',

            'personuf' =>
                $owner->uf ?? '',

            'phone' =>
                $phone ?? '',
            
            'dateinspection' =>
                now()->format('d/m/Y'),
        ];
    }

    private function defaultItems(): array
    {
        return $this->repository
            ->getInspectionItems()
            ->map(function ($item) {
                return [
                    'id' =>
                        $item->idItemVistoria,

                    'description' =>
                        $item->Descricao,

                    'type' =>
                        $item->Type,

                    'm' =>
                        $item->Multiple,

                    'value' => '',

                    'check' => false,

                    'multiple' =>
                        $item->opcoes
                            ->map(fn ($option) => [
                                'idoption' =>
                                    $option->idOpcao,

                                'description' =>
                                    $option->Descricao,

                                'firstletter' =>
                                    $option->Letra,

                                'check' => false,
                            ])
                            ->values()
                            ->all(),
                ];
            })
            ->values()
            ->all();
    }

    private function mergeSavedItems(
        $saved
    ): array {
        $items = $this->defaultItems();

        foreach ($items as &$item) {
            $rows = $saved->get(
                $item['id']
            );

            if (!$rows || $rows->isEmpty()) {
                continue;
            }

            $first = $rows->first();

            $item['check'] =
                (bool) $first->Checado;

            $item['value'] =
                $first->Valor ?? '';

            $selectedOptions =
                $rows->pluck('idOpcao')
                    ->filter()
                    ->map(fn ($id) => (int) $id)
                    ->all();

            foreach (
                $item['multiple']
                as &$option
            ) {
                $option['check'] =
                    in_array(
                        (int) $option['idoption'],
                        $selectedOptions,
                        true
                    );
            }

            unset($option);
        }

        unset($item);

        return $items;
    }

    private function mapItems(
        int $idInspection,
        array $items
    ): array {
        $rows = [];

        foreach ($items as $item) {
            $options = collect(
                $item['multiple'] ?? []
            )
                ->filter(
                    fn ($option) =>
                        filter_var(
                            $option['check'] ?? false,
                            FILTER_VALIDATE_BOOLEAN
                        )
                )
                ->values();

            if ($options->isNotEmpty()) {
                foreach ($options as $option) {
                    $rows[] = [
                        'idVistoria' =>
                            $idInspection,

                        'idItemVistoria' =>
                            $item['id'],

                        'Checado' =>
                            $this->booleanValue(
                                $item['check'] ?? false
                            ),

                        'idOpcao' =>
                            $option['idoption'],

                        'Valor' =>
                            $item['value'] ?? null,

                        'Tipo' =>
                            $item['type'] ?? null,
                    ];
                }

                continue;
            }

            $rows[] = [
                'idVistoria' =>
                    $idInspection,

                'idItemVistoria' =>
                    $item['id'],

                'Checado' =>
                    $this->booleanValue(
                        $item['check'] ?? false
                    ),

                'idOpcao' => null,

                'Valor' =>
                    $item['value'] ?? null,

                'Tipo' =>
                    $item['type'] ?? null,
            ];
        }

        return $rows;
    }

    private function booleanValue(
        mixed $value
    ): int {
        return filter_var(
            $value,
            FILTER_VALIDATE_BOOLEAN
        ) ? 1 : 0;
    }
}