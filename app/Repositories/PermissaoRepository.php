<?php

namespace App\Repositories;

use App\Models\ModuloPermissao;
use App\Models\Permissao;
use App\Models\TipoPermissao;
use Illuminate\Support\Facades\DB;

class PermissaoRepository
{
    public function getProfiles()
    {
        return TipoPermissao::query()
            ->where('idTipoPermissao', '>', 4)
            ->orderBy('Descricao')
            ->get();
    }

    public function getModules()
    {
        return ModuloPermissao::query()
            ->where('MenuRaiz', '!=', 'Permissão')
            ->orderBy('Ordem')
            ->orderBy('SubMenu')
            ->get();
    }

    public function findProfile(int $id)
    {
        return TipoPermissao::find($id);
    }

    public function getPermissionIds(int $idTipoPermissao): array
    {
        return Permissao::query()
            ->where('idTipoPermissao', $idTipoPermissao)
            ->pluck('idModuloPermissao')
            ->toArray();
    }

    public function createProfile(array $data): TipoPermissao
    {
        return TipoPermissao::create($data);
    }

    public function updateProfile(int $id, array $data): bool
    {
        return TipoPermissao::where('idTipoPermissao', $id)->update($data) > 0;
    }

    public function deleteProfile(int $id): bool
    {
        return TipoPermissao::where('idTipoPermissao', $id)->delete() > 0;
    }

    public function deletePermissions(int $idTipoPermissao): void
    {
        Permissao::where('idTipoPermissao', $idTipoPermissao)->delete();
    }

    public function createPermissions(int $idTipoPermissao, array $moduleIds): void
    {
        $rows = [];

        foreach ($moduleIds as $moduleId) {
            $rows[] = [
                'idTipoPermissao' => $idTipoPermissao,
                'idModuloPermissao' => $moduleId,
            ];
        }

        if (!empty($rows)) {
            Permissao::insert($rows);
        }
    }
}