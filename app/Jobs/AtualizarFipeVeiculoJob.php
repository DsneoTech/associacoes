<?php

namespace App\Jobs;

use App\Services\VeiculoService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Throwable;

class AtualizarFipeVeiculoJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $timeout = 60;

    public function __construct(
        public int $idVehicle
    ) {
    }

    public function handle(
        VeiculoService $service
    ): void {
        $service->updateFipe(
            $this->idVehicle
        );
    }

    public function failed(
        Throwable $exception
    ): void {
        logger()->error(
            'Erro ao atualizar FIPE do veículo.',
            [
                'idVehicle' => $this->idVehicle,
                'error' => $exception->getMessage(),
            ]
        );
    }
}