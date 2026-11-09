<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;

class RelatorioRepository
{
    /*
     * ------------------------------------------------------------
     * MENSALIDADE E QUOTA
     * ------------------------------------------------------------
     */

    /**
     * Associados ativos (Pessoa_model->getassociate / getFullAssoc "ATIVOS").
     */
    public function getActiveAssociates()
    {
        return DB::table('tb_Pessoa')
            ->join('tb_Cidade', 'tb_Cidade.idCidade', '=', 'tb_Pessoa.idCidade')
            ->join('tb_Usuario', 'tb_Usuario.idPessoa', '=', 'tb_Pessoa.idPessoa')
            ->join('tb_Estado', 'tb_Estado.idEstado', '=', 'tb_Cidade.idEstado')
            ->leftJoin('tb_PessoaF', 'tb_PessoaF.idPessoa', '=', 'tb_Pessoa.idPessoa')
            ->leftJoin('tb_PessoaJ', 'tb_PessoaJ.idPessoa', '=', 'tb_Pessoa.idPessoa')
            ->where('tb_Pessoa.idTipoPermissao', 2)
            ->where('tb_Pessoa.Status', 1)
            ->orderBy('tb_Pessoa.Nome')
            ->select([
                'tb_Pessoa.idPessoa as idperson',
                'tb_Pessoa.Nome as firstname',
                'tb_PessoaF.Sobrenome as lastname',
                'tb_PessoaJ.RazaoSocial as rs',
            ])
            ->get();
    }

    /**
     * Veículos principais ativos, com motor e com registro na FIPE
     * (Veiculo_model->getVeiculosComMotorDoAssociado).
     */
    public function getMainVehicles()
    {
        return DB::table('tb_Veiculo')
            ->join('tb_ModeloVeiculo', 'tb_ModeloVeiculo.idModeloVeiculo', '=', 'tb_Veiculo.idModeloVeiculo')
            ->join('tb_MarcaVeiculo', 'tb_MarcaVeiculo.idMarcaVeiculo', '=', 'tb_ModeloVeiculo.idMarcaVeiculo')
            ->join('tb_Fipe', 'tb_Fipe.idVeiculo', '=', 'tb_Veiculo.idVeiculo')
            ->where('tb_Veiculo.Status', 1)
            ->where('tb_Veiculo.Combustivel', '!=', 6)
            ->distinct()
            ->orderBy('tb_Veiculo.idVeiculo')
            ->select($this->vehicleColumns([
                'tb_Fipe.CodigoFipe as codfipe',
            ]))
            ->get();
    }

    /**
     * Veículos sem motor (reboques) ativos, com o principal a que estão vinculados.
     */
    public function getTrailers()
    {
        return DB::table('tb_Veiculo')
            ->join('tb_ModeloVeiculo', 'tb_ModeloVeiculo.idModeloVeiculo', '=', 'tb_Veiculo.idModeloVeiculo')
            ->join('tb_MarcaVeiculo', 'tb_MarcaVeiculo.idMarcaVeiculo', '=', 'tb_ModeloVeiculo.idMarcaVeiculo')
            ->where('tb_Veiculo.Status', 1)
            ->where('tb_Veiculo.Combustivel', 6)
            ->orderBy('tb_Veiculo.idVeiculo')
            ->select($this->vehicleColumns([
                DB::raw('(SELECT MIN(v.idPrincipal) FROM tb_VinculaVeiculo v WHERE v.idAnexo = tb_Veiculo.idVeiculo) as idprincipal'),
            ]))
            ->get();
    }

    /*
     * ------------------------------------------------------------
     * SINISTROS (Aproctec/Relatorios_model->sinistros)
     * ------------------------------------------------------------
     */

    public function getActiveSinisters()
    {
        return DB::table('tb_Sinistro')
            ->join('tb_Pessoa', 'tb_Pessoa.idPessoa', '=', 'tb_Sinistro.idPessoa')
            ->leftJoin('tb_PessoaF', 'tb_PessoaF.idPessoa', '=', 'tb_Pessoa.idPessoa')
            ->where('tb_Sinistro.Status', 1)
            ->orderBy('tb_Sinistro.idSinistro')
            ->select([
                'tb_Sinistro.idSinistro as id',
                'tb_Pessoa.Nome as name',
                'tb_PessoaF.Sobrenome as lastname',
                'tb_Sinistro.DataSinistro as datesinister',
                'tb_Sinistro.DataI as datei',
                'tb_Sinistro.DataF as datef',
            ])
            ->get();
    }

