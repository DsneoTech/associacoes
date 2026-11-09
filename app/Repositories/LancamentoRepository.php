<?php

namespace App\Repositories;

use App\Models\ItemLancamento;
use App\Models\Lancamento;
use App\Models\Movimento;
use App\Models\Rubrica;
use App\Models\SubRubrica;
use Illuminate\Support\Facades\DB;

class LancamentoRepository
{
    /**
     * Lançamentos ativos com total e parcelas (Lancamentos_model->getAll).
     */
    public function paginate(
        array $filters = [],
        int $perPage = 15
    ) {
        return Lancamento::query()
            ->where('tb_Lancamentos.Status', 1)
            ->when(
                trim((string) ($filters['search'] ?? '')),
                function ($query, $search) {
                    $query->where(function ($q) use ($search) {
                        if (ctype_digit($search)) {
                            $q->orWhere(
                                'tb_Lancamentos.idLancamentos',
                                (int) $search
                            );
                        }

                        $q->orWhere(
                            'tb_Lancamentos.DescricaoGeral',
                            'like',
                            "%{$search}%"
                        );

                        $date = $this->searchDate($search);

                        if ($date) {
                            $q->orWhere(
                                'tb_Lancamentos.DataLancamento',
                                $date
                            );
                        }
                    });
                }
            )
            ->select([
                'tb_Lancamentos.idLancamentos as idrelease',
                'tb_Lancamentos.TipoLancamento as typerelease',
                'tb_Lancamentos.DescricaoGeral as generaldescription',
                'tb_Lancamentos.DataLancamento as daterelease',
                DB::raw('(SELECT SUM(i.Valor) FROM tb_ItensLancamento i WHERE i.idLancamentos = tb_Lancamentos.idLancamentos AND i.Status = 1) as totalrelease'),
                DB::raw('(SELECT COUNT(i.idItensLancamento) FROM tb_ItensLancamento i WHERE i.idLancamentos = tb_Lancamentos.idLancamentos AND i.Status = 1) as totalparcels'),
                DB::raw('(SELECT COUNT(i.idItensLancamento) FROM tb_ItensLancamento i WHERE i.idLancamentos = tb_Lancamentos.idLancamentos AND i.Status = 1 AND i.SituacaoItem = 2) as totalquitparcels'),
            ])
            ->orderByDesc('tb_Lancamentos.idLancamentos')
            ->paginate($perPage);
    }

    /*
     * ------------------------------------------------------------
     * VISUALIZAR / EDITAR
     * ------------------------------------------------------------
     */

    /**
     * Lançamento ativo (Lancamentos_model->getOne).
     */
    public function find(int $idLancamento)
    {
        return Lancamento::query()
            ->where('idLancamentos', $idLancamento)
            ->where('Status', 1)
            ->select([
                'idLancamentos as idrelease',
                'DataLancamento as daterelease',
                'DescricaoGeral as generaldescription',
                'TipoLancamento as typerelease',
            ])
            ->first();
    }

    /**
     * Itens ativos do lançamento (ItensLancamento_model->getAll).
     */
    public function getItems(int $idLancamento)
    {
        return ItemLancamento::query()
            ->leftJoin('tb_SubRubrica', 'tb_SubRubrica.idSubRubrica', '=', 'tb_ItensLancamento.idSubRubrica')
            ->leftJoin('tb_Rubrica', 'tb_Rubrica.idRubrica', '=', 'tb_SubRubrica.idRubrica')
            ->leftJoin('tb_Movimento', 'tb_Movimento.idMovimento', '=', 'tb_ItensLancamento.idMovimento')
            ->where('tb_ItensLancamento.idLancamentos', $idLancamento)
            ->where('tb_ItensLancamento.Status', 1)
            ->orderBy('tb_ItensLancamento.idItensLancamento')
            ->get([
                'tb_ItensLancamento.idItensLancamento as id',
                'tb_ItensLancamento.SituacaoItem as itemstatus',
                'tb_ItensLancamento.Valor as value',
                'tb_ItensLancamento.NumeroPagamento as paynumber',
                'tb_ItensLancamento.idMovimento as idmovement',
                'tb_Movimento.Descricao as descriptionmovement',
                'tb_ItensLancamento.idSubRubrica as idsubrubric',
                'tb_SubRubrica.Descricao as descriptionsubrubric',
                'tb_Rubrica.idRubrica as idrubric',
                'tb_Rubrica.Descricao as descriptionrubric',
                'tb_ItensLancamento.Observacao as obs',
                'tb_ItensLancamento.Multa as mulct',
                'tb_ItensLancamento.Desconto as discount',
                'tb_ItensLancamento.DataVencimento as duedate',
                'tb_ItensLancamento.DataQuitacao as paydate',
            ]);
    }

    /**
     * Situação dos itens ativos do lançamento, por id.
     */
    public function getItemStatuses(int $idLancamento)
    {
        return ItemLancamento::query()
            ->where('idLancamentos', $idLancamento)
            ->where('Status', 1)
            ->pluck('SituacaoItem', 'idItensLancamento');
    }

    public function updateEntry(int $idLancamento, array $data): void
    {
        Lancamento::where('idLancamentos', $idLancamento)->update($data);
    }

    public function updateItem(int $idItem, array $data): void
    {
        ItemLancamento::where('idItensLancamento', $idItem)->update($data);
    }

    public function deactivateItems(array $idsItem): void
    {
        if (empty($idsItem)) {
            return;
        }

        ItemLancamento::whereIn('idItensLancamento', $idsItem)
            ->update(['Status' => 0]);
    }

    /*
     * ------------------------------------------------------------
     * CADASTRO
     * ------------------------------------------------------------
     */

    /**
     * Rubricas ativas (Rubrica_model->search).
     */
    public function getRubrics()
    {
        return Rubrica::query()
            ->where('Status', 1)
            ->orderBy('Descricao')
            ->get(['idRubrica as id', 'Descricao as description']);
    }

    /**
     * Subrubricas ativas da rubrica (Subrubrica_model->getAll).
     */
    public function getSubRubrics(int $idRubrica)
    {
        return SubRubrica::query()
            ->where('idRubrica', $idRubrica)
            ->where('Status', 1)
            ->orderBy('Descricao')
            ->get(['idSubRubrica as id', 'Descricao as description']);
    }

    /**
     * Movimentações ativas e habilitadas (Movimento_model->getAll + filtro "able").
     */
    public function getMovements()
    {
        return Movimento::query()
            ->where('Status', 1)
            ->where('Habilitado', 1)
            ->orderBy('idMovimento')
            ->get(['idMovimento as id', 'Descricao as description']);
    }

    /**
     * Rubrica/subrubrica de cada subrubrica informada (para remontar a tela).
     */
    public function getSubRubricInfo(array $idsSubRubrica)
    {
        return SubRubrica::query()
            ->join('tb_Rubrica', 'tb_Rubrica.idRubrica', '=', 'tb_SubRubrica.idRubrica')
            ->whereIn('tb_SubRubrica.idSubRubrica', $idsSubRubrica)
            ->get([
                'tb_SubRubrica.idSubRubrica as id',
                'tb_SubRubrica.Descricao as description',
                'tb_Rubrica.idRubrica as idrubric',
                'tb_Rubrica.Descricao as descriptionrubric',
            ])
            ->keyBy('id');
    }

    public function createEntry(array $data): Lancamento
    {
        return Lancamento::create($data);
    }

    public function createItems(array $items): void
    {
        ItemLancamento::insert($items);
    }

    public function findEntry(int $idLancamento): ?Lancamento
    {
        return Lancamento::find($idLancamento);
    }

    public function changeStatus(
        int $idLancamento,
        int $status
    ): bool {
        return Lancamento::where('idLancamentos', $idLancamento)
            ->update([
                'Status' => $status,
            ]) > 0;
    }

    /**
     * Permite buscar pela data no formato dd/mm/aaaa.
     */
    private function searchDate(string $search): ?string
    {
        if (!preg_match('#^(\d{2})/(\d{2})/(\d{4})$#', $search, $m)) {
            return null;
        }

        return checkdate((int) $m[2], (int) $m[1], (int) $m[3])
            ? "{$m[3]}-{$m[2]}-{$m[1]}"
            : null;
    }
}
