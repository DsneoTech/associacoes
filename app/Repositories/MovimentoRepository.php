<?php

namespace App\Repositories;

use App\Models\Movimento;

class MovimentoRepository
{
    public function paginate(array $filters = [], int $perPage = 10)
    {
        return Movimento::query()
            ->where('Status', 1)
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where('Descricao', 'like', "%{$search}%");
            })
            ->select([
                'idMovimento as idmovement',
                'Descricao as description',
                'Habilitado as able',
            ])
            ->orderBy('Descricao')
            ->paginate($perPage);
    }

    public function find(int $id)
    {
        return Movimento::query()
            ->where('Status', 1)
            ->where('idMovimento', $id)
            ->select([
                'idMovimento as idmovement',
                'Descricao as description',
                'Habilitado as able',
            ])
            ->first();
    }

    public function create(array $data): Movimento
    {
        return Movimento::create($data);
    }

    public function update(int $id, array $data): bool
    {
        return Movimento::where('idMovimento', $id)
            ->update($data) > 0;
    }

    public function deactivate(int $id): bool
    {
        return Movimento::where('idMovimento', $id)
            ->update(['Status' => 0]) > 0;
    }

    public function activate(int $id): bool
    {
        return Movimento::where('idMovimento', $id)
            ->update(['Status' => 1]) > 0;
    }

    public function changeAble(int $id, int $able): bool
    {
        return Movimento::where('idMovimento', $id)
            ->update(['Habilitado' => $able]) > 0;
    }
}