    /**
     * Placas e chassis dos sinistros, agrupados por idSinistro.
     */
    public function getSinisterBoards(array $idsSinistro)
    {
        if (!$idsSinistro) {
            return collect();
        }

        return DB::table('sys_SinistroVeiculo')
            ->join('tb_Veiculo', 'tb_Veiculo.idVeiculo', '=', 'sys_SinistroVeiculo.idVeiculo')
            ->whereIn('sys_SinistroVeiculo.idSinistro', $idsSinistro)
            ->orderBy('sys_SinistroVeiculo.idSinistroVeiculo')
            ->select([
                'sys_SinistroVeiculo.idSinistro as idsinister',
                'tb_Veiculo.Placa as board',
                'tb_Veiculo.Chassi as frame',
            ])
            ->get()
            ->groupBy('idsinister');
    }

    /*
     * ------------------------------------------------------------
     * MENSALIDADE SIMPLES (Aprocense/Relatorios_model->mensalidadeSimples)
     * ------------------------------------------------------------
     */

    /**
     * Associados ativos com a soma da mensalidade dos veículos ativos
     * (na Aproctec, a soma da taxa administrativa).
     */
    public function getSimpleMonthly(bool $isAproctec)
    {
        $column = $isAproctec ? 'TaxaAdministrativa' : 'Mensalidade';

        return DB::table('tb_Pessoa')
            ->leftJoin('tb_PessoaF', 'tb_PessoaF.idPessoa', '=', 'tb_Pessoa.idPessoa')
            ->where('tb_Pessoa.Status', 1)
            ->where('tb_Pessoa.idTipoPermissao', 2)
            ->orderBy('tb_Pessoa.Nome')
            ->select([
                'tb_Pessoa.idPessoa as id',
                'tb_Pessoa.Nome as name',
                'tb_PessoaF.Sobrenome as lastname',
                DB::raw("(SELECT SUM(v.{$column}) FROM tb_Veiculo v WHERE v.idPessoa = tb_Pessoa.idPessoa AND v.Status = 1) as monthly"),
            ])
            ->get();
    }

    /*
     * ------------------------------------------------------------
     * BALANCETE FINANCEIRO (Relatorio_model->fluxoCaixaBalancete)
     * ------------------------------------------------------------
     */

    public function getActiveRubrics()
    {
        return DB::table('tb_Rubrica')
            ->where('Status', 1)
            ->orderBy('Descricao')
            ->get(['idRubrica as id', 'Descricao as description']);
    }

    public function getActiveMovements()
    {
        return DB::table('tb_Movimento')
            ->where('Status', 1)
            ->orderBy('idMovimento')
            ->get(['idMovimento as id', 'Descricao as description']);
    }

    public function getDescription(string $table, string $key, int $id): ?string
    {
        return DB::table($table)->where($key, $id)->value('Descricao');
    }

    /**
     * Itens de lançamento ativos pelo vencimento, situação,
     * movimentação e sub rubrica.
     */
    public function getBalanceItems(
        string $dateStart,
        string $dateEnd,
        int $idMovimento,
        int $idSubRubrica,
        int $situacao
    ) {
        return $this->financeItemsQuery()
            ->join('tb_Rubrica', 'tb_Rubrica.idRubrica', '=', 'tb_SubRubrica.idRubrica')
            ->where('tb_ItensLancamento.SituacaoItem', $situacao)
            ->whereBetween('tb_ItensLancamento.DataVencimento', [$dateStart, $dateEnd])
            ->where('tb_ItensLancamento.idMovimento', $idMovimento)
            ->where('tb_ItensLancamento.idSubRubrica', $idSubRubrica)
            ->orderBy('tb_ItensLancamento.DataVencimento')
            ->orderBy('tb_ItensLancamento.idItensLancamento')
            ->get($this->financeColumns());
    }

    /*
     * ------------------------------------------------------------
     * FLUXO DE CAIXA (Relatorio_model->fluxoCaixa)
     * ------------------------------------------------------------
     */

    /**
     * Itens quitados no período (data de quitação) da movimentação.
     */
    public function getCashFlowItems(
        string $dateStart,
        string $dateEnd,
        int $idMovimento
    ) {
        return $this->financeItemsQuery()
            ->where('tb_ItensLancamento.SituacaoItem', 2)
            ->whereBetween('tb_ItensLancamento.DataQuitacao', [$dateStart, $dateEnd])
            ->where('tb_ItensLancamento.idMovimento', $idMovimento)
            ->orderBy('tb_ItensLancamento.DataQuitacao')
            ->orderBy('tb_ItensLancamento.idItensLancamento')
            ->get($this->financeColumns());
    }

