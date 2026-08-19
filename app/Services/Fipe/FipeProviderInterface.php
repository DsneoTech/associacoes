<?php

namespace App\Services\Fipe;

interface FipeProviderInterface
{
    public function getByCode(
        string $fipeCode,
        string $yearId,
        string $vehicleType
    ): array;
}