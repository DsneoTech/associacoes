<?php

namespace App\Services\Fipe;

use RuntimeException;

/**
 * Limite de consultas da API FIPE atingido (HTTP 429).
 * A atualização em lote deve parar e continuar em outro momento.
 */
class FipeRateLimitException extends RuntimeException
{
}
