<?php

namespace App\Services;

use App\Repositories\MovimentoRepository;

class MovimentoService
{
    public function __construct(
        private MovimentoRepository $repository
    ) {
    }

    public function paginate(array $filters = [], int $perPage = 10)
    {
        return $this->repository->paginate($filters, $perPage);
    }

    public function find(int $id)
    {
        return $this->repository->find($id);
    }

    public function create(array $data)
    {
        return $this->repository->create([
            'Descricao' => $data['description'],
            'Habilitado' => 1,
            'Status' => 1,
        ]);
    }

    public function update(int $id, array $data): bool
    {
        return $this->repository->update($id, [
            'Descricao' => $data['description'],
        ]);
    }

    public function destroy(int $id): bool
    {
        return $this->repository->deactivate($id);
    }

    public function restore(int $id): bool
    {
        return $this->repository->activate($id);
    }

    public function enable(int $id): bool
    {
        return $this->repository->changeAble($id, 1);
    }

    public function disable(int $id): bool
    {
        return $this->repository->changeAble($id, 0);
    }
}