<?php

namespace App\Services;

use App\Repositories\HomeRepository;

class HomeService
{

    protected $repository;

    public function __construct(HomeRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getDashboardData()
    {

        return [

            'items' => [

                // 'totalvehicle' => $this->repository->totalVehicles(),

                'totalassociate' => $this->repository->totalAssociates()

                // 'totaldriver' => $this->repository->totalDrivers()

            ],

            'detailsVehicles' => [

                // 'totalWithEngine' => $this->repository->totalVehiclesWithEngine(),

                // 'totalDontEngine' => $this->repository->totalVehiclesWithoutEngine(),

                // 'totalWithBlocker' => $this->repository->totalVehiclesWithBlocker()

            ],

            'detailsAssociates' => [

                'totalassociatepf' => $this->repository->totalAssociatePF(),

                'totalassociatepj' => $this->repository->totalAssociatePJ()

            ]

        ];

    }

}