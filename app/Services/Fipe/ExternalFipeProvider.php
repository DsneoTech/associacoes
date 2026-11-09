<?php

namespace App\Services\Fipe;

use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class ExternalFipeProvider implements FipeProviderInterface
{
    public function getByCode(
        string $fipeCode,
        string $yearId,
        string $vehicleType
    ): array {
        $baseUrl = rtrim(
            config('services.fipe.url'),
            '/'
        );

        /*
         * Repete só em falha de conexão ou erro 5xx; demais
         * status (404, 429...) são tratados abaixo.
         */
        $request = Http::timeout(30)
            ->retry(
                2,
                1000,
                fn ($exception) =>
                    !($exception instanceof RequestException)
                    || $exception->response->serverError(),
                throw: false
            )
            ->acceptJson();

        $token = config(
            'services.fipe.token'
        );

        if ($token) {
            $request = $request->withHeaders([
                'X-Subscription-Token' => $token,
            ]);
        }

        $response = $request->get(
            "{$baseUrl}/{$vehicleType}/{$fipeCode}/years/{$yearId}"
        );

        if ($response->status() === 429) {
            throw new FipeRateLimitException(
                'Limite diário da API FIPE atingido.'
            );
        }

        if (!$response->successful()) {
            throw new RuntimeException(
                $response->json('error')
                ?? 'Não foi possível consultar a FIPE.'
            );
        }

        $data = $response->json();

        if (
            !is_array($data)
            || empty($data)
        ) {
            throw new RuntimeException(
                'A API FIPE não retornou dados para o veículo.'
            );
        }

        return $data;
    }

    public function getYears(
        string $fipeCode,
        string $vehicleType
    ): array {
        $baseUrl = rtrim(
            config('services.fipe.url'),
            '/'
        );

        /*
         * Repete só em falha de conexão ou erro 5xx; demais
         * status (404, 429...) são tratados abaixo.
         */
        $request = Http::timeout(30)
            ->retry(
                2,
                1000,
                fn ($exception) =>
                    !($exception instanceof RequestException)
                    || $exception->response->serverError(),
                throw: false
            )
            ->acceptJson();

        $token = config(
            'services.fipe.token'
        );

        if ($token) {
            $request = $request->withHeaders([
                'X-Subscription-Token' => $token,
            ]);
        }

        $response = $request->get(
            "{$baseUrl}/{$vehicleType}/{$fipeCode}/years"
        );

        if ($response->status() === 429) {
            throw new FipeRateLimitException(
                'Limite diário da API FIPE atingido.'
            );
        }

        if (!$response->successful()) {
            throw new RuntimeException(
                $response->json('error')
                ?? 'Não foi possível buscar os anos disponíveis na FIPE.'
            );
        }

        $data = $response->json();

        if (!is_array($data)) {
            throw new RuntimeException(
                'A API FIPE retornou uma resposta inválida.'
            );
        }

        return $data;
    }
}