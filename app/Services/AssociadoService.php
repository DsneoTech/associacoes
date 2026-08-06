<?php

namespace App\Services;

use App\Models\Pessoa;
use App\Repositories\AssociadoRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AssociadoService
{
    private const PERMISSION_ASSOCIATE = 2;
    private const PERMISSION_INACTIVE = 4;

    private const STATUS_ACTIVE = 1;
    private const STATUS_INACTIVE = 0;

    private const PERSON_PHYSICAL = 1;
    private const PERSON_LEGAL = 2;

    private const DISABLE_REASON_ASSOCIATE = 1;

    public function __construct(
        private AssociadoRepository $repository
    ) {
    }

    /**
     * Lista associados ativos.
     */
    public function paginate(
        array $filters = [],
        int $perPage = 10
    ) {
        return $this->repository->paginate(
            filters: $filters,
            status: self::STATUS_ACTIVE,
            perPage: $perPage
        );
    }

    /**
     * Lista associados desativados.
     */
    public function paginateDisabled(
        array $filters = [],
        int $perPage = 10
    ) {
        return $this->repository->paginate(
            filters: $filters,
            status: self::STATUS_INACTIVE,
            perPage: $perPage
        );
    }

    /**
     * Busca um associado.
     */
    public function find(int $idPessoa)
    {
        $associate = $this->repository->find($idPessoa);

        if (!$associate) {
            return null;
        }

        $associate->contacts = $this->repository->getContacts($idPessoa);
        $associate->partners = $this->repository->getPartners($idPessoa);
        $associate->disableReason = $this->repository->getDisableReason(
            $idPessoa,
            self::DISABLE_REASON_ASSOCIATE
        );

        if ($associate->birthday) {
            $associate->birthday = Carbon::parse(
                $associate->birthday
            )->format('d/m/Y');
        }

        return $associate;
    }

    /**
     * Cria associado PF ou PJ.
     */
    public function create(array $data): Pessoa
    {
        $personType = (int) $data['person'];

        $this->validatePersonType($personType);
        $this->validateUniqueDocuments($data, $personType);

        return DB::transaction(function () use ($data, $personType) {
            $person = $this->repository->createPerson([
                'Nome' => $data['firstname'],
                'idTipoPermissao' => self::PERMISSION_ASSOCIATE,
                'Endereco' => $data['address'] ?? null,
                'idCidade' => $data['city'],
                'CEP' => $this->onlyNumbers($data['cep'] ?? null),
                'Bairro' => $data['district'] ?? null,
                'Numero' => $data['number'] ?? null,
                'Complemento' => $data['complement'] ?? null,
                'TipoPessoa' => $personType,
                'Status' => self::STATUS_ACTIVE,
                'DataNascimento' => $this->normalizeDate(
                    $data['birthday'] ?? null
                ),
                'DataCadastro' => now()->format('Y-m-d'),
            ]);

            if ($personType === self::PERSON_PHYSICAL) {
                $this->createPhysicalPerson($person->idPessoa, $data);
            } else {
                $this->createLegalPerson($person->idPessoa, $data);
            }

            $email = $this->resolveEmail(
                $data['email'] ?? null,
                $data['firstname'],
                $person->idPessoa
            );

            $document = $personType === self::PERSON_PHYSICAL
                ? $data['cpf']
                : $data['cnpj'];

            $this->repository->createUser([
                'idPessoa' => $person->idPessoa,
                'Email' => $email,
                'Cpfcnpj' => $this->onlyNumbers($document),
                'Senha' => Hash::make('123456'),
                'Token' => Str::random(80),
            ]);

            $this->createContacts(
                $person->idPessoa,
                $data['contacts'] ?? []
            );

            if ($personType === self::PERSON_LEGAL) {
                $this->syncPartners(
                    $person->idPessoa,
                    $data['partners'] ?? []
                );
            }

            return $person;
        });
    }

    /**
     * Atualiza associado PF ou PJ.
     */
    public function update(
        int $idPessoa,
        array $data
    ): bool {
        $associate = $this->repository->find($idPessoa);

        if (!$associate) {
            return false;
        }

        $personType = (int) $data['person'];

        $this->validatePersonType($personType);
        $this->validateUniqueDocuments(
            $data,
            $personType,
            $idPessoa
        );

        return DB::transaction(function () use (
            $idPessoa,
            $data,
            $personType
        ) {
            $this->repository->updatePerson($idPessoa, [
                'Nome' => $data['firstname'],
                'idTipoPermissao' => self::PERMISSION_ASSOCIATE,
                'Endereco' => $data['address'] ?? null,
                'idCidade' => $data['city'],
                'CEP' => $this->onlyNumbers($data['cep'] ?? null),
                'Bairro' => $data['district'] ?? null,
                'Numero' => $data['number'] ?? null,
                'Complemento' => $data['complement'] ?? null,
                'TipoPessoa' => $personType,
                'Status' => self::STATUS_ACTIVE,
                'DataNascimento' => $this->normalizeDate(
                    $data['birthday'] ?? null
                ),
            ]);

            if ($personType === self::PERSON_PHYSICAL) {
                $this->updatePhysicalPerson($idPessoa, $data);

                /*
                 * Caso o cadastro tenha mudado de PJ para PF,
                 * remove os vínculos de sócios.
                 */
                $this->repository->deletePartnersExcept(
                    $idPessoa,
                    []
                );
            } else {
                $this->updateLegalPerson($idPessoa, $data);

                $this->syncPartners(
                    $idPessoa,
                    $data['partners'] ?? []
                );
            }

            $email = $this->resolveEmail(
                $data['email'] ?? null,
                $data['firstname'],
                $idPessoa
            );

            $document = $personType === self::PERSON_PHYSICAL
                ? $data['cpf']
                : $data['cnpj'];

            $this->repository->updateUser($idPessoa, [
                'Email' => $email,
                'Cpfcnpj' => $this->onlyNumbers($document),
            ]);

            $this->syncContacts(
                $idPessoa,
                $data['contacts'] ?? []
            );

            return true;
        });
    }

    /**
     * Desativa o associado.
     *
     * Também registra:
     * - motivo da desativação;
     * - evento da desativação;
     * - Status = 0;
     * - idTipoPermissao = 4.
     */
    public function destroy(
        int $idPessoa,
        string $description,
        int $type
    ): bool {
        $associate = $this->find($idPessoa);

        if (!$associate) {
            return false;
        }

        return DB::transaction(function () use (
            $idPessoa,
            $description,
            $type,
            $associate
        ) {
            /*
             * Desativa algum motivo anterior que tenha ficado ativo.
             */
            $this->repository->deactivateDisableReasons(
                $idPessoa,
                self::DISABLE_REASON_ASSOCIATE
            );

            $this->repository->createDisableReason([
                'idTipoExclusao' => $idPessoa,
                'descricao' => $description,
                'data' => now()->format('Y-m-d'),
                'tipo' => self::DISABLE_REASON_ASSOCIATE,
                'status' => 1,
            ]);

            $responsible = Auth::user()?->Email
                ?? Auth::user()?->email
                ?? 'Sistema';

            $this->repository->createEvent([
                'Titulo' => sprintf(
                    'Desativação do associado: %s. Pelo motivo: %s. Solicitado por: %s',
                    $associate->fullname,
                    $description,
                    $responsible
                ),
                'TipoEvento' => $type,
                'DataEvento' => now()->format('Y-m-d'),
                'DataI' => now()->format('Y-m-d'),
                'DataF' => null,
                'Status' => 1,
                'idPessoa' => $idPessoa,
                'Responsavel' => 'Sistema',
            ]);

            $this->repository->updatePerson($idPessoa, [
                'Status' => self::STATUS_INACTIVE,
                'idTipoPermissao' => self::PERMISSION_INACTIVE,
            ]);

            return true;
        });
    }

    /**
     * Reativa associado.
     */
    public function restore(int $idPessoa): bool
    {
        $associate = $this->repository->find($idPessoa);

        if (!$associate) {
            return false;
        }

        return DB::transaction(function () use ($idPessoa) {
            $this->repository->deactivateDisableReasons(
                $idPessoa,
                self::DISABLE_REASON_ASSOCIATE
            );

            $this->repository->updatePerson($idPessoa, [
                'Status' => self::STATUS_ACTIVE,
                'idTipoPermissao' => self::PERMISSION_ASSOCIATE,
            ]);

            return true;
        });
    }

    public function getDisableReason(int $idPessoa)
    {
        return $this->repository->getDisableReason(
            $idPessoa,
            self::DISABLE_REASON_ASSOCIATE
        );
    }

    public function getStates()
    {
        return $this->repository->getStates();
    }

    public function getCitiesByState(int $idState)
    {
        return $this->repository->getCitiesByState($idState);
    }

    private function createPhysicalPerson(
        int $idPessoa,
        array $data
    ): void {
        $this->repository->createPersonF([
            'idPessoa' => $idPessoa,
            'Sobrenome' => $data['lastname'],
            'Cpf' => $this->onlyNumbers($data['cpf']),
            'Rg' => $data['rg'] ?? '',
            'Filiacao' => $data['filiation'] ?? '',
            'EstadoCivil' => $data['marital_status'] ?? '',
            'Naturalidade' => $data['citizenship'] ?? '',
        ]);
    }

    private function createLegalPerson(
        int $idPessoa,
        array $data
    ): void {
        $this->repository->createPersonJ([
            'idPessoa' => $idPessoa,
            'RazaoSocial' => $data['rs'],
            'Cnpj' => $this->onlyNumbers($data['cnpj']),
            'Ie' => $data['ie'] ?? '',
        ]);
    }

    private function updatePhysicalPerson(
        int $idPessoa,
        array $data
    ): void {
        $updated = $this->repository->updatePersonF($idPessoa, [
            'Sobrenome' => $data['lastname'],
            'Cpf' => $this->onlyNumbers($data['cpf']),
            'Rg' => $data['rg'] ?? '',
            'Filiacao' => $data['filiation'] ?? '',
            'EstadoCivil' => $data['marital_status'] ?? '',
            'Naturalidade' => $data['citizenship'] ?? '',
        ]);

        /*
         * Se ainda não existir PessoaF para esse idPessoa,
         * cria o registro.
         */
        if (!$updated) {
            $this->createPhysicalPerson($idPessoa, $data);
        }
    }

    private function updateLegalPerson(
        int $idPessoa,
        array $data
    ): void {
        $updated = $this->repository->updatePersonJ($idPessoa, [
            'RazaoSocial' => $data['rs'],
            'Cnpj' => $this->onlyNumbers($data['cnpj']),
            'Ie' => $data['ie'] ?? '',
        ]);

        /*
         * Se ainda não existir PessoaJ para esse idPessoa,
         * cria o registro.
         */
        if (!$updated) {
            $this->createLegalPerson($idPessoa, $data);
        }
    }

    private function createContacts(
        int $idPessoa,
        array $contacts
    ): void {
        foreach ($contacts as $contact) {
            $this->repository->createContact(
                $this->formatContactData($idPessoa, $contact)
            );
        }
    }

    private function syncContacts(
        int $idPessoa,
        array $contacts
    ): void {
        $keepIds = [];

        foreach ($contacts as $contact) {
            if (!empty($contact['idcontact'])) {
                $idContact = (int) $contact['idcontact'];
                $keepIds[] = $idContact;

                $this->repository->updateContact(
                    $idPessoa,
                    $idContact,
                    $this->formatContactData($idPessoa, $contact)
                );

                continue;
            }

            $created = $this->repository->createContact(
                $this->formatContactData($idPessoa, $contact)
            );

            $keepIds[] = $created->idContato;
        }

        $this->repository->deleteContactsExcept(
            $idPessoa,
            $keepIds
        );
    }

    private function syncPartners(
        int $idPessoa,
        array $partners
    ): void {
        $keepIds = [];

        foreach ($partners as $partner) {
            /*
             * O idpartner é o ID de sys_PessoaJF.
             */
            if (!empty($partner['idpartner'])) {
                $keepIds[] = (int) $partner['idpartner'];
                continue;
            }

            /*
             * No legado, idperson representa idPessoaF.
             */
            $idPessoaF = (int) ($partner['idperson'] ?? 0);

            if ($idPessoaF <= 0) {
                continue;
            }

            $created = $this->repository->createPartner([
                'idPessoa' => $idPessoa,
                'idPessoaF' => $idPessoaF,
            ]);

            $keepIds[] = $created->idPessoaJF;

            /*
             * Regra do sistema antigo:
             * quando a pessoa física vira sócia e não possui veículo,
             * seu perfil passa para inativo.
             */
            $physicalPerson = $this->repository
                ->findPessoaFByIdPessoaF($idPessoaF);

            if (
                $physicalPerson &&
                !$this->repository->hasActiveVehicle(
                    $physicalPerson->idPessoa
                )
            ) {
                $this->repository->changePersonPermission(
                    $physicalPerson->idPessoa,
                    self::PERMISSION_INACTIVE
                );
            }
        }

        $this->repository->deletePartnersExcept(
            $idPessoa,
            $keepIds
        );
    }

    private function formatContactData(
        int $idPessoa,
        array $contact
    ): array {
        if ((string) ($contact['typecontact'] ?? '') === '1') {
            return [
                'idPessoa' => $idPessoa,
                'TipoContato' => 1,
                'TipoTelefone' => $contact['typenum'] ?? '',
                'Numero' => $contact['number'] ?? '',
                'Nome' => $contact['name'] ?? '',
                'Email' => '',
                'CargoFuncao' => $contact['office'] ?? '',
                'Observacao' => $contact['obs'] ?? '',
            ];
        }

        return [
            'idPessoa' => $idPessoa,
            'TipoContato' => 2,
            'TipoTelefone' => '',
            'Numero' => '',
            'Nome' => $contact['name'] ?? '',
            'Email' => $contact['email'] ?? '',
            'CargoFuncao' => $contact['office'] ?? '',
            'Observacao' => '',
        ];
    }

    private function validateUniqueDocuments(
        array $data,
        int $personType,
        ?int $ignoreId = null
    ): void {
        if ($personType === self::PERSON_PHYSICAL) {
            $cpf = $this->onlyNumbers($data['cpf'] ?? null);

            if ($this->repository->cpfExists($cpf, $ignoreId)) {
                throw ValidationException::withMessages([
                    'cpf' => 'CPF já cadastrado.',
                ]);
            }
        }

        if ($personType === self::PERSON_LEGAL) {
            $cnpj = $this->onlyNumbers($data['cnpj'] ?? null);

            if ($this->repository->cnpjExists($cnpj, $ignoreId)) {
                throw ValidationException::withMessages([
                    'cnpj' => 'CNPJ já cadastrado.',
                ]);
            }
        }

        if (!empty($data['email'])) {
            $email = trim($data['email']);

            if ($this->repository->emailExists($email, $ignoreId)) {
                throw ValidationException::withMessages([
                    'email' => 'E-mail já cadastrado.',
                ]);
            }
        }
    }

    private function validatePersonType(int $personType): void
    {
        if (!in_array($personType, [
            self::PERSON_PHYSICAL,
            self::PERSON_LEGAL,
        ], true)) {
            throw ValidationException::withMessages([
                'person' => 'Tipo de pessoa inválido.',
            ]);
        }
    }

    private function resolveEmail(
        ?string $email,
        string $name,
        int $idPessoa
    ): string {
        if (!empty($email)) {
            return strtolower(trim($email));
        }

        $normalizedName = Str::slug($name, '');

        return sprintf(
            '%s%d@cromo.com.br',
            $normalizedName ?: 'associado',
            $idPessoa
        );
    }

    private function normalizeDate(?string $date): ?string
    {
        if (empty($date)) {
            return null;
        }

        foreach (['d/m/Y', 'Y-m-d'] as $format) {
            try {
                return Carbon::createFromFormat(
                    $format,
                    $date
                )->format('Y-m-d');
            } catch (\Throwable) {
                // Tenta o próximo formato.
            }
        }

        throw ValidationException::withMessages([
            'birthday' => 'Data de nascimento inválida.',
        ]);
    }

    private function onlyNumbers(?string $value): string
    {
        return preg_replace('/\D/', '', $value ?? '');
    }

    public function getAvailablePartners()
    {
        return $this->repository->getAvailablePartners();
    }
}