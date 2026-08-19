<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MenuService
{
    public function getMenu()
    {
        $user = Auth::user();

        if (!$user || !$user->pessoa) {
            return collect();
        }

        $idTipoPermissao = $user->pessoa->idTipoPermissao;

        return DB::table('tb_TipoPermissao')
            ->join('sys_Permissao', 'tb_TipoPermissao.idTipoPermissao', '=', 'sys_Permissao.idTipoPermissao')
            ->join('sys_ModuloPermissao', 'sys_Permissao.idModuloPermissao', '=', 'sys_ModuloPermissao.idModuloPermissao')
            ->where('tb_TipoPermissao.idTipoPermissao', $idTipoPermissao)
            ->where('sys_ModuloPermissao.Visivel', 1)
            ->select([
                'sys_ModuloPermissao.MenuRaiz',
                'sys_ModuloPermissao.SubMenu',
                // 'sys_ModuloPermissao.Link',
                DB::raw("
                    CASE sys_ModuloPermissao.Link

                    WHEN '/permissao-listar' THEN '/permission'
                    WHEN '/permissao-cadastrar' THEN '/permission/create'
                    WHEN '/funcionario-listar' THEN '/employee'
                    WHEN '/funcionario-cadastrar' THEN '/employee/create'
                    WHEN '/motorista-listar' THEN '/motorist'
                    WHEN '/motorista-cadastrar' THEN '/motorist/create'
                    WHEN '/marca-cadastrar' THEN '/marca/create'
                    WHEN '/marca-listar' THEN '/marca'
                    WHEN '/modelo-cadastrar' THEN '/modelo/criar'
                    WHEN '/modelo-listar' THEN '/modelo'
                    WHEN '/tipoveiculo-cadastrar' THEN '/typevehicle/create'
                    WHEN '/tipoveiculo-listar' THEN '/typevehicle'
                    WHEN '/rubrica-cadastrar' THEN '/rubrica/criar'
                    WHEN '/rubrica-listar' THEN '/rubrica'
                    WHEN '/subrubrica-cadastrar' THEN '/subrubrica/create'
                    WHEN '/subrubrica-listar' THEN '/subrubrica'
                    WHEN '/movimento-cadastrar' THEN '/movement/create'
                    WHEN '/movimento-listar' THEN '/movement'
                    WHEN '/associado-cadastrar'
                    THEN '/associate/create'
                    WHEN '/associado-listar'
                    THEN '/associate'
                    WHEN '/associado-listar-desativados'
                    THEN '/associate/disabled'
                    WHEN '/evento-cadastrar'
                    THEN '/event/create'

                    WHEN '/evento-listar'
                    THEN '/event'

                    WHEN '/veiculo-cadastrar'
                    THEN '/vehicle/create'

                    WHEN '/veiculo-listar'
                    THEN '/vehicle'

                    WHEN '/veiculo-listar-desativados'
                    THEN '/vehicle/disabled'

                    WHEN '/atualizar-fipe'
                    THEN '/vehicle/fipe'

                    WHEN '/vistoria-listar'
                    THEN '/overhaul'

                    ELSE sys_ModuloPermissao.Link

                    END as Link
                "),
                'sys_ModuloPermissao.Ordem',
                'sys_ModuloPermissao.idModuloPermissao',
            ])
            ->orderBy('sys_ModuloPermissao.Ordem')
            ->orderBy('sys_ModuloPermissao.MenuRaiz')
            ->orderBy('sys_ModuloPermissao.idModuloPermissao')
            ->get()
            ->groupBy('MenuRaiz');
    }
}