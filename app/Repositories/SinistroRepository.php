<?php

namespace App\Repositories;

use App\Models\AndamentoSinistro;
use App\Models\AnexoSinistro;
use App\Models\Pessoa;
use App\Models\Sinistro;
use App\Models\SinistroVeiculo;
use App\Models\SubRubrica;
use App\Models\Veiculo;
use Illuminate\Support\Facades\DB;

class SinistroRepository
{
    public function paginate(
        array $filters = [],
        int $perPage = 15
    ) {
        return Sinistro::query()
            ->join(
                'tb_Pessoa',
                'tb_Pessoa.idPessoa',
                '=',
                'tb_Sinistro.idPessoa'
            )
            ->leftJoin(
                'tb_PessoaF',
                'tb_PessoaF.idPessoa',
                '=',
                'tb_Pessoa.idPessoa'
            )
            ->leftJoin(
                'tb_PessoaJ',
                'tb_PessoaJ.idPessoa',
                '=',
                'tb_Pessoa.idPessoa'
            )
            ->where('tb_Sinistro.Status', 1)
            ->when(
                trim((string) ($filters['search'] ?? '')),
                function ($query, $search) {
                    $query->where(function ($q) use ($search) {
                        if (ctype_digit($search)) {
                            $q->orWhere(
                                'tb_Sinistro.idSinistro',
                                (int) $search
                            );
                        }

                        $q->orWhere(
                            'tb_Pessoa.Nome',
                            'like',
                            "%{$search}%"
                        )
                        ->orWhere(
                            'tb_PessoaF.Sobrenome',
                            'like',
                            "%{$search}%"
                        )
                        ->orWhere(
                            'tb_PessoaJ.RazaoSocial',
                            'like',
                            "%{$search}%"
                        )
                        ->orWhereExists(function ($sub) use ($search) {
                            $sub->selectRaw(1)
                                ->from('sys_SinistroVeiculo')
                                ->join(
                                    'tb_Veiculo',
                                    'tb_Veiculo.idVeiculo',
                                    '=',
                                    'sys_SinistroVeiculo.idVeiculo'
                                )
                                ->whereColumn(
                                    'sys_SinistroVeiculo.idSinistro',
                                    'tb_Sinistro.idSinistro'
                                )
                                ->where(
                                    'tb_Veiculo.Placa',
                                    'like',
                                    "%{$search}%"
                                );
                        });
                    });
                }
            )
            ->select([
                'tb_Sinistro.idSinistro as idsinister',
                'tb_Sinistro.DataSinistro as datesinister',
                'tb_Sinistro.DataI as datei',
                'tb_Sinistro.DataF as datef',
                'tb_Sinistro.idPessoa as idperson',
                'tb_Pessoa.Nome as firstname',
                'tb_Pessoa.TipoPessoa as typeperson',
                'tb_PessoaF.Sobrenome as lastname',
                'tb_PessoaJ.RazaoSocial as rs',
            ])
            ->orderByDesc('tb_Sinistro.idSinistro')
            ->paginate($perPage);
    }

    /**
     * Placas dos sinistros informados, agrupadas por idSinistro.
     */
    public function getBoardsBySinisters(array $idsSinistro)
    {
        if (empty($idsSinistro)) {
            return collect();
        }

        return SinistroVeiculo::query()
            ->join(
                'tb_Veiculo',
                'tb_Veiculo.idVeiculo',
                '=',
                'sys_SinistroVeiculo.idVeiculo'
            )
            ->whereIn(
                'sys_SinistroVeiculo.idSinistro',
                $idsSinistro
            )
            ->select([
                'sys_SinistroVeiculo.idSinistro as idsinister',
                'tb_Veiculo.idVeiculo as idvehicle',
                'tb_Veiculo.Placa as board',
                'tb_Veiculo.Chassi as frame',
                'sys_SinistroVeiculo.TipoSinistro as sinistertype',
            ])
            ->orderBy('sys_SinistroVeiculo.idSinistroVeiculo')
            ->get()
            ->groupBy('idsinister');
    }

    /*
     * ------------------------------------------------------------
     * VISUALIZAR / EDITAR
     * ------------------------------------------------------------
     */

    public function find(int $idSinistro)
    {
        return Sinistro::query()
            ->leftJoin(
                'tb_Pessoa',
                'tb_Pessoa.idPessoa',
                '=',
                'tb_Sinistro.idPessoa'
            )
            ->leftJoin(
                'tb_PessoaF',
                'tb_PessoaF.idPessoa',
                '=',
                'tb_Pessoa.idPessoa'
            )
            ->leftJoin(
                'tb_PessoaJ',
                'tb_PessoaJ.idPessoa',
                '=',
                'tb_Pessoa.idPessoa'
            )
            ->where('tb_Sinistro.idSinistro', $idSinistro)
            ->select([
                'tb_Sinistro.idSinistro as idsinister',
                'tb_Sinistro.DataSinistro as datesinister',
                'tb_Sinistro.DataI as datei',
                'tb_Sinistro.DataF as datef',
                'tb_Sinistro.Status as status',
                'tb_Sinistro.idPessoa as idperson',
                'tb_Pessoa.Nome as firstname',
                'tb_Pessoa.TipoPessoa as typeperson',
                'tb_PessoaF.Sobrenome as lastname',
                'tb_PessoaJ.RazaoSocial as rs',
            ])
            ->first();
    }

