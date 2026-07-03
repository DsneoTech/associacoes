<?php

namespace App\Services;

use App\Repositories\PermissaoRepository;
use Illuminate\Support\Facades\DB;

class PermissaoService
{
    public function __construct(
        private PermissaoRepository $repository
    ) {
    }

    public function getProfiles()
    {
        return $this->repository->getProfiles();
    }

    public function getMenu()
    {
        $modules = $this->repository->getModules();

        return $this->groupModules($modules);
    }

    public function find(int $id)
    {
        $profile = $this->repository->findProfile($id);

        if (!$profile) {
            return null;
        }

        $selectedIds = $this->repository->getPermissionIds($id);

        return [
            'id' => $profile->idTipoPermissao,
            'name' => $profile->Descricao,
            'menu' => $this->groupModules($this->repository->getModules(), $selectedIds),
        ];
    }

    public function create(array $data)
    {
        return DB::transaction(function () use ($data) {
            $profile = $this->repository->createProfile([
                'Descricao' => $data['name'],
            ]);

            $moduleIds = $this->extractSelectedModules($data['menu'] ?? []);

            $this->repository->createPermissions(
                $profile->idTipoPermissao,
                $moduleIds
            );

            return $profile;
        });
    }

    public function update(int $id, array $data): bool
    {
        return DB::transaction(function () use ($id, $data) {
            $profile = $this->repository->findProfile($id);

            if (!$profile) {
                return false;
            }

            $this->repository->updateProfile($id, [
                'Descricao' => $data['name'],
            ]);

            $this->repository->deletePermissions($id);

            $moduleIds = $this->extractSelectedModules($data['menu'] ?? []);

            $this->repository->createPermissions($id, $moduleIds);

            return true;
        });
    }

    public function delete(int $id): bool
    {
        return DB::transaction(function () use ($id) {
            $this->repository->deletePermissions($id);

            return $this->repository->deleteProfile($id);
        });
    }

    private function groupModules($modules, array $selectedIds = []): array
    {
        return $modules
            ->groupBy('MenuRaiz')
            ->map(function ($items, $menuRaiz) use ($selectedIds) {
                return [
                    'menuraiz' => $menuRaiz,
                    'submenu' => $items->map(function ($item) use ($selectedIds) {
                        return [
                            'id' => $item->idModuloPermissao,
                            'nome' => $item->SubMenu,
                            'link' => $item->Link,
                            'selected' => in_array($item->idModuloPermissao, $selectedIds),
                        ];
                    })->values()->toArray(),
                ];
            })
            ->values()
            ->toArray();
    }

    private function extractSelectedModules(array $menu): array
    {
        $moduleIds = [];

        foreach ($menu as $root) {
            foreach ($root['submenu'] ?? [] as $submenu) {
                if (!empty($submenu['selected'])) {
                    $moduleIds[] = (int) $submenu['id'];
                }
            }
        }

        // Home / Página inicial, igual ao legado
        $moduleIds[] = 6;
        $moduleIds[] = 9;

        return array_values(array_unique($moduleIds));
    }
}