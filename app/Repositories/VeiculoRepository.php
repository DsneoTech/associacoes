<?php

namespace App\Repositories;

use App\Models\Contato;
use App\Models\Fipe;
use App\Models\Veiculo;
use App\Models\VinculaVeiculo;
use Illuminate\Support\Facades\DB;

class VeiculoRepository
{
    public function paginate(
        array $filters = [],
        int $status = 1,
        int $perPage = 15
    ) {
        return Veiculo::query()
            ->join(
                'tb_Pessoa',
                'tb_Pessoa.idPessoa',
                '=',
                'tb_Veiculo.idPessoa'
            )
            ->join(
                'tb_ModeloVeiculo',
                'tb_ModeloVeiculo.idModeloVeiculo',
                '=',
                'tb_Veiculo.idModeloVeiculo'
            )
            ->join(
                'tb_TipoVeiculo',
                'tb_TipoVeiculo.idTipoVeiculo',
                '=',
                'tb_Veiculo.idTipoVeiculo'
            )

            // PROPRIETÁRIO PF/PJ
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

            // MOTORISTA
            // Sistema antigo: um único motorista por veículo (subselect).
            // Usa o primeiro motorista do veículo para não duplicar linhas.
            ->leftJoinSub(
                DB::table('tb_Motorista')
                    ->selectRaw('idVeiculo, MIN(idMotorista) as idMotorista')
                    ->groupBy('idVeiculo'),
                'MotoristaVeiculo',
                'MotoristaVeiculo.idVeiculo',
                '=',
                'tb_Veiculo.idVeiculo'
            )
            ->leftJoin(
                'tb_Motorista',
                'tb_Motorista.idMotorista',
                '=',
                'MotoristaVeiculo.idMotorista'
            )
            ->leftJoin(
                'tb_Pessoa as PessoaMotorista',
                'PessoaMotorista.idPessoa',
                '=',
                'tb_Motorista.idPessoa'
            )

            ->where(
                'tb_Veiculo.Status',
                $status
            )

            // Sistema antigo: veículos ativos só de proprietários ativos
            ->when(
                $status === 1,
                function ($query) {
                    $query->where('tb_Pessoa.Status', 1);
                }
            )

            ->when(
                $filters['search'] ?? null,
                function ($query, $search) {

                    $query->where(function ($q) use ($search) {

                        $q
                            ->where(
                                'tb_Veiculo.Placa',
                                'like',
                                "%{$search}%"
                            )
                            ->orWhere(
                                'tb_Veiculo.Chassi',
                                'like',
                                "%{$search}%"
                            )
                            ->orWhere(
                                'tb_Veiculo.Renavan',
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
                            )
                            ->orWhere(
                                'tb_ModeloVeiculo.Descricao',
                                'like',
                                "%{$search}%"
                            )

                            // PESQUISA MOTORISTA
                            ->orWhere(
                                'PessoaMotorista.Nome',
                                'like',
                                "%{$search}%"
                            )
                            // O sobrenome do motorista fica em tb_Motorista
                            ->orWhere(
                                'tb_Motorista.Sobrenome',
                                'like',
                                "%{$search}%"
                            );
                    });
                }
            )

            ->select([
                'tb_Veiculo.idVeiculo as idvehicle',
                'tb_Veiculo.Placa as board',
                'tb_Veiculo.Chassi as frame',
                'tb_Veiculo.Renavan as renavan',
                'tb_Veiculo.Combustivel as fuel',
                'tb_Veiculo.AnoFabricacao as manufactureyear',
                'tb_Veiculo.AnoModelo as modelyear',
                'tb_Veiculo.Status as status',
                'tb_Veiculo.idPessoa as idperson',

                'tb_ModeloVeiculo.Descricao as modelvehicle',

                // nome esperado pelo Blade antigo/novo
                'tb_TipoVeiculo.Descricao as descriptiontypevehicle',

                'tb_Pessoa.Nome as firstname',
                'tb_Pessoa.TipoPessoa as typeperson',
                'tb_PessoaF.Sobrenome as lastname',
                'tb_PessoaJ.RazaoSocial as rs',

                 DB::raw("
                    CASE
                        WHEN tb_Pessoa.TipoPessoa = 1
                            THEN TRIM(
                                CONCAT(
                                    COALESCE(tb_Pessoa.Nome, ''),
                                    ' ',
                                    COALESCE(tb_PessoaF.Sobrenome, '')
                                )
                            )
                        ELSE
                            COALESCE(tb_Pessoa.Nome, '')
                    END as namefull
                "),

                // MOTORISTA
                'tb_Motorista.idPessoa as idPessoaMotorist',
                'PessoaMotorista.Nome as motoristName',
                'tb_Motorista.Sobrenome as motoristLastname',
            ])

            ->orderBy('tb_Veiculo.Placa')

            ->paginate($perPage);
    }

    public function find(int $idVehicle)
    {
        return Veiculo::query()
            ->join(
                'tb_Pessoa',
                'tb_Pessoa.idPessoa',
                '=',
                'tb_Veiculo.idPessoa'
            )
            ->join(
                'tb_ModeloVeiculo',
                'tb_ModeloVeiculo.idModeloVeiculo',
                '=',
                'tb_Veiculo.idModeloVeiculo'
            )
            ->join(
                'tb_TipoVeiculo',
                'tb_TipoVeiculo.idTipoVeiculo',
                '=',
                'tb_Veiculo.idTipoVeiculo'
            )
            ->leftJoin(
                'tb_MarcaVeiculo',
                'tb_MarcaVeiculo.idMarcaVeiculo',
                '=',
                'tb_ModeloVeiculo.idMarcaVeiculo'
            )
            ->leftJoin(
                'tb_Cidade',
                'tb_Cidade.idCidade',
                '=',
                'tb_Veiculo.idCidade'
            )
            ->leftJoin(
                'tb_Estado',
                'tb_Estado.idEstado',
                '=',
                'tb_Cidade.idEstado'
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
            ->where(
                'tb_Veiculo.idVeiculo',
                $idVehicle
            )
            ->select([
                'tb_Veiculo.idVeiculo as idvehicle',
                'tb_Veiculo.idPessoa as idperson',

                'tb_Veiculo.idTipoVeiculo as idtypevehicle',
                'tb_Veiculo.idModeloVeiculo as idmodelvehicle',

                'tb_Veiculo.Combustivel as fuel',

                'tb_Veiculo.Placa as board',
                'tb_Veiculo.CategoriaPlaca as categoryboard',

                'tb_Veiculo.NomeDut as namedut',
                'tb_Veiculo.NumeroDut as numberdut',
                'tb_Veiculo.CpfCnpjDut as cpfcnpjdut',

                'tb_Veiculo.Chassi as frame',
                'tb_Veiculo.Renavan as renavan',
                'tb_Veiculo.Cor as color',

                'tb_Veiculo.QtdePortas as qtydoors',
                'tb_Veiculo.Capacidade as capacity',

                'tb_Veiculo.idCidade as idcity',
                'tb_Cidade.nome as cityname',

                'tb_Estado.idEstado as idstate',
                'tb_Estado.nome as statename',

                'tb_Veiculo.NumeroMotor as numbermotor',

                'tb_Veiculo.MarcaCarroceria as brandbody',
                'tb_Veiculo.TipoCarroceria as typebody',
                'tb_Veiculo.MaterialCarroceria as bodymaterial',
                'tb_Veiculo.NumeroCarroceria as numberbody',

                'tb_Veiculo.NumeroCambio as numberexchange',
                'tb_Veiculo.TipoCambio as typeexchange',
                'tb_Veiculo.QtdeMarchas as qtygear',

                'tb_Veiculo.BombaInjetora as injectionpump',
                'tb_Veiculo.Cilindros as cylinders',

                'tb_Veiculo.VeiculoTransformado as transformedvehicle',

                'tb_Veiculo.Obs as obsvehicle',

                'tb_Veiculo.NumeroDocumento as documentnumber',
                'tb_Veiculo.Mensalidade as monthlypayment',
                'tb_Veiculo.Valor as value',
                'tb_Veiculo.Quota as quota',

                'tb_Veiculo.AnoFabricacao as manufactureyear',
                'tb_Veiculo.AnoModelo as modelyear',

                'tb_Veiculo.NumeroAdesivo as adhesivenumber',
                'tb_Veiculo.DataCadastro as registrationdate',

                'tb_Veiculo.Cover as cover',
                'tb_Veiculo.Rastreamento as tracking',

                'tb_Veiculo.TaxaAdministrativa as admintax',

                'tb_Veiculo.NumeroDiferencial as differentialnumber',
                'tb_Veiculo.VeiculoComBloqueador as vehiclewithblocker',
                'tb_Veiculo.CabineMarcada as markedcabin',

                'tb_Veiculo.Status as status',

                'tb_ModeloVeiculo.Descricao as descriptionmodelvehicle',
                'tb_TipoVeiculo.Descricao as descriptiontypevehicle',

                'tb_MarcaVeiculo.idMarcaVeiculo as idbrandvehicle',
                'tb_MarcaVeiculo.Descricao as descriptionbrandvehicle',

                'tb_Pessoa.Nome as firstname',
                'tb_Pessoa.TipoPessoa as typeperson',
                'tb_PessoaF.Sobrenome as lastname',
                'tb_PessoaJ.RazaoSocial as rs',
            ])
            ->first();
    }

    public function create(array $data): Veiculo
    {
        return Veiculo::create($data);
    }

    public function update(
        int $idVehicle,
        array $data
    ): bool {
        return Veiculo::where(
            'idVeiculo',
            $idVehicle
        )
            ->update($data) > 0;
    }

    public function changeStatus(
        int $idVehicle,
        int $status
    ): bool {
        return Veiculo::where(
            'idVeiculo',
            $idVehicle
        )
            ->update([
                'Status' => $status,
            ]) > 0;
    }

    public function boardExists(
        string $board,
        ?int $ignoreId = null
    ): bool {
        return Veiculo::query()
            ->where('Placa', $board)
            ->when(
                $ignoreId,
                fn ($query) =>
                    $query->where(
                        'idVeiculo',
                        '!=',
                        $ignoreId
                    )
            )
            ->exists();
    }

    public function chassisExists(
        string $frame,
        ?int $ignoreId = null
    ): bool {
        return Veiculo::query()
            ->where('Chassi', $frame)
            ->when(
                $ignoreId,
                fn ($query) =>
                    $query->where(
                        'idVeiculo',
                        '!=',
                        $ignoreId
                    )
            )
            ->exists();
    }

    public function renavanExists(
        string $renavan,
        ?int $ignoreId = null
    ): bool {
        return Veiculo::query()
            ->where('Renavan', $renavan)
            ->when(
                $ignoreId,
                fn ($query) =>
                    $query->where(
                        'idVeiculo',
                        '!=',
                        $ignoreId
                    )
            )
            ->exists();
    }

    public function updateOwnerPermission(
        int $idPerson,
        int $permission
    ): void {
        DB::table('tb_Pessoa')
            ->where(
                'idPessoa',
                $idPerson
            )
            ->update([
                'idTipoPermissao' => $permission,
            ]);
    }

    /*
    |--------------------------------------------------------------------------
    | FIPE
    |--------------------------------------------------------------------------
    */

    public function findFipe(
        int $idVehicle
    ): ?Fipe {
        return Fipe::where(
            'idVeiculo',
            $idVehicle
        )->first();
    }

    public function saveFipe(
        int $idVehicle,
        array $data
    ): Fipe {
        return Fipe::updateOrCreate(
            [
                'idVeiculo' => $idVehicle,
            ],
            [
                'CodigoFipe' =>
                    $data['CodigoFipe'] ?? null,

                'AnoModelo' =>
                    $data['AnoModelo'] ?? null,

                'Preco' =>
                    $data['Preco'] ?? null,

                'PrecoNoventa' =>
                    $data['PrecoNoventa'] ?? null,

                'Quota' =>
                    $data['Quota'] ?? null,

                'Referencia' =>
                    $data['Referencia'] ?? null,

                'Name' =>
                    $data['Name'] ?? null,

                'YearModel' =>
                    $data['YearModel'] ?? null,

                'Adicional' =>
                    $data['Adicional'] ?? null,

                'Marca' =>
                    $data['Marca'] ?? null,

                'UltimaAtualizacao' =>
                    $data['UltimaAtualizacao']
                    ?? now()->format('Y-m-d'),
            ]
        );
    }

    public function deleteFipe(
        int $idVehicle
    ): bool {
        return Fipe::where(
            'idVeiculo',
            $idVehicle
        )->delete() > 0;
    }

    public function updateVehicleQuota(
        int $idVehicle,
        int $quota
    ): void {
        Veiculo::where(
            'idVeiculo',
            $idVehicle
        )
            ->update([
                'Quota' => $quota,
            ]);
    }

    /**
     * Sistema antigo (Fipe_model->Atualiza): todos os registros de
     * tb_Fipe de veículos ativos. Os sem código/ano entram e são
     * listados como erro ("falta informação").
     *
     * Diferenças: ignora "Sem Motor" (quota vem do valor) e o que
     * já foi atualizado no mês (a FIPE é mensal).
     */
    public function getVehiclesPendingFipeUpdate(
        int $limit,
        array $skipIds = []
    ) {
        return $this->pendingFipeQuery($skipIds)
            ->select([
                'tb_Veiculo.idVeiculo',
                'tb_Veiculo.Placa',
            ])
            ->orderByRaw(
                'tb_Fipe.UltimaAtualizacao IS NULL DESC'
            )
            ->orderBy(
                'tb_Fipe.UltimaAtualizacao'
            )
            ->orderBy(
                'tb_Veiculo.idVeiculo'
            )
            ->limit($limit)
            ->get();
    }

    public function countVehiclesPendingFipeUpdate(
        array $skipIds = []
    ): int {
        return $this->pendingFipeQuery($skipIds)
            ->distinct()
            ->count('tb_Veiculo.idVeiculo');
    }

    public function getLastFipeUpdate(): ?string
    {
        return DB::table('tb_Fipe')
            ->max('UltimaAtualizacao');
    }

    private function pendingFipeQuery(
        array $skipIds = []
    ) {
        return Veiculo::query()
            ->join(
                'tb_Fipe',
                'tb_Fipe.idVeiculo',
                '=',
                'tb_Veiculo.idVeiculo'
            )
            ->where(
                'tb_Veiculo.Status',
                1
            )
            // Combustível nulo (registros antigos) também entra
            ->where(function ($query) {
                $query
                    ->whereNull('tb_Veiculo.Combustivel')
                    ->orWhere('tb_Veiculo.Combustivel', '!=', 6);
            })
            ->when(
                !empty($skipIds),
                fn ($query) => $query->whereNotIn(
                    'tb_Veiculo.idVeiculo',
                    array_map('intval', $skipIds)
                )
            )
            ->where(function ($query) {
                $query
                    ->whereNull(
                        'tb_Fipe.UltimaAtualizacao'
                    )
                    ->orWhereDate(
                        'tb_Fipe.UltimaAtualizacao',
                        '<',
                        now()->startOfMonth()
                    );
            });
    }

    /*
    |--------------------------------------------------------------------------
    | Veículos vinculados
    |--------------------------------------------------------------------------
    */

    public function getLinkedVehicles(
        int $idVehicle
    ) {
        return VinculaVeiculo::query()
            ->join(
                'tb_Veiculo',
                'tb_Veiculo.idVeiculo',
                '=',
                'tb_VinculaVeiculo.idAnexo'
            )
            ->join(
                'tb_TipoVeiculo',
                'tb_TipoVeiculo.idTipoVeiculo',
                '=',
                'tb_Veiculo.idTipoVeiculo'
            )
            ->where(
                'tb_VinculaVeiculo.idPrincipal',
                $idVehicle
            )
            ->select([
                'tb_VinculaVeiculo.idVinculaVeiculo as idannexvehicle',
                'tb_Veiculo.idVeiculo as idvehicle',
                'tb_Veiculo.Placa as board',
                'tb_Veiculo.Chassi as frame',
                'tb_Veiculo.Renavan as renavan',
                'tb_Veiculo.Status as status',

                'tb_TipoVeiculo.Descricao as descriptiontypevehicle',
            ])
            ->orderBy(
                'tb_Veiculo.Placa'
            )
            ->get();
    }

    public function getParentVehicles(
        int $idVehicle
    ) {
        return VinculaVeiculo::query()
            ->join(
                'tb_Veiculo',
                'tb_Veiculo.idVeiculo',
                '=',
                'tb_VinculaVeiculo.idPrincipal'
            )
            ->where(
                'tb_VinculaVeiculo.idAnexo',
                $idVehicle
            )
            ->select([
                'tb_VinculaVeiculo.idVinculaVeiculo as idannexvehicle',
                'tb_Veiculo.idVeiculo as idvehicle',
                'tb_Veiculo.Placa as board',
            ])
            ->get();
    }

    public function syncLinkedVehicles(
        int $idPrincipal,
        array $vehicles
    ): void {
        $annexIds = collect($vehicles)
            ->pluck('idvehicle')
            ->filter()
            ->map(
                fn ($id) => (int) $id
            )
            ->unique()
            ->values()
            ->toArray();

        $query = VinculaVeiculo::where(
            'idPrincipal',
            $idPrincipal
        );

        if (!empty($annexIds)) {
            $query->whereNotIn(
                'idAnexo',
                $annexIds
            );
        }

        $query->delete();

        foreach ($annexIds as $idAnnex) {
            VinculaVeiculo::firstOrCreate([
                'idPrincipal' => $idPrincipal,
                'idAnexo' => $idAnnex,
            ]);
        }
    }

    public function removePrincipalLinks(
        int $idVehicle
    ): void {
        VinculaVeiculo::where(
            'idPrincipal',
            $idVehicle
        )->delete();
    }

    /*
    |--------------------------------------------------------------------------
    | Motivo de exclusão
    |--------------------------------------------------------------------------
    */

    public function createDisableReason(
        int $idVehicle,
        string $description
    ): void {
        DB::table('tb_MotivoExclusao')
            ->insert([
                'idTipoExclusao' => $idVehicle,
                'descricao' => $description,
                'data' => now()->format('Y-m-d'),
                'tipo' => 2,
                'status' => 1,
            ]);
    }

    public function disableActiveReasons(
        int $idVehicle
    ): void {
        DB::table('tb_MotivoExclusao')
            ->where(
                'idTipoExclusao',
                $idVehicle
            )
            ->where(
                'tipo',
                2
            )
            ->where(
                'status',
                1
            )
            ->update([
                'status' => 0,
            ]);
    }

    public function getDisableReason(
        int $idVehicle
    ) {
        return DB::table('tb_MotivoExclusao')
            ->where(
                'idTipoExclusao',
                $idVehicle
            )
            ->where(
                'tipo',
                2
            )
            ->where(
                'status',
                1
            )
            ->orderByDesc(
                'idMotivoExclusao'
            )
            ->first();
    }

    /**
     * Vistorias do veículo (sistema antigo: Veiculo_model->getVistorias).
     * Só retorna vistorias de veículos ativos.
     */
    public function getInspections(
        int $idVehicle
    ) {
        return DB::table('tb_Vistoria')
            ->join(
                'tb_Veiculo',
                'tb_Veiculo.idVeiculo',
                '=',
                'tb_Vistoria.idVeiculo'
            )
            ->where(
                'tb_Vistoria.idVeiculo',
                $idVehicle
            )
            ->where(
                'tb_Veiculo.Status',
                1
            )
            ->orderBy(
                'tb_Vistoria.idVistoria'
            )
            ->select([
                'tb_Vistoria.idVistoria as idinspection',
            ])
            ->get();
    }

    /**
     * Placas dos veículos que não podem ser anexados:
     * inativos, com motor ou já anexados a outro veículo.
     */
    public function getInvalidAnnexBoards(
        array $annexIds,
        ?int $idPrincipal = null
    ) {
        if (empty($annexIds)) {
            return collect();
        }

        $valid = $this->getAvailableLinkedVehicles($idPrincipal)
            ->pluck('idvehicle')
            ->map(fn ($id) => (int) $id)
            ->all();

        $invalidIds = array_diff(
            array_map('intval', $annexIds),
            $valid
        );

        if (empty($invalidIds)) {
            return collect();
        }

        return DB::table('tb_Veiculo')
            ->whereIn('idVeiculo', $invalidIds)
            ->pluck('Placa')
            ->map(fn ($board) => strtoupper((string) $board));
    }

    public function isMotorist(
        int $idPerson
    ): bool {
        return DB::table('tb_Motorista')
            ->where('idPessoa', $idPerson)
            ->exists();
    }

    public function getMotoristContacts(
        int $idPerson
    ): array {
        return Contato::query()
            ->where('idPessoa', $idPerson)
            ->orderBy('idContato')
            ->get()
            ->map(function ($contact) {
                return [
                    'idcontact' => $contact->idContato,
                    'typecontact' => (string) $contact->TipoContato,
                    'typenum' => (string) $contact->TipoTelefone,
                    'number' => $contact->Numero,
                    'obs' => $contact->Observacao,
                    'name' => $contact->Nome,
                    'office' => $contact->CargoFuncao,
                    'email' => $contact->Email,
                ];
            })
            ->toArray();
    }

    /**
     * Sistema antigo: veículos ativos, sem motor (Combustivel 6)
     * e que não estejam anexados a outro veículo. Na edição, os
     * anexos do próprio veículo continuam disponíveis.
     */
    public function getAvailableLinkedVehicles(
        ?int $idVehicle = null
    ) {
        return DB::table('tb_Veiculo')
            ->join(
                'tb_TipoVeiculo',
                'tb_TipoVeiculo.idTipoVeiculo',
                '=',
                'tb_Veiculo.idTipoVeiculo'
            )
            ->where('tb_Veiculo.Status', 1)
            ->where('tb_Veiculo.Combustivel', 6)
            ->whereNotExists(function ($query) use ($idVehicle) {
                $query
                    ->select(DB::raw(1))
                    ->from('tb_VinculaVeiculo')
                    ->whereColumn(
                        'tb_VinculaVeiculo.idAnexo',
                        'tb_Veiculo.idVeiculo'
                    )
                    ->when(
                        $idVehicle,
                        fn ($q) => $q->where(
                            'tb_VinculaVeiculo.idPrincipal',
                            '!=',
                            $idVehicle
                        )
                    );
            })
            ->when(
                $idVehicle,
                fn ($query) =>
                    $query->where(
                        'tb_Veiculo.idVeiculo',
                        '!=',
                        $idVehicle
                    )
            )
            ->select(
                'tb_Veiculo.idVeiculo as idvehicle',
                'tb_Veiculo.Placa as board',
                'tb_TipoVeiculo.Descricao as descriptiontypevehicle'
            )
            ->orderBy('tb_Veiculo.Placa')
            ->get();
    }
}