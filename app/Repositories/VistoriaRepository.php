<?php

namespace App\Repositories;

use App\Models\FotoVistoria;
use App\Models\ItemVistoria;
use App\Models\Vistoria;
use App\Models\Vistoriado;
use Illuminate\Support\Facades\DB;

class VistoriaRepository
{
    public function paginate(
        array $filters = [],
        int $perPage = 15
    ) {
        return Vistoria::query()
            ->join(
                'tb_Veiculo',
                'tb_Veiculo.idVeiculo',
                '=',
                'tb_Vistoria.idVeiculo'
            )
            ->join(
                'tb_Pessoa',
                'tb_Pessoa.idPessoa',
                '=',
                'tb_Vistoria.idPessoa'
            )
            ->leftJoin(
                'tb_PessoaF',
                'tb_PessoaF.idPessoa',
                '=',
                'tb_Pessoa.idPessoa'
            )
            ->where(
                'tb_Vistoria.PreCadastro',
                0
            )
            ->when(
                $filters['search'] ?? null,
                function ($query, $search) {
                    $query->where(function ($q) use ($search) {
                        $q->where(
                            'tb_Veiculo.Placa',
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
                        );
                    });
                }
            )
            ->select([
                'tb_Vistoria.idVistoria as idinspection',
                'tb_Vistoria.Data as date',
                'tb_Vistoria.Tipo as typeinspection',
                'tb_Vistoria.Outro as inspectionothers',

                'tb_Veiculo.idVeiculo as idvehicle',
                'tb_Veiculo.Placa as board',

                'tb_Pessoa.Nome as firstname',
                'tb_PessoaF.Sobrenome as lastname',
            ])
            ->orderByDesc(
                'tb_Vistoria.idVistoria'
            )
            ->paginate($perPage);
    }

    public function find(
        int $idInspection
    ): ?Vistoria {
        return Vistoria::with([
            'fotos',
            'itens',
            'veiculo',
            'vistoriador',
        ])
            ->where(
                'idVistoria',
                $idInspection
            )
            ->first();
    }

    public function createPreRegistration(
        int $idVehicle
    ): Vistoria {
        return Vistoria::create([
            'idVeiculo' => $idVehicle,
            'Data' => now()->format('Y-m-d'),
            'PreCadastro' => 1,
        ]);
    }

    public function completeInspection(
        int $idInspection,
        int $idPerson,
        int $type,
        ?string $other
    ): bool {
        return Vistoria::where(
            'idVistoria',
            $idInspection
        )
            ->where(
                'PreCadastro',
                1
            )
            ->update([
                'PreCadastro' => 0,
                'idPessoa' => $idPerson,
                'Tipo' => $type,
                'Outro' =>
                    $type === 9
                        ? $other
                        : null,
            ]) > 0;
    }

    public function deleteInspectionItems(
        int $idInspection
    ): void {
        Vistoriado::where(
            'idVistoria',
            $idInspection
        )->delete();
    }

    public function insertInspectionItems(
        array $items
    ): void {
        if (!empty($items)) {
            Vistoriado::insert($items);
        }
    }

    public function addPhoto(
        int $idInspection,
        string $url,
        ?string $thumb
    ): FotoVistoria {
        return FotoVistoria::create([
            'idVistoria' => $idInspection,
            'Url' => $url,
            'Thumb' => $thumb,
        ]);
    }

    public function getPhotos(
        int $idInspection
    ) {
        return FotoVistoria::where(
            'idVistoria',
            $idInspection
        )->get();
    }

    public function getInspectionItems()
    {
        return ItemVistoria::query()
            ->with('opcoes')
            ->get();
    }

