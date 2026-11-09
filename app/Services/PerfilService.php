<?php

namespace App\Services;

use App\Repositories\PerfilRepository;
use Illuminate\Support\Facades\Hash;
use Throwable;

class PerfilService
{
    public function __construct(
        private PerfilRepository $repository
    ) {
    }

    public function find(int $idPessoa)
    {
        return $this->repository->find($idPessoa);
    }

    /**
     * Confere a senha atual (usuario/validatepass do antigo).
     * Senha gravada em formato que não é bcrypt é tratada como não conferida.
     */
    public function checkPassword(int $idPessoa, string $password): bool
    {
        $hash = $this->repository->getPasswordHash($idPessoa);

        if (!$hash) {
            return false;
        }

        try {
            return Hash::check($password, $hash);
        } catch (Throwable) {
            return false;
        }
    }

    /**
     * Grava a nova senha no mesmo formato usado pelo login do Laravel.
     */
    public function changePassword(int $idPessoa, string $password): bool
    {
        return $this->repository->updatePassword(
            $idPessoa,
            Hash::make($password)
        );
    }
}
