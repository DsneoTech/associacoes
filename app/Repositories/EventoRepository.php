<?php

namespace App\Repositories;

use App\Models\AndamentoEvento;
use App\Models\AnexoEvento;
use App\Models\Evento;
use App\Models\Pessoa;
use Illuminate\Support\Facades\DB;

class EventoRepository
{
    public function paginate(
        array $filters = [],
        int $perPage = 10
    ) {
        return Evento::query()
            ->leftJoin(
                'tb_Pessoa',
                'tb_Pessoa.idPessoa',
                '=',
                'tb_Evento.idPessoa'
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
            ->where('tb_Evento.Status', 1)
            ->when(
                $filters['search'] ?? null,
                function ($query, $search) {
                    $query->where(function ($q) use ($search) {
                        $q->where(
                            'tb_Evento.Titulo',
                            'like',
                            "%{$search}%"
                        )
                        ->orWhere(
                            'tb_Evento.Responsavel',
                            'like',
                            "%{$search}%"
                        )
                        ->orWhere(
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
                        );
                    });
                }
            )
            ->select([
                'tb_Evento.idEvento as idevent',
                'tb_Evento.Titulo as title',
                'tb_Evento.TipoEvento as eventtype',
                'tb_Evento.DataEvento as dateevent',
                'tb_Evento.DataI as datei',
                'tb_Evento.DataF as datef',
                'tb_Evento.Responsavel as responsible',
                'tb_Evento.idPessoa as idperson',
                'tb_Pessoa.Nome as firstname',
                'tb_Pessoa.TipoPessoa as typeperson',
                'tb_PessoaF.Sobrenome as lastname',
                'tb_PessoaJ.RazaoSocial as rs',
            ])
            ->orderByDesc('tb_Evento.DataEvento')
            ->orderBy('tb_Evento.DataF')
            ->paginate($perPage);
    }

    public function find(int $idEvento)
    {
        return Evento::query()
            ->leftJoin(
                'tb_Pessoa',
                'tb_Pessoa.idPessoa',
                '=',
                'tb_Evento.idPessoa'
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
            ->where('tb_Evento.idEvento', $idEvento)
            ->select([
                'tb_Evento.idEvento as idevent',
                'tb_Evento.Titulo as title',
                'tb_Evento.TipoEvento as eventtype',
                'tb_Evento.DataEvento as dateevent',
                'tb_Evento.DataI as datei',
                'tb_Evento.DataF as datef',
                'tb_Evento.Status as status',
                'tb_Evento.Responsavel as responsible',
                'tb_Evento.idPessoa as idperson',
                'tb_Pessoa.Nome as firstname',
                'tb_Pessoa.TipoPessoa as typeperson',
                'tb_PessoaF.Sobrenome as lastname',
                'tb_PessoaJ.RazaoSocial as rs',
            ])
            ->first();
    }

    public function createEvent(array $data): Evento
    {
        return Evento::create($data);
    }

    public function updateEvent(
        int $idEvento,
        array $data
    ): bool {
        return Evento::where('idEvento', $idEvento)
            ->update($data) > 0;
    }

    public function changeEventStatus(
        int $idEvento,
        int $status
    ): bool {
        return Evento::where('idEvento', $idEvento)
            ->update([
                'Status' => $status,
            ]) > 0;
    }

    public function finishEvent(
        int $idEvento,
        string $date
    ): bool {
        return Evento::where('idEvento', $idEvento)
            ->update([
                'DataF' => $date,
            ]) > 0;
    }

    public function reopenEvent(int $idEvento): bool
    {
        return Evento::where('idEvento', $idEvento)
            ->update([
                'DataF' => null,
            ]) > 0;
    }

    public function createProgress(array $data): AndamentoEvento
    {
        return AndamentoEvento::create($data);
    }

    public function getProgress(int $idEvento)
    {
        return AndamentoEvento::query()
            ->where('idEvento', $idEvento)
            ->where('Status', 1)
            ->orderBy('Data')
            ->orderBy('idAndamentoEvento')
            ->get()
            ->map(function ($progress) {
                return [
                    'idprogress' => $progress->idAndamentoEvento,
                    'description' => $progress->Descricao,
                    'date' => $progress->Data,
                    'title' => $progress->Titulo,
                    'typeprogress' => $progress->TipoAndamento,
                ];
            })
            ->toArray();
    }

    public function findProgress(int $idProgress): ?AndamentoEvento
    {
        return AndamentoEvento::find($idProgress);
    }

    public function changeProgressStatus(
        int $idProgress,
        int $status
    ): bool {
        return AndamentoEvento::where(
            'idAndamentoEvento',
            $idProgress
        )->update([
            'Status' => $status,
        ]) > 0;
    }

    public function getLastActiveClosingProgress(
        int $idEvento
    ): ?AndamentoEvento {
        return AndamentoEvento::query()
            ->where('idEvento', $idEvento)
            ->where('TipoAndamento', 3)
            ->where('Status', 1)
            ->orderByDesc('idAndamentoEvento')
            ->first();
    }

    public function createAnnex(array $data): AnexoEvento
    {
        return AnexoEvento::create($data);
    }

    public function getAnnexes(int $idProgress): array
    {
        return AnexoEvento::query()
            ->where('idAndamentoEvento', $idProgress)
            ->get()
            ->map(function ($annex) {
                return [
                    'id' => $annex->idAnexoEvento,
                    'type' => $annex->Tipo,
                    'file' => $annex->Arquivo,
                    'thumb' => $annex->Thumb,
                ];
            })
            ->toArray();
    }

    public function findAnnex(int $idAnnex): ?AnexoEvento
    {
        return AnexoEvento::find($idAnnex);
    }

    public function deleteAnnex(int $idAnnex): bool
    {
        return AnexoEvento::where(
            'idAnexoEvento',
            $idAnnex
        )->delete() > 0;
    }

    public function searchAssociates(
        string $search,
        int $limit = 20
    ) {
        return Pessoa::query()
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
            ->where('tb_Pessoa.Status', 1)
            ->whereIn(
                'tb_Pessoa.idTipoPermissao',
                [2, 4]
            )
            ->where(function ($query) use ($search) {
                $query
                    ->where(
                        'tb_Pessoa.Nome',
                        'like',
                        "%{$search}%"
                    )
                    ->orWhere(
                        DB::raw(
                            "CONCAT(
                                tb_Pessoa.Nome,
                                ' ',
                                COALESCE(tb_PessoaF.Sobrenome, '')
                            )"
                        ),
                        'like',
                        "%{$search}%"
                    )
                    ->orWhere(
                        'tb_PessoaJ.RazaoSocial',
                        'like',
                        "%{$search}%"
                    );
            })
            ->select([
                'tb_Pessoa.idPessoa as idperson',
                'tb_Pessoa.Nome as firstname',
                'tb_Pessoa.TipoPessoa as typeperson',
                'tb_PessoaF.Sobrenome as lastname',
                'tb_PessoaJ.RazaoSocial as rs',
            ])
            ->orderBy('tb_Pessoa.Nome')
            ->limit($limit)
            ->get();
    }
}