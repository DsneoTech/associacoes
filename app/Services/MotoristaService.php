<?php

namespace App\Services;

use App\Models\Cidade;
use App\Models\Contato;
use App\Models\Estado;
use App\Models\Motorista;
use App\Models\Pessoa;
use Illuminate\Support\Facades\DB;

class MotoristaService
{
    public function paginate(array $filters = [], int $perPage = 10)
    {
        return Motorista::query()
            ->join('tb_Pessoa', 'tb_Pessoa.idPessoa', '=', 'tb_Motorista.idPessoa')
            ->leftJoin('tb_Veiculo', 'tb_Veiculo.idVeiculo', '=', 'tb_Motorista.idVeiculo')
            ->where('tb_Pessoa.Status', 1)
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('tb_Pessoa.Nome', 'like', "%{$search}%")
                        ->orWhere('tb_Motorista.Sobrenome', 'like', "%{$search}%")
                        ->orWhere('tb_Motorista.Cnh', 'like', "%{$search}%")
                        ->orWhere('tb_Motorista.Cpf', 'like', "%{$search}%");
                });
            })
            ->select([
                'tb_Pessoa.idPessoa as id',
                'tb_Pessoa.Nome as firstname',
                'tb_Motorista.Sobrenome as lastname',
                'tb_Motorista.Cnh as cnh',
                DB::raw("COALESCE(tb_Veiculo.Placa, 'Nenhum veículo cadastrado') as board"),
            ])
            ->orderBy('tb_Pessoa.Nome')
            ->paginate($perPage);
    }

    public function find(int $idPessoa)
    {
        $motorist = Motorista::query()
            ->join('tb_Pessoa', 'tb_Pessoa.idPessoa', '=', 'tb_Motorista.idPessoa')
            ->join('tb_Cidade', 'tb_Cidade.idCidade', '=', 'tb_Pessoa.idCidade')
            ->join('tb_Estado', 'tb_Estado.idEstado', '=', 'tb_Cidade.idEstado')
            ->where('tb_Pessoa.Status', 1)
            ->where('tb_Pessoa.idPessoa', $idPessoa)
            ->select([
                'tb_Pessoa.idPessoa as id',
                'tb_Pessoa.Nome as firstname',
                'tb_Motorista.Sobrenome as lastname',
                'tb_Motorista.Cnh as cnh',
                'tb_Motorista.Cpf as cpf',
                'tb_Pessoa.Endereco as address',
                'tb_Pessoa.Complemento as complement',
                'tb_Pessoa.Bairro as district',
                'tb_Pessoa.Numero as number',
                'tb_Pessoa.CEP as cep',
                'tb_Estado.idEstado as idstate',
                'tb_Estado.nome as descriptionstate',
                'tb_Cidade.idCidade as idcity',
                'tb_Cidade.nome as descriptioncity',
                'tb_Motorista.idVeiculo as idvehicle',
            ])
            ->first();

        if (!$motorist) {
            return null;
        }

        $motorist->contacts = $this->getContacts($idPessoa);

        return $motorist;
    }

    public function create(array $data)
    {
        return DB::transaction(function () use ($data) {
            $person = Pessoa::create([
                'Nome'            => $data['firstname'],
                'Endereco'        => $data['address'] ?? null,
                'Bairro'          => $data['district'] ?? null,
                'Numero'          => $data['number'] ?? null,
                'Complemento'     => $data['complement'] ?? null,
                'CEP'             => $data['cep'] ?? null,
                'idCidade'        => $data['idcity'],
                'TipoPessoa'      => 3,
                'idTipoPermissao' => 3,
                'Status'          => 1,
                'DataCadastro'    => now()->format('Y-m-d'),
            ]);

            Motorista::create([
                'idPessoa'  => $person->idPessoa,
                'Sobrenome' => $data['lastname'],
                'Cpf'       => $data['cpf'],
                'Cnh'       => $data['cnh'] ?? null,
                'idVeiculo' => $data['idvehicle'] ?? null,
            ]);

            $this->createContacts($person->idPessoa, $data['contacts'] ?? []);

            return $person;
        });
    }

    public function update(int $idPessoa, array $data)
    {
        return DB::transaction(function () use ($idPessoa, $data) {
            $person = Pessoa::find($idPessoa);

            if (!$person) {
                return false;
            }

            $person->update([
                'Nome'            => $data['firstname'],
                'Endereco'        => $data['address'] ?? null,
                'Bairro'          => $data['district'] ?? null,
                'Numero'          => $data['number'] ?? null,
                'Complemento'     => $data['complement'] ?? null,
                'CEP'             => $data['cep'] ?? null,
                'idCidade'        => $data['idcity'],
                'TipoPessoa'      => 3,
                'idTipoPermissao' => 3,
            ]);

            $motorist = Motorista::where('idPessoa', $idPessoa)->first();

            if (!$motorist) {
                return false;
            }

            $motorist->update([
                'Sobrenome' => $data['lastname'],
                'Cpf'       => $data['cpf'],
                'Cnh'       => $data['cnh'] ?? null,
                'idVeiculo' => $data['idvehicle'] ?? null,
            ]);

            $this->syncContacts($idPessoa, $data['contacts'] ?? []);

            return true;
        });
    }

    public function destroy(int $idPessoa): bool
    {
        $person = Pessoa::find($idPessoa);

        if (!$person) {
            return false;
        }

        return $person->update([
            'Status' => 0,
        ]);
    }

    public function restore(int $idPessoa): bool
    {
        $person = Pessoa::find($idPessoa);

        if (!$person) {
            return false;
        }

        return $person->update([
            'Status' => 1,
        ]);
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

    public function getContacts(int $idPessoa)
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

    private function createContacts(int $idPessoa, array $contacts): void
    {
        foreach ($contacts as $contact) {
            Contato::create($this->formatContactData($idPessoa, $contact));
        }
    }

    private function syncContacts(int $idPessoa, array $contacts): void
    {
        $keepIds = [];

        foreach ($contacts as $contact) {

            if (!empty($contact['idcontact'])) {
                $keepIds[] = $contact['idcontact'];

                Contato::where('idContato', $contact['idcontact'])
                    ->where('idPessoa', $idPessoa)
                    ->update($this->formatContactData($idPessoa, $contact));

                continue;
            }

            Contato::create($this->formatContactData($idPessoa, $contact));
        }

        $query = Contato::where('idPessoa', $idPessoa);

        if (!empty($keepIds)) {
            $query->whereNotIn('idContato', $keepIds);
        }

        $query->delete();
    }

    private function formatContactData(int $idPessoa, array $contact): array
    {
        if ((string) $contact['typecontact'] === '1') {
            return [
                'idPessoa'      => $idPessoa,
                'TipoContato'   => 1,
                'TipoTelefone'  => $contact['typenum'] ?? '',
                'Numero'        => $contact['number'] ?? '',
                'Nome'          => $contact['name'] ?? '',
                'Email'         => '',
                'CargoFuncao'   => $contact['office'] ?? '',
                'Observacao'    => $contact['obs'] ?? '',
            ];
        }

        return [
            'idPessoa'      => $idPessoa,
            'TipoContato'   => 2,
            'TipoTelefone'  => '',
            'Numero'        => '',
            'Nome'          => $contact['name'] ?? '',
            'Email'         => $contact['email'] ?? '',
            'CargoFuncao'   => $contact['office'] ?? '',
            'Observacao'    => '',
        ];
    }
    
}