    public function updateSinister(
        int $idSinistro,
        array $data
    ): bool {
        $sinister = Sinistro::find($idSinistro);

        if (!$sinister) {
            return false;
        }

        $sinister->fill($data)->save();

        return true;
    }

    /**
     * Andamentos ativos (AndamentoSinistro_model->getAll).
     */
    public function getProgress(int $idSinistro): array
    {
        return AndamentoSinistro::query()
            ->where('idSinistro', $idSinistro)
            ->where('Status', 1)
            ->orderBy('Data')
            ->orderBy('idAndamentoSinistro')
            ->get()
            ->map(function ($progress) {
                return [
                    'idprogress' => $progress->idAndamentoSinistro,
                    'description' => $progress->Descricao,
                    'date' => $progress->Data,
                    'title' => $progress->Titulo,
                    'typeprogress' => $progress->TipoAndamento,
                ];
            })
            ->toArray();
    }

    /**
     * Anexos de vários andamentos, agrupados por idAndamentoSinistro.
     */
    public function getAnnexesByProgress(array $idsProgress)
    {
        if (empty($idsProgress)) {
            return collect();
        }

        return AnexoSinistro::query()
            ->whereIn('idAndamentoSinistro', $idsProgress)
            ->orderBy('idAnexoSinistro')
            ->get()
            ->map(function ($annex) {
                return [
                    'id' => $annex->idAnexoSinistro,
                    'idprogress' => $annex->idAndamentoSinistro,
                    'type' => $annex->Tipo,
                    'file' => $annex->Arquivo,
                    'thumb' => $annex->Thumb,
                ];
            })
            ->groupBy('idprogress');
    }

    /*
     * ------------------------------------------------------------
     * ANDAMENTOS
     * ------------------------------------------------------------
     */

    public function findProgress(
        int $idSinistro,
        int $idProgress
    ): ?AndamentoSinistro {
        return AndamentoSinistro::query()
            ->where('idSinistro', $idSinistro)
            ->where('idAndamentoSinistro', $idProgress)
            ->first();
    }

    public function changeProgressStatus(
        int $idProgress,
        int $status
    ): bool {
        return AndamentoSinistro::where(
            'idAndamentoSinistro',
            $idProgress
        )->update([
            'Status' => $status,
        ]) > 0;
    }

    public function finishSinister(
        int $idSinistro,
        string $date
    ): void {
        Sinistro::where('idSinistro', $idSinistro)
            ->update([
                'DataF' => $date,
            ]);
    }

    public function createAnnex(array $data): AnexoSinistro
    {
        return AnexoSinistro::create($data);
    }

    /*
     * ------------------------------------------------------------
     * CADASTRO
     * ------------------------------------------------------------
     */

    /**
     * Veículo pela placa exata (Sinistro_model->getVehicle).
     * Se houver placa repetida, prioriza o veículo ativo mais recente.
     */
    public function findVehicleByBoard(string $board)
    {
        return Veiculo::query()
            ->where('Placa', $board)
            ->orderByDesc('Status')
            ->orderByDesc('idVeiculo')
            ->select([
                'idVeiculo as idvehicle',
                'Placa as board',
            ])
            ->first();
    }

    /**
     * Todos os veículos do associado, como no sistema antigo.
     */
    public function getVehiclesByPerson(int $idPessoa)
    {
        return Veiculo::query()
            ->where('idPessoa', $idPessoa)
            ->orderBy('idVeiculo')
            ->select([
                'idVeiculo as idvehicle',
                'Placa as board',
            ])
            ->get();
    }

    /**
     * Data do último sinistro do veículo (Sinistro_model->getSinistro).
     */
    public function getLastSinisterDate(int $idVeiculo): ?string
    {
        return Sinistro::query()
            ->join(
                'sys_SinistroVeiculo',
                'sys_SinistroVeiculo.idSinistro',
                '=',
                'tb_Sinistro.idSinistro'
            )
            ->where('sys_SinistroVeiculo.idVeiculo', $idVeiculo)
            ->orderByDesc('tb_Sinistro.DataSinistro')
            ->value('tb_Sinistro.DataSinistro');
    }

    /**
     * Associado teve sinistro (tipo "Sinistro") nos 12 meses
     * anteriores à data informada (Sinistro_model->getSinistroAssociado).
     */
    public function hasSinisterInPeriod(
        int $idPessoa,
        string $from,
        string $to
    ): bool {
        return Sinistro::query()
            ->join(
                'sys_SinistroVeiculo',
                'sys_SinistroVeiculo.idSinistro',
                '=',
                'tb_Sinistro.idSinistro'
            )
            ->join(
                'tb_Veiculo',
                'tb_Veiculo.idVeiculo',
                '=',
                'sys_SinistroVeiculo.idVeiculo'
            )
            ->where('tb_Veiculo.idPessoa', $idPessoa)
            ->where('tb_Sinistro.Status', 1)
            ->where('sys_SinistroVeiculo.TipoSinistro', 1)
            ->where('tb_Sinistro.DataSinistro', '>=', $from)
            ->where('tb_Sinistro.DataSinistro', '<=', $to)
            ->exists();
    }

    public function findPerson(int $idPessoa)
    {
        return Pessoa::query()
            ->leftJoin(
                'tb_PessoaF',
                'tb_PessoaF.idPessoa',
                '=',
                'tb_Pessoa.idPessoa'
            )
            ->where('tb_Pessoa.idPessoa', $idPessoa)
            ->select([
                'tb_Pessoa.idPessoa as idperson',
                'tb_Pessoa.Nome as firstname',
                'tb_Pessoa.TipoPessoa as typeperson',
                'tb_PessoaF.Sobrenome as lastname',
            ])
            ->first();
    }

    public function getBoardsByIds(array $idsVeiculo)
    {
        return Veiculo::query()
            ->whereIn('idVeiculo', $idsVeiculo)
            ->pluck('Placa', 'idVeiculo');
    }

    public function createSinister(array $data): Sinistro
    {
        return Sinistro::create($data);
    }

    public function createSinisterVehicles(
        int $idSinistro,
        array $boards
    ): void {
        SinistroVeiculo::insert(
            array_map(fn ($board) => [
                'idSinistro' => $idSinistro,
                'idVeiculo' => (int) $board['idvehicle'],
                'TipoSinistro' => (int) $board['sinistertype'],
            ], $boards)
        );
    }

    public function createProgress(array $data): AndamentoSinistro
    {
        return AndamentoSinistro::create($data);
    }

    public function createSubRubrica(array $data): SubRubrica
    {
        return SubRubrica::create($data);
    }

    /**
     * Associados usados na foto do rateio (Rateio_model->CreateImg).
     */
    public function getRateioAssociates()
    {
        return DB::table('tb_Pessoa')
            ->where('tb_Pessoa.Status', 1)
            ->where('tb_Pessoa.idTipoPermissao', 2)
            ->select([
                'tb_Pessoa.idPessoa as idperson',
                'tb_Pessoa.Nome as name',
                'tb_Pessoa.TipoPessoa as typeperson',
                DB::raw('(SELECT Sobrenome FROM tb_PessoaF WHERE tb_PessoaF.idPessoa = tb_Pessoa.idPessoa) as lastname'),
                DB::raw('(SELECT RazaoSocial FROM tb_PessoaJ WHERE tb_PessoaJ.idPessoa = tb_Pessoa.idPessoa) as rs'),
                DB::raw('(SELECT SUM(tb_Veiculo.Quota) FROM tb_Veiculo WHERE tb_Veiculo.idPessoa = tb_Pessoa.idPessoa AND tb_Veiculo.Status = 1) as totalquota'),
            ])
            ->orderBy('name')
            ->get();
    }

    /**
     * Veículos usados na foto do rateio (Rateio_model->CreateImg).
     */
    public function getRateioVehicles()
    {
        return DB::table('tb_Veiculo')
            ->join(
                'tb_Pessoa',
                'tb_Pessoa.idPessoa',
                '=',
                'tb_Veiculo.idPessoa'
            )
            ->leftJoin(
                'tb_Fipe',
                'tb_Veiculo.idVeiculo',
                '=',
                'tb_Fipe.idVeiculo'
            )
            ->where('tb_Pessoa.Status', 1)
            ->where('tb_Pessoa.idTipoPermissao', 2)
            ->where('tb_Veiculo.Status', 1)
            ->where('tb_Veiculo.Cover', 1)
            ->select([
                'tb_Veiculo.idVeiculo as idboard',
                'tb_Veiculo.Placa as board',
                'tb_Veiculo.idPessoa as idperson',
                'tb_Veiculo.TaxaAdministrativa as admintax',
                'tb_Veiculo.Mensalidade as monthly',
                'tb_Veiculo.Quota as quota',
                'tb_Veiculo.Valor as value',
                'tb_Fipe.PrecoNoventa as fipe',
            ])
            ->orderBy('tb_Pessoa.idPessoa')
            ->get();
    }

    public function createRateioImage(
        int $idSinistro,
        string $image
    ): void {
        DB::table('sys_ImagemRateio')->insert([
            'idSinistro' => $idSinistro,
            'Imagem' => $image,
        ]);
    }

    public function findSinister(int $idSinistro): ?Sinistro
    {
        return Sinistro::find($idSinistro);
    }

    public function changeStatus(
        int $idSinistro,
        int $status
    ): bool {
        return Sinistro::where('idSinistro', $idSinistro)
            ->update([
                'Status' => $status,
            ]) > 0;
    }
}
