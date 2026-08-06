<?php

namespace App\Repositories;

use App\Models\Cidade;
use App\Models\Contato;
use App\Models\Estado;
use App\Models\Evento;
use App\Models\MotivoExclusao;
use App\Models\Pessoa;
use App\Models\PessoaF;
use App\Models\PessoaJ;
use App\Models\PessoaJF;
use App\Models\Usuario;
use Illuminate\Support\Facades\DB;

class AssociadoRepository
{
    public function paginate(
        array $filters = [],
        int $status = 1,
        int $perPage = 10
    ) {
        return Pessoa::query()
            ->leftJoin('tb_PessoaF', 'tb_PessoaF.idPessoa', '=', 'tb_Pessoa.idPessoa')
            ->leftJoin('tb_PessoaJ', 'tb_PessoaJ.idPessoa', '=', 'tb_Pessoa.idPessoa')
            ->join('tb_Cidade', 'tb_Cidade.idCidade', '=', 'tb_Pessoa.idCidade')
            ->join('tb_Estado', 'tb_Estado.idEstado', '=', 'tb_Cidade.idEstado')
            ->leftJoin('tb_Usuario', 'tb_Usuario.idPessoa', '=', 'tb_Pessoa.idPessoa')
            ->where('tb_Pessoa.Status', $status)
            ->whereIn('tb_Pessoa.idTipoPermissao', [2, 4])
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('tb_Pessoa.Nome', 'like', "%{$search}%")
                        ->orWhere('tb_PessoaF.Sobrenome', 'like', "%{$search}%")
                        ->orWhere('tb_PessoaF.Cpf', 'like', "%{$search}%")
                        ->orWhere('tb_PessoaJ.RazaoSocial', 'like', "%{$search}%")
                        ->orWhere('tb_PessoaJ.Cnpj', 'like', "%{$search}%")
                        ->orWhere('tb_Usuario.Email', 'like', "%{$search}%");
                });
            })
            ->select([
                'tb_Pessoa.idPessoa as idperson',
                'tb_Pessoa.Nome as firstname',
                'tb_Pessoa.TipoPessoa as typeperson',
                'tb_Pessoa.Endereco as street',
                'tb_Pessoa.Numero as number',
                'tb_Pessoa.Bairro as neighborhood',
                'tb_Pessoa.Complemento as complement',
                'tb_Pessoa.CEP as cep',
                'tb_Cidade.nome as cityname',
                'tb_Estado.uf as uf',
                'tb_Usuario.Email as email',
                'tb_PessoaF.Sobrenome as lastname',
                'tb_PessoaF.Cpf as cpf',
                'tb_PessoaJ.RazaoSocial as rs',
                'tb_PessoaJ.Cnpj as cnpj',
            ])
            ->orderBy('tb_Pessoa.Nome')
            ->paginate($perPage);
    }

    public function find(int $idPessoa)
    {
        $person = Pessoa::query()
            ->join('tb_Cidade', 'tb_Cidade.idCidade', '=', 'tb_Pessoa.idCidade')
            ->join('tb_Estado', 'tb_Estado.idEstado', '=', 'tb_Cidade.idEstado')
            ->leftJoin('tb_Usuario', 'tb_Usuario.idPessoa', '=', 'tb_Pessoa.idPessoa')
            ->leftJoin('tb_TipoPermissao', 'tb_TipoPermissao.idTipoPermissao', '=', 'tb_Pessoa.idTipoPermissao')
            ->where('tb_Pessoa.idPessoa', $idPessoa)
            ->select([
                'tb_Pessoa.idPessoa as id',
                'tb_Pessoa.TipoPessoa as person',
                'tb_Pessoa.idTipoPermissao as permission',
                'tb_TipoPermissao.Descricao as permissionname',
                'tb_Pessoa.Nome as firstname',
                'tb_Pessoa.idCidade as city',
                'tb_Cidade.nome as cityname',
                'tb_Estado.idEstado as state',
                'tb_Estado.nome as statename',
                'tb_Pessoa.CEP as cep',
                'tb_Pessoa.Bairro as district',
                'tb_Pessoa.Numero as number',
                'tb_Pessoa.Endereco as address',
                'tb_Pessoa.Complemento as complement',
                'tb_Pessoa.DataNascimento as birthday',
                'tb_Usuario.Email as email',
            ])
            ->first();

        if (!$person) {
            return null;
        }

        if ((int) $person->person === 1) {
            $physical = PessoaF::where('idPessoa', $idPessoa)->first();

            $person->lastname = $physical?->Sobrenome;
            $person->cpf = $physical?->Cpf;
            $person->rg = $physical?->Rg;
            $person->filiation = $physical?->Filiacao;
            $person->marital_status = $physical?->EstadoCivil;
            $person->citizenship = $physical?->Naturalidade;
            $person->fullname = trim(
                $person->firstname . ' ' . ($physical?->Sobrenome ?? '')
            );
        } else {
            $legal = PessoaJ::where('idPessoa', $idPessoa)->first();

            $person->rs = $legal?->RazaoSocial;
            $person->cnpj = $legal?->Cnpj;
            $person->ie = $legal?->Ie;
            $person->fullname = $person->firstname;
        }

        return $person;
    }

    public function createPerson(array $data): Pessoa
    {
        return Pessoa::create($data);
    }

    public function createPersonF(array $data): PessoaF
    {
        return PessoaF::create($data);
    }

    public function createPersonJ(array $data): PessoaJ
    {
        return PessoaJ::create($data);
    }

    public function createUser(array $data): Usuario
    {
        return Usuario::create($data);
    }

    public function updatePerson(int $idPessoa, array $data): bool
    {
        return Pessoa::where('idPessoa', $idPessoa)
            ->update($data) > 0;
    }

    public function updatePersonF(int $idPessoa, array $data): bool
    {
        return PessoaF::where('idPessoa', $idPessoa)
            ->update($data) > 0;
    }

    public function updatePersonJ(int $idPessoa, array $data): bool
    {
        return PessoaJ::where('idPessoa', $idPessoa)
            ->update($data) > 0;
    }

    public function updateUser(int $idPessoa, array $data): bool
    {
        return Usuario::where('idPessoa', $idPessoa)
            ->update($data) > 0;
    }

    public function cpfExists(string $cpf, ?int $ignoreId = null): bool
    {
        return PessoaF::query()
            ->where('Cpf', $cpf)
            ->when($ignoreId, function ($query, $ignoreId) {
                $query->where('idPessoa', '!=', $ignoreId);
            })
            ->exists();
    }

    public function cnpjExists(string $cnpj, ?int $ignoreId = null): bool
    {
        return PessoaJ::query()
            ->where('Cnpj', $cnpj)
            ->when($ignoreId, function ($query, $ignoreId) {
                $query->where('idPessoa', '!=', $ignoreId);
            })
            ->exists();
    }

    public function emailExists(string $email, ?int $ignoreId = null): bool
    {
        return Usuario::query()
            ->where('Email', $email)
            ->when($ignoreId, function ($query, $ignoreId) {
                $query->where('idPessoa', '!=', $ignoreId);
            })
            ->exists();
    }

    public function getContacts(int $idPessoa): array
    {
        return Contato::query()
            ->where('idPessoa', $idPessoa)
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

    public function createContact(array $data): Contato
    {
        return Contato::create($data);
    }

    public function updateContact(
        int $idPessoa,
        int $idContact,
        array $data
    ): bool {
        return Contato::where('idPessoa', $idPessoa)
            ->where('idContato', $idContact)
            ->update($data) > 0;
    }

    public function deleteContactsExcept(
        int $idPessoa,
        array $keepIds
    ): void {
        $query = Contato::where('idPessoa', $idPessoa);

        if (!empty($keepIds)) {
            $query->whereNotIn('idContato', $keepIds);
        }

        $query->delete();
    }

    public function getPartners(int $idPessoa): array
    {
        return PessoaJF::query()
            ->join('tb_PessoaF', 'tb_PessoaF.idPessoaF', '=', 'sys_PessoaJF.idPessoaF')
            ->join('tb_Pessoa', 'tb_Pessoa.idPessoa', '=', 'tb_PessoaF.idPessoa')
            ->where('sys_PessoaJF.idPessoa', $idPessoa)
            ->select([
                'sys_PessoaJF.idPessoaJF as idpartner',
                'tb_PessoaF.idPessoaF as idperson',
                'tb_Pessoa.Nome as firstname',
                'tb_PessoaF.Sobrenome as lastname',
                'tb_PessoaF.Cpf as cpf',
            ])
            ->get()
            ->toArray();
    }

    public function createPartner(array $data): PessoaJF
    {
        return PessoaJF::create($data);
    }

    public function deletePartnersExcept(
        int $idPessoa,
        array $keepIds
    ): void {
        $query = PessoaJF::where('idPessoa', $idPessoa);

        if (!empty($keepIds)) {
            $query->whereNotIn('idPessoaJF', $keepIds);
        }

        $query->delete();
    }

    public function findPessoaFByIdPessoaF(int $idPessoaF): ?PessoaF
    {
        return PessoaF::find($idPessoaF);
    }

    public function hasActiveVehicle(int $idPessoa): bool
    {
        return DB::table('tb_Veiculo')
            ->where('idPessoa', $idPessoa)
            ->where('Status', 1)
            ->exists();
    }

    public function changePersonPermission(
        int $idPessoa,
        int $permission
    ): bool {
        return Pessoa::where('idPessoa', $idPessoa)
            ->update([
                'idTipoPermissao' => $permission,
            ]) > 0;
    }

    public function createDisableReason(array $data): MotivoExclusao
    {
        return MotivoExclusao::create($data);
    }

    public function deactivateDisableReasons(
        int $idPessoa,
        int $type
    ): void {
        MotivoExclusao::where('idTipoExclusao', $idPessoa)
            ->where('tipo', $type)
            ->update([
                'status' => 0,
            ]);
    }

    public function getDisableReason(
        int $idPessoa,
        int $type = 1
    ): ?MotivoExclusao {
        return MotivoExclusao::where('idTipoExclusao', $idPessoa)
            ->where('tipo', $type)
            ->where('status', 1)
            ->first();
    }

    public function createEvent(array $data): Evento
    {
        return Evento::create($data);
    }

    public function getStates()
    {
        return Estado::query()
            ->orderBy('nome')
            ->get();
    }

    public function getCitiesByState(int $idState)
    {
        return Cidade::query()
            ->where('idEstado', $idState)
            ->orderBy('nome')
            ->get();
    }

    public function getAvailablePartners()
    {
        return PessoaF::query()
            ->join(
                'tb_Pessoa',
                'tb_Pessoa.idPessoa',
                '=',
                'tb_PessoaF.idPessoa'
            )
            ->whereIn('tb_Pessoa.idTipoPermissao', [2, 4])
            ->whereIn('tb_Pessoa.Status', [0, 1])
            ->select([
                'tb_PessoaF.idPessoaF as idperson',
                'tb_Pessoa.idPessoa',
                'tb_Pessoa.Nome as firstname',
                'tb_PessoaF.Sobrenome as lastname',
                'tb_PessoaF.Cpf as cpf',
            ])
            ->orderBy('tb_Pessoa.Nome')
            ->orderBy('tb_PessoaF.Sobrenome')
            ->get();
    }
}