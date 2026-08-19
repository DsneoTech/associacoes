<?php

namespace App\Services;

use App\Repositories\TipoVeiculoRepository;

class TipoVeiculoService
{
    public function __construct(
        protected TipoVeiculoRepository $repository
    ) {
    }

    public function paginate(array $filters = [], int $perPage = 15)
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
            'Status'    => 1,
        ]);
    }

    public function update(int $id, array $data)
    {
        $typeVehicle = $this->find($id);

        if (!$typeVehicle) {
            return false;
        }

        return $this->repository->update($typeVehicle, [
            'Descricao' => $data['description'],
        ]);
    }

    public function destroy(int $id)
    {
        $typeVehicle = $this->find($id);

        if (!$typeVehicle) {
            return false;
        }

        return $this->repository->deactivate($typeVehicle);
    }

    public function restore(int $id)
    {
        $typeVehicle = $this->find($id);

        if (!$typeVehicle) {
            return false;
        }

        return $this->repository->activate($typeVehicle);
    }

    public function getActiveForSelect()
    {
        return $this->repository->getActiveForSelect();
    }
}