    private function financeItemsQuery()
    {
        return DB::table('tb_ItensLancamento')
            ->join('tb_Lancamentos', 'tb_Lancamentos.idLancamentos', '=', 'tb_ItensLancamento.idLancamentos')
            ->join('tb_SubRubrica', 'tb_SubRubrica.idSubRubrica', '=', 'tb_ItensLancamento.idSubRubrica')
            ->where('tb_Lancamentos.Status', 1)
            ->where('tb_ItensLancamento.Status', 1);
    }

    private function financeColumns(): array
    {
        return [
                'tb_ItensLancamento.Valor as value',
                'tb_ItensLancamento.Multa as mulct',
                'tb_ItensLancamento.Desconto as discount',
                'tb_ItensLancamento.DataVencimento as duedate',
                'tb_ItensLancamento.DataQuitacao as paydate',
                'tb_ItensLancamento.NumeroPagamento as paynumber',
                'tb_SubRubrica.Descricao as description',
                'tb_Lancamentos.DescricaoGeral as generaldescription',
                'tb_Lancamentos.TipoLancamento as type',
        ];
    }

    /*
     * ------------------------------------------------------------
     * VEÍCULOS (Relatorio_model->getVehicles, usado pelo front React)
     * ------------------------------------------------------------
     */

    public function getActiveVehicleTypes()
    {
        return DB::table('tb_TipoVeiculo')
            ->where('Status', 1)
            ->orderBy('Descricao')
            ->get(['idTipoVeiculo as id', 'Descricao as description']);
    }

    /**
     * Veículos de associados ativos com os filtros do relatório.
     * Situação: só ativos (padrão), só inativos ou todos.
     * Motor: só com motor, só sem motor ou todos.
     */
    public function getVehiclesReport(array $filters)
    {
        return DB::table('tb_Pessoa')
            ->join('tb_Veiculo', 'tb_Veiculo.idPessoa', '=', 'tb_Pessoa.idPessoa')
            ->join('tb_ModeloVeiculo', 'tb_ModeloVeiculo.idModeloVeiculo', '=', 'tb_Veiculo.idModeloVeiculo')
            ->join('tb_MarcaVeiculo', 'tb_MarcaVeiculo.idMarcaVeiculo', '=', 'tb_ModeloVeiculo.idMarcaVeiculo')
            ->leftJoin('tb_PessoaF', 'tb_PessoaF.idPessoa', '=', 'tb_Pessoa.idPessoa')
            ->leftJoin('tb_PessoaJ', 'tb_PessoaJ.idPessoa', '=', 'tb_Pessoa.idPessoa')
            ->where('tb_Pessoa.Status', 1)
            ->when($filters['status'] !== null, fn ($q) => $q->where('tb_Veiculo.Status', $filters['status']))
            ->when($filters['engine'] === true, fn ($q) => $q->where('tb_Veiculo.Combustivel', '!=', 6))
            ->when($filters['engine'] === false, fn ($q) => $q->where('tb_Veiculo.Combustivel', 6))
            ->when($filters['tracker'], fn ($q) => $q->where('tb_Veiculo.Rastreamento', 1))
            ->when($filters['blocker'], fn ($q) => $q->where('tb_Veiculo.VeiculoComBloqueador', 1))
            ->when($filters['cover'], fn ($q) => $q->where('tb_Veiculo.Cover', 1))
            ->when($filters['vehicletype'], fn ($q, $type) => $q->where('tb_Veiculo.idTipoVeiculo', $type))
            ->orderBy('tb_Pessoa.Nome')
            ->orderBy('tb_Veiculo.Placa')
            ->select([
                'tb_Pessoa.Nome as name',
                'tb_PessoaF.Sobrenome as lastname',
                'tb_PessoaF.Cpf as cpf',
                'tb_PessoaJ.RazaoSocial as rs',
                'tb_PessoaJ.Cnpj as cnpj',
                'tb_Veiculo.Placa as board',
                'tb_Veiculo.Chassi as frame',
                'tb_Veiculo.Renavan as renavan',
                'tb_Veiculo.Valor as value',
                'tb_Veiculo.Cor as color',
                'tb_Veiculo.AnoFabricacao as yearmanufacture',
                'tb_Veiculo.AnoModelo as yearmodel',
                'tb_ModeloVeiculo.Descricao as model',
                'tb_MarcaVeiculo.Descricao as brand',
                DB::raw('(SELECT f.Preco FROM tb_Fipe f WHERE f.idVeiculo = tb_Veiculo.idVeiculo ORDER BY f.idFipe DESC LIMIT 1) as fipe'),
            ])
            ->get();
    }

    /*
     * ------------------------------------------------------------
     * ASSOCIADOS (Relatorio->getAssocList, usado pelo front React)
     * ------------------------------------------------------------
     */

    public function getStates()
    {
        return DB::table('tb_Estado')->orderBy('Nome')->get(['idEstado as id', 'Nome as name']);
    }

    /**
     * Associados (permissão 2) por situação e cidade (Pessoa_model->getFullAssoc),
     * com a soma das quotas dos veículos ativos (Veiculo_model->getTotalQuota).
     *
     * @param int|null $status 1 ativos, 0 desativados, null todos
     */
    public function getAssociatesReport(?int $status, ?int $idCidade)
    {
        return DB::table('tb_Pessoa')
            ->join('tb_Cidade', 'tb_Cidade.idCidade', '=', 'tb_Pessoa.idCidade')
            ->join('tb_Usuario', 'tb_Usuario.idPessoa', '=', 'tb_Pessoa.idPessoa')
            ->join('tb_Estado', 'tb_Estado.idEstado', '=', 'tb_Cidade.idEstado')
            ->leftJoin('tb_PessoaF', 'tb_PessoaF.idPessoa', '=', 'tb_Pessoa.idPessoa')
            ->leftJoin('tb_PessoaJ', 'tb_PessoaJ.idPessoa', '=', 'tb_Pessoa.idPessoa')
            ->where('tb_Pessoa.idTipoPermissao', 2)
            ->when($status !== null, fn ($q) => $q->where('tb_Pessoa.Status', $status))
            ->when($idCidade, fn ($q, $id) => $q->where('tb_Pessoa.idCidade', $id))
            ->orderBy('tb_Pessoa.Nome')
            ->select([
                'tb_Pessoa.idPessoa as idperson',
                'tb_Pessoa.Nome as firstname',
                'tb_PessoaF.Sobrenome as lastname',
                'tb_PessoaJ.RazaoSocial as rs',
                'tb_Cidade.Nome as city',
                'tb_Estado.Uf as uf',
                DB::raw('(SELECT SUM(v.Quota) FROM tb_Veiculo v WHERE v.idPessoa = tb_Pessoa.idPessoa AND v.Status = 1) as totalquota'),
            ])
            ->get();
    }

    /**
     * Contatos das pessoas informadas, agrupados por idPessoa (Contato_model->getall).
     */
    public function getContacts(array $idsPessoa)
    {
        if (!$idsPessoa) {
            return collect();
        }

        return DB::table('tb_Contato')
            ->whereIn('idPessoa', $idsPessoa)
            ->orderBy('idContato')
            ->get(['idPessoa as idperson', 'Nome as name', 'Numero as number', 'Email as email'])
            ->groupBy('idperson');
    }

    /**
     * Sócios ativos de cada pessoa jurídica (PessoaJF_model->getPartners).
     */
    public function getPartners(array $idsPessoa)
    {
        if (!$idsPessoa) {
            return collect();
        }

        return DB::table('sys_PessoaJF')
            ->join('tb_PessoaF', 'tb_PessoaF.idPessoaF', '=', 'sys_PessoaJF.idPessoaF')
            ->join('tb_Pessoa', 'tb_Pessoa.idPessoa', '=', 'tb_PessoaF.idPessoa')
            ->whereIn('sys_PessoaJF.idPessoa', $idsPessoa)
            ->where('tb_Pessoa.Status', 1)
            ->orderBy('tb_Pessoa.Nome')
            ->get([
                'sys_PessoaJF.idPessoa as idcompany',
                'tb_Pessoa.idPessoa as idperson',
                'tb_Pessoa.Nome as firstname',
                'tb_PessoaF.Sobrenome as lastname',
            ])
            ->groupBy('idcompany');
    }

    private function vehicleColumns(array $extra = []): array
    {
        return array_merge([
            'tb_Veiculo.idVeiculo as idvehicle',
            'tb_Veiculo.idPessoa as idperson',
            'tb_Veiculo.Placa as board',
            'tb_MarcaVeiculo.Descricao as brandvehicle',
            'tb_ModeloVeiculo.Descricao as modelvehicle',
            'tb_Veiculo.Mensalidade as monthly',
            'tb_Veiculo.Quota as quota',
            'tb_Veiculo.AnoFabricacao as manufactureyear',
            'tb_Veiculo.AnoModelo as modelyear',
            'tb_Veiculo.TaxaAdministrativa as admintax',
        ], $extra);
    }
}