    public function getVehicleData(
        int $idVehicle
    ) {
        return DB::table('tb_Veiculo')
            ->join(
                'tb_TipoVeiculo',
                'tb_Veiculo.idTipoVeiculo',
                '=',
                'tb_TipoVeiculo.idTipoVeiculo'
            )
            ->join(
                'tb_ModeloVeiculo',
                'tb_Veiculo.idModeloVeiculo',
                '=',
                'tb_ModeloVeiculo.idModeloVeiculo'
            )
            ->join(
                'tb_MarcaVeiculo',
                'tb_ModeloVeiculo.idMarcaVeiculo',
                '=',
                'tb_MarcaVeiculo.idMarcaVeiculo'
            )
            ->join(
                'tb_Pessoa',
                'tb_Veiculo.idPessoa',
                '=',
                'tb_Pessoa.idPessoa'
            )
            ->join(
                'tb_Cidade',
                'tb_Veiculo.idCidade',
                '=',
                'tb_Cidade.idCidade'
            )
            ->join(
                'tb_Estado',
                'tb_Cidade.idEstado',
                '=',
                'tb_Estado.idEstado'
            )
            ->where(
                'tb_Veiculo.idVeiculo',
                $idVehicle
            )
            ->select([
                'tb_Veiculo.*',

                'tb_Pessoa.Nome',
                'tb_Pessoa.TipoPessoa',
                'tb_Pessoa.Endereco',
                'tb_Pessoa.Numero',
                'tb_Pessoa.Bairro',
                'tb_Pessoa.CEP as cepperson',

                'tb_Cidade.Nome as descriptioncity',
                'tb_Estado.Nome as descriptionstate',
                'tb_Estado.Uf as uf',

                'tb_TipoVeiculo.Descricao as descriptiontypevehicle',
                'tb_ModeloVeiculo.Descricao as descriptionmodelvehicle',
                'tb_MarcaVeiculo.Descricao as descriptionbrandvehicle',
            ])
            ->first();
    }

    public function getOwnerData(
        int $idPerson
    ): ?object {
        $person = DB::table('tb_Pessoa')
            ->where(
                'idPessoa',
                $idPerson
            )
            ->first();

        if (!$person) {
            return null;
        }

        if ((int) $person->TipoPessoa === 1) {

            return DB::table('tb_Pessoa')
                ->join(
                    'tb_PessoaF',
                    'tb_PessoaF.idPessoa',
                    '=',
                    'tb_Pessoa.idPessoa'
                )
                ->leftJoin(
                    'tb_Cidade',
                    'tb_Cidade.idCidade',
                    '=',
                    'tb_Pessoa.idCidade'
                )
                ->leftJoin(
                    'tb_Estado',
                    'tb_Estado.idEstado',
                    '=',
                    'tb_Cidade.idEstado'
                )
                ->where(
                    'tb_Pessoa.idPessoa',
                    $idPerson
                )
                ->select([
                    'tb_Pessoa.Nome',
                    'tb_PessoaF.Sobrenome',
                    'tb_PessoaF.Cpf as cpfcnpj',
                    'tb_Cidade.Nome as city',
                    'tb_Estado.Uf as uf',
                ])
                ->first();
        }

        return DB::table('tb_Pessoa')
            ->join(
                'tb_PessoaJ',
                'tb_PessoaJ.idPessoa',
                '=',
                'tb_Pessoa.idPessoa'
            )
            ->leftJoin(
                'tb_Cidade',
                'tb_Cidade.idCidade',
                '=',
                'tb_Pessoa.idCidade'
            )
            ->leftJoin(
                'tb_Estado',
                'tb_Estado.idEstado',
                '=',
                'tb_Cidade.idEstado'
            )
            ->where(
                'tb_Pessoa.idPessoa',
                $idPerson
            )
            ->select([
                'tb_Pessoa.Nome',
                'tb_PessoaJ.RazaoSocial',
                'tb_PessoaJ.Cnpj as cpfcnpj',
                'tb_Cidade.Nome as city',
                'tb_Estado.Uf as uf',
            ])
            ->first();
    }

    public function getOwnerPhone(
        int $idPerson
    ): ?string {
        return DB::table('tb_Contato')
            ->where(
                'idPessoa',
                $idPerson
            )
            ->where(
                'TipoContato',
                1
            )
            ->value('numero');
    }
}