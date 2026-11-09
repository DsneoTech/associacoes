<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;

class HomeRepository
{
    /**
     * Links das permissões do perfil (sys_ModuloPermissao),
     * usados para mostrar ou esconder cartões, como no antigo.
     */
    public function permissionLinks(int $idTipoPermissao): array
    {
        return DB::table('sys_Permissao')
            ->join('sys_ModuloPermissao', 'sys_ModuloPermissao.idModuloPermissao', '=', 'sys_Permissao.idModuloPermissao')
            ->where('sys_Permissao.idTipoPermissao', $idTipoPermissao)
            ->pluck('sys_ModuloPermissao.Link')
            ->all();
    }

    /**
     * Associados ativos com pelo menos um veículo ativo
     * (Usuario_model->getHome / getCounterAssociates).
     *
     * @param int|null $personType 1 física, 2 jurídica, null todos
     */
    public function totalAssociates(?int $personType = null): int
    {
        return DB::table('tb_Pessoa')
            ->where('tb_Pessoa.idTipoPermissao', 2)
            ->where('tb_Pessoa.Status', 1)
            ->when($personType, fn ($q, $type) => $q->where('tb_Pessoa.TipoPessoa', $type))
            ->whereExists(function ($query) {
                $query->selectRaw(1)
                    ->from('tb_Veiculo')
                    ->whereColumn('tb_Veiculo.idPessoa', 'tb_Pessoa.idPessoa')
                    ->where('tb_Veiculo.Status', 1);
            })
            ->count();
    }

    /**
     * Motoristas ativos (permissão 3).
     */
    public function totalDrivers(): int
    {
        return DB::table('tb_Pessoa')
            ->where('idTipoPermissao', 3)
            ->where('Status', 1)
            ->count();
    }

    /**
     * Veículos ativos de pessoas ativas, com os detalhes do antigo
     * (Usuario_model->getCounterVehicles).
     */
    public function vehicleCounters(): array
    {
        $row = DB::table('tb_Veiculo')
            ->join('tb_Pessoa', 'tb_Pessoa.idPessoa', '=', 'tb_Veiculo.idPessoa')
            ->where('tb_Veiculo.Status', 1)
            ->where('tb_Pessoa.Status', 1)
            ->selectRaw('COUNT(*) as total')
            ->selectRaw('SUM(CASE WHEN tb_Veiculo.Combustivel <> 6 THEN 1 ELSE 0 END) as withengine')
            ->selectRaw('SUM(CASE WHEN tb_Veiculo.Combustivel <> 6 AND tb_Veiculo.Cover = 0 THEN 1 ELSE 0 END) as withenginenocover')
            ->selectRaw('SUM(CASE WHEN tb_Veiculo.Combustivel = 6 THEN 1 ELSE 0 END) as noengine')
            ->selectRaw('SUM(CASE WHEN tb_Veiculo.Combustivel = 6 AND tb_Veiculo.TaxaAdministrativa <> 0 THEN 1 ELSE 0 END) as noenginewithtax')
            ->selectRaw('SUM(CASE WHEN tb_Veiculo.Combustivel = 6 AND tb_Veiculo.Cover = 0 THEN 1 ELSE 0 END) as noenginenocover')
            ->selectRaw('SUM(CASE WHEN tb_Veiculo.VeiculoComBloqueador = 1 THEN 1 ELSE 0 END) as withblocker')
            ->first();

        return array_map('intval', (array) $row);
    }

    /**
     * Sinistros ativos ainda não encerrados.
     */
    public function openSinisters(): int
    {
        return DB::table('tb_Sinistro')
            ->where('Status', 1)
            ->whereNull('DataF')
            ->count();
    }

    /**
     * Eventos ativos ainda não encerrados (Usuario_model->getHome).
     */
    public function openEvents(): int
    {
        return DB::table('tb_Evento')
            ->where('Status', 1)
            ->whereNull('DataF')
            ->count();
    }

    /**
     * Vistorias concluídas no período.
     */
    public function inspectionsBetween(string $start, string $end): int
    {
        return DB::table('tb_Vistoria')
            ->where('PreCadastro', 0)
            ->whereBetween('Data', [$start, $end])
            ->count();
    }

    /**
     * Pré-cadastros de vistoria ainda não concluídos.
     */
    public function pendingInspections(): int
    {
        return DB::table('tb_Vistoria')
            ->where('PreCadastro', 1)
            ->count();
    }

    /**
     * Associados e sócios ativos que fazem aniversário hoje
     * (Pessoa_model->getBday), com o primeiro telefone cadastrado.
     */
    public function birthdaysToday(int $month, int $day)
    {
        return DB::table('tb_Pessoa')
            ->leftJoin('tb_PessoaF', 'tb_PessoaF.idPessoa', '=', 'tb_Pessoa.idPessoa')
            ->leftJoin('tb_PessoaJ', 'tb_PessoaJ.idPessoa', '=', 'tb_Pessoa.idPessoa')
            ->where('tb_Pessoa.Status', 1)
            ->whereIn('tb_Pessoa.idTipoPermissao', [2, 4])
            ->whereMonth('tb_Pessoa.DataNascimento', $month)
            ->whereDay('tb_Pessoa.DataNascimento', $day)
            ->orderBy('tb_Pessoa.Nome')
            ->select([
                'tb_Pessoa.idPessoa as idperson',
                'tb_Pessoa.idTipoPermissao as permission',
                'tb_Pessoa.TipoPessoa as typeperson',
                'tb_Pessoa.Nome as firstname',
                'tb_PessoaF.Sobrenome as lastname',
                'tb_PessoaJ.RazaoSocial as rs',
                DB::raw("(SELECT c.Numero FROM tb_Contato c WHERE c.idPessoa = tb_Pessoa.idPessoa AND c.Numero IS NOT NULL AND c.Numero <> '' ORDER BY c.idContato LIMIT 1) as phone"),
            ])
            ->get();
    }

    /**
     * Veículo pela placa (sem traço, sem diferenciar maiúsculas).
     * Se houver placa repetida, prioriza o ativo mais recente.
     */
    public function findVehicleByBoard(string $board)
    {
        return DB::table('tb_Veiculo')
            ->leftJoin('tb_Pessoa', 'tb_Pessoa.idPessoa', '=', 'tb_Veiculo.idPessoa')
            ->leftJoin('tb_PessoaF', 'tb_PessoaF.idPessoa', '=', 'tb_Pessoa.idPessoa')
            ->leftJoin('tb_PessoaJ', 'tb_PessoaJ.idPessoa', '=', 'tb_Pessoa.idPessoa')
            ->leftJoin('tb_Cidade', 'tb_Cidade.idCidade', '=', 'tb_Pessoa.idCidade')
            ->leftJoin('tb_Estado', 'tb_Estado.idEstado', '=', 'tb_Cidade.idEstado')
            ->leftJoin('tb_ModeloVeiculo', 'tb_ModeloVeiculo.idModeloVeiculo', '=', 'tb_Veiculo.idModeloVeiculo')
            ->leftJoin('tb_MarcaVeiculo', 'tb_MarcaVeiculo.idMarcaVeiculo', '=', 'tb_ModeloVeiculo.idMarcaVeiculo')
            ->leftJoin('tb_TipoVeiculo', 'tb_TipoVeiculo.idTipoVeiculo', '=', 'tb_Veiculo.idTipoVeiculo')
            ->whereRaw("REPLACE(UPPER(tb_Veiculo.Placa), '-', '') = ?", [$board])
            ->orderByDesc('tb_Veiculo.Status')
            ->orderByDesc('tb_Veiculo.idVeiculo')
            ->select([
                'tb_Veiculo.idVeiculo as idvehicle',
                'tb_Veiculo.Placa as board',
                'tb_Veiculo.Status as status',
                'tb_Veiculo.Cover as cover',
                'tb_Veiculo.Cor as color',
                'tb_Veiculo.AnoFabricacao as yearmanufacture',
                'tb_Veiculo.AnoModelo as yearmodel',
                'tb_MarcaVeiculo.Descricao as brand',
                'tb_ModeloVeiculo.Descricao as model',
                'tb_TipoVeiculo.Descricao as type',
                'tb_Pessoa.Nome as firstname',
                'tb_PessoaF.Sobrenome as lastname',
                'tb_PessoaJ.RazaoSocial as rs',
                'tb_Pessoa.Status as personstatus',
                'tb_Cidade.Nome as city',
                'tb_Estado.Uf as uf',
            ])
            ->first();
    }
}
