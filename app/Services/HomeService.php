<?php

namespace App\Services;

use App\Repositories\HomeRepository;

class HomeService
{
    public function __construct(
        protected HomeRepository $repository
    ) {
    }

    /**
     * Números da página inicial (Usuario_model->getHome e contadores).
     */
    public function getDashboardData(int $idTipoPermissao): array
    {
        $links = $this->repository->permissionLinks($idTipoPermissao);
        $can = fn (string $link) => in_array($link, $links, true);

        return [
            'vehicles' => $this->repository->vehicleCounters(),
            'associates' => [
                'total' => $this->repository->totalAssociates(),
                'pf' => $this->repository->totalAssociates(1),
                'pj' => $this->repository->totalAssociates(2),
            ],
            'totalDrivers' => $this->repository->totalDrivers(),
            'openSinisters' => $this->repository->openSinisters(),
            'openEvents' => $this->repository->openEvents(),
            'inspections' => [
                'month' => $this->repository->inspectionsBetween(
                    now()->startOfMonth()->format('Y-m-d'),
                    now()->endOfMonth()->format('Y-m-d')
                ),
                'pending' => $this->repository->pendingInspections(),
            ],
            'birthdays' => $this->birthdays(),
            'isAproctec' => config('app.association_name') === 'aproctec',

            /* Cartões condicionados à permissão, como no antigo */
            'can' => [
                'birthdays' => $can('/home-aniver'),
                'events' => $can('/evento-visualizar'),
                'consult' => $can('/veiculo-cadastrar'),
                'sinisters' => $can('/sinistro-listar'),
                'inspections' => $can('/vistoria-listar'),
            ],
        ];
    }

    private function birthdays(): array
    {
        return $this->repository
            ->birthdaysToday((int) now()->format('m'), (int) now()->format('d'))
            ->map(fn ($person) => [
                'idperson' => $person->idperson,
                'name' => (int) $person->typeperson === 2
                    ? ($person->rs ?: $person->firstname)
                    : trim($person->firstname . ' ' . ($person->lastname ?? '')),
                'partner' => (int) $person->permission === 4,
                'phone' => $person->phone,
            ])
            ->all();
    }

    /**
     * Consulta de veículo pela placa no próprio sistema.
     * (O antigo consultava o Sinesp por uma API não oficial que não funciona mais.)
     */
    public function consultVehicle(string $board): ?array
    {
        $board = preg_replace('/[^A-Z0-9]/', '', mb_strtoupper($board));

        if ($board === '') {
            return null;
        }

        $vehicle = $this->repository->findVehicleByBoard($board);

        if (!$vehicle) {
            return null;
        }

        return [
            'idvehicle' => $vehicle->idvehicle,
            'board' => mb_strtoupper((string) $vehicle->board),
            'situation' => (int) $vehicle->status === 1 ? 'Ativo' : 'Desativado',
            'active' => (int) $vehicle->status === 1,
            'cover' => (int) $vehicle->cover === 1 ? 'Sim' : 'Não',
            'associate' => $vehicle->rs ?: trim(($vehicle->firstname ?? '') . ' ' . ($vehicle->lastname ?? '')),
            'brand' => $vehicle->brand,
            'model' => $vehicle->model,
            'type' => $vehicle->type,
            'color' => RelatorioService::COLORS[(int) $vehicle->color] ?? null,
            'year' => trim(($vehicle->yearmanufacture ?? '') . '/' . ($vehicle->yearmodel ?? ''), '/'),
            'city' => trim(($vehicle->city ?? '') . '/' . ($vehicle->uf ?? ''), '/'),
            'url' => route('vehicle.show', $vehicle->idvehicle),
        ];
    }
}
