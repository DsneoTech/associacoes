<?php

namespace App\Repositories;

use App\Models\TipoVeiculo;

class TipoVeiculoRepository
{
    public function paginate(array $filters = [], int $perPage = 15)
    {
        return TipoVeiculo::query()
            ->where('Status', 1)
            ->when(
                $filters['search'] ?? null,
                fn ($query, $search) =>
                    $query->where('Descricao', 'like', "%{$search}%")
            )
            ->orderBy('Descricao')
            ->paginate($perPage);
    }

    public function find(int $id): ?TipoVeiculo
    {
        return TipoVeiculo::find($id);
    }

    public function create(array $data): TipoVeiculo
    {
        return TipoVeiculo::create($data);
    }

    public function update(TipoVeiculo $typeVehicle, array $data): bool
    {
        return $typeVehicle->update($data);
    }

    public function deactivate(TipoVeiculo $typeVehicle): bool
    {
        return $typeVehicle->update([
            'Status' => 0,
        ]);
    }

    public function activate(TipoVeiculo $typeVehicle): bool
    {
        return $typeVehicle->update([
            'Status' => 1,
        ]);
    }

    public function getActiveForSelect()
    {
        return TipoVeiculo::where('Status', 1)
            ->orderBy('Descricao')
            ->get();
    }
}