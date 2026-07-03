<?php

namespace App\Services;

use App\Repositories\FuncionarioRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class FuncionarioService
{
    public function __construct(
        private FuncionarioRepository $repository
    ) {
    }

    public function paginate(array $filters = [], int $perPage = 10)
    {
        return $this->repository->paginate($filters, $perPage);
    }

    public function find(int $idPessoa)
    {
        $funcionario = $this->repository->find($idPessoa);

        if (!$funcionario) {
            return null;
        }

        $funcionario->contacts = $this->repository->getContacts($idPessoa);

        return $funcionario;
    }

    public function create(array $data)
    {
        return DB::transaction(function () use ($data) {
            $person = $this->repository->createPerson([
                'Nome'            => $data['firstname'],
                'idTipoPermissao' => $data['permission'],
                'Endereco'        => $data['address'] ?? null,
                'Bairro'          => $data['district'] ?? null,
                'Numero'          => $data['number'] ?? null,
                'Complemento'     => $data['complement'] ?? null,
                'idCidade'        => $data['city'],
                'TipoPessoa'      => 1,
                'Status'          => 1,
                'DataCadastro'    => now()->format('Y-m-d'),
            ]);

            $this->repository->createPersonF([
                'idPessoa'  => $person->idPessoa,
                'Sobrenome' => $data['lastname'],
                'Cpf'       => $data['cpf'],
                'Rg'        => $data['rg'] ?? null,
                'Filiacao'       => '',
                'EstadoCivil'    => '',
                'Naturalidade'   => '',
            ]);

            $this->repository->createUser([
                'idPessoa' => $person->idPessoa,
                'Email'    => $data['email'],
                'Cpfcnpj'  => $this->onlyNumbers($data['cpf']),
                'Senha'    => Hash::make('123456'),
                'Token'    => Str::random(80),
            ]);

            $this->createContacts($person->idPessoa, $data['contacts'] ?? []);

            return $person;
        });
    }

    public function update(int $idPessoa, array $data)
    {
        return DB::transaction(function () use ($idPessoa, $data) {
            $funcionario = $this->repository->find($idPessoa);

            if (!$funcionario) {
                return false;
            }

            $this->repository->updatePerson($idPessoa, [
                'Nome'            => $data['firstname'],
                'idTipoPermissao' => $data['permission'],
                'Endereco'        => $data['address'] ?? null,
                'Bairro'          => $data['district'] ?? null,
                'Numero'          => $data['number'] ?? null,
                'Complemento'     => $data['complement'] ?? null,
                'idCidade'        => $data['city'],
                'TipoPessoa'      => 1,
                'Status'          => 1,
            ]);

            $this->repository->updatePersonF($idPessoa, [
                'Sobrenome' => $data['lastname'],
                'Cpf'       => $data['cpf'],
                'Rg'        => $data['rg'] ?? null,
            ]);

            $this->repository->updateUser($idPessoa, [
                'Email'   => $data['email'],
                'Cpfcnpj' => $this->onlyNumbers($data['cpf']),
            ]);

            $this->syncContacts($idPessoa, $data['contacts'] ?? []);

            return true;
        });
    }

    public function destroy(int $idPessoa): bool
    {
        return $this->repository->deactivate($idPessoa);
    }

    public function restore(int $idPessoa, int $permission = 3): bool
    {
        return $this->repository->restore($idPessoa, $permission);
    }

    public function resetPassword(int $idPessoa): bool
    {
        return $this->repository->resetPassword($idPessoa, [
            'Senha' => Hash::make('123456'),
            'Token' => Str::random(80),
        ]);
    }

    public function getProfiles()
    {
        return $this->repository->getProfiles();
    }

    public function getStates()
    {
        return $this->repository->getStates();
    }

    public function getCitiesByState(int $idState)
    {
        return $this->repository->getCitiesByState($idState);
    }

    private function createContacts(int $idPessoa, array $contacts): void
    {
        foreach ($contacts as $contact) {
            $this->repository->createContact(
                $this->formatContactData($idPessoa, $contact)
            );
        }
    }

    private function syncContacts(int $idPessoa, array $contacts): void
    {
        $keepIds = [];

        foreach ($contacts as $contact) {
            if (!empty($contact['idcontact'])) {
                $keepIds[] = $contact['idcontact'];

                $this->repository->updateContact(
                    $idPessoa,
                    (int) $contact['idcontact'],
                    $this->formatContactData($idPessoa, $contact)
                );

                continue;
            }

            $this->repository->createContact(
                $this->formatContactData($idPessoa, $contact)
            );
        }

        $this->repository->deleteContactsExcept($idPessoa, $keepIds);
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

    private function onlyNumbers(?string $value): string
    {
        return preg_replace('/\D/', '', $value ?? '');
    }
}