<?php

namespace App\Repositories;

use App\Models\Cidade;
use App\Models\Contato;
use App\Models\Estado;
use App\Models\Pessoa;
use App\Models\PessoaF;
use App\Models\Usuario;
use Illuminate\Support\Facades\DB;

class FuncionarioRepository
{
    public function paginate(array $filters = [], int $perPage = 10)
    {
        return Pessoa::query()
            ->join('tb_PessoaF', 'tb_PessoaF.idPessoa', '=', 'tb_Pessoa.idPessoa')
            ->join('tb_Usuario', 'tb_Usuario.idPessoa', '=', 'tb_Pessoa.idPessoa')
            ->leftJoin('tb_TipoPermissao', 'tb_TipoPermissao.idTipoPermissao', '=', 'tb_Pessoa.idTipoPermissao')
            ->where('tb_Pessoa.Status', 1)
            ->where('tb_Pessoa.TipoPessoa', 1)
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('tb_Pessoa.Nome', 'like', "%{$search}%")
                        ->orWhere('tb_PessoaF.Sobrenome', 'like', "%{$search}%")
                        ->orWhere('tb_PessoaF.Cpf', 'like', "%{$search}%")
                        ->orWhere('tb_Usuario.Email', 'like', "%{$search}%");
                });
            })
            ->select([
                'tb_Pessoa.idPessoa as id',
                'tb_Pessoa.Nome as firstname',
                'tb_PessoaF.Sobrenome as lastname',
                'tb_PessoaF.Cpf as cpf',
                'tb_Usuario.Email as email',
                'tb_TipoPermissao.Descricao as permission',
            ])
            ->orderBy('tb_Pessoa.Nome')
            ->paginate($perPage);
    }

    public function find(int $idPessoa)
    {
        return Pessoa::query()
            ->join('tb_PessoaF', 'tb_PessoaF.idPessoa', '=', 'tb_Pessoa.idPessoa')
            ->join('tb_Usuario', 'tb_Usuario.idPessoa', '=', 'tb_Pessoa.idPessoa')
            ->join('tb_Cidade', 'tb_Cidade.idCidade', '=', 'tb_Pessoa.idCidade')
            ->join('tb_Estado', 'tb_Estado.idEstado', '=', 'tb_Cidade.idEstado')
            ->leftJoin('tb_TipoPermissao', 'tb_TipoPermissao.idTipoPermissao', '=', 'tb_Pessoa.idTipoPermissao')
            ->where('tb_Pessoa.idPessoa', $idPessoa)
            ->select([
                'tb_Pessoa.idPessoa as id',
                'tb_Pessoa.Nome as firstname',
                'tb_Pessoa.Endereco as address',
                'tb_Pessoa.Bairro as district',
                'tb_Pessoa.Numero as number',
                'tb_Pessoa.Complemento as complement',
                'tb_Pessoa.idCidade as city',
                'tb_Cidade.nome as city_name',
                'tb_Estado.idEstado as state',
                'tb_Estado.nome as state_name',
                'tb_Pessoa.idTipoPermissao as permission',
                'tb_TipoPermissao.Descricao as permission_name',
                'tb_PessoaF.Sobrenome as lastname',
                'tb_PessoaF.Cpf as cpf',
                'tb_PessoaF.Rg as rg',
                'tb_Usuario.Email as email',
            ])
            ->first();
    }

    public function createPerson(array $data): Pessoa
    {
        return Pessoa::create($data);
    }

    public function createPersonF(array $data): PessoaF
    {
        return PessoaF::create($data);
    }

    public function createUser(array $data): Usuario
    {
        return Usuario::create($data);
    }

    public function updatePerson(int $idPessoa, array $data): bool
    {
        return Pessoa::where('idPessoa', $idPessoa)->update($data) > 0;
    }

    public function updatePersonF(int $idPessoa, array $data): bool
    {
        return PessoaF::where('idPessoa', $idPessoa)->update($data) > 0;
    }

    public function updateUser(int $idPessoa, array $data): bool
    {
        return Usuario::where('idPessoa', $idPessoa)->update($data) > 0;
    }

    public function deactivate(int $idPessoa): bool
    {
        return Pessoa::where('idPessoa', $idPessoa)->update([
            'Status' => 0,
            'idTipoPermissao' => 4,
        ]) > 0;
    }

    public function restore(int $idPessoa, int $permission = 3): bool
    {
        return Pessoa::where('idPessoa', $idPessoa)->update([
            'Status' => 1,
            'idTipoPermissao' => $permission,
        ]) > 0;
    }

    public function resetPassword(int $idPessoa, array $data): bool
    {
        return Usuario::where('idPessoa', $idPessoa)->update($data) > 0;
    }

    public function getProfiles()
    {
        return DB::table('tb_TipoPermissao')
            ->where('idTipoPermissao', '!=', 4)
            ->orderBy('Descricao')
            ->get();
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

    public function getContacts(int $idPessoa): array
    {
        return Contato::query()
            ->where('idPessoa', $idPessoa)
            ->get()
            ->map(function ($contact) {
                return [
                    'idcontact'   => $contact->idContato,
                    'typecontact' => (string) $contact->TipoContato,
                    'typenum'     => (string) $contact->TipoTelefone,
                    'number'      => $contact->Numero,
                    'obs'         => $contact->Observacao,
                    'name'        => $contact->Nome,
                    'office'      => $contact->CargoFuncao,
                    'email'       => $contact->Email,
                ];
            })
            ->toArray();
    }

    public function createContact(array $data): Contato
    {
        return Contato::create($data);
    }

    public function updateContact(int $idPessoa, int $idContact, array $data): bool
    {
        return Contato::where('idPessoa', $idPessoa)
            ->where('idContato', $idContact)
            ->update($data) > 0;
    }

    public function deleteContactsExcept(int $idPessoa, array $keepIds): void
    {
        $query = Contato::where('idPessoa', $idPessoa);

        if (!empty($keepIds)) {
            $query->whereNotIn('idContato', $keepIds);
        }

        $query->delete();
    }
}