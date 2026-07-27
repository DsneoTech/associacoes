<?php

namespace App\Services;

use App\Repositories\HomeRepository;

class HomeService
{
    public function __construct(
        protected HomeRepository $repository
    ) {
    }

    public function getDashboardData(): array
    {
        return [
            'totalVehicle' => $this->repository->totalVehicles(),
            'totalAssociates' => $this->repository->totalAssociates(),
            'totalDrivers' => $this->repository->totalDrivers(),
            'totalEmployees' => $this->repository->totalEmployees(),

            'totalAssociatePF' => $this->repository->totalAssociatePF(),
            'totalAssociatePJ' => $this->repository->totalAssociatePJ(),

            'totalSinister' => 0,
            'totalEvents' => 0,
            'totalInspections' => 0,
        ];
    }
}