<?php

namespace App\Services;

use App\Repositories\RelatorioRepository;
use Carbon\Carbon;

class RelatorioService
{
    public function __construct(
        private RelatorioRepository $repository
    ) {
    }

    public function isAproctec(): bool
    {
        return config('app.association_name') === 'aproctec';
    }

    /*
     * ------------------------------------------------------------
     * MENSALIDADE E QUOTA
     * (Relatorio->listarAssociadosMensalidade)
     * ------------------------------------------------------------
     */

    /**
     * Associados com seus veículos e totais.
     * - Principais: ativos, com motor e com FIPE.
     * - Reboques vinculados a um principal do próprio associado: abaixo dele.
     * - Demais reboques ativos do associado: avulsos, no fim da lista.
     */
    public function monthlyQuota(): array
    {
        $mains = $this->repository->getMainVehicles()->groupBy('idperson');
        $trailers = $this->repository->getTrailers()->groupBy('idperson');

        $associates = [];
        $totals = ['quotas' => 0, 'monthly' => 0.0, 'admintax' => 0.0];

        foreach ($this->repository->getActiveAssociates() as $associate) {
            $personMains = ($mains[$associate->idperson] ?? collect())
                ->map(fn ($vehicle) => $this->vehicleRow($vehicle) + ['annex' => []])
                ->keyBy('idvehicle')
                ->all();

            $standalone = [];

            foreach ($trailers[$associate->idperson] ?? [] as $trailer) {
                $row = $this->vehicleRow($trailer);

                if ($trailer->idprincipal && isset($personMains[$trailer->idprincipal])) {
                    $personMains[$trailer->idprincipal]['annex'][] = $row;
                } else {
                    $standalone[] = $row + ['annex' => []];
                }
            }

            $vehicles = array_merge(array_values($personMains), $standalone);

            if (!$vehicles) {
                continue;
            }

            $item = [
                'idperson' => $associate->idperson,
                'associate' => $associate->rs
                    ?: trim($associate->firstname . ' ' . $associate->lastname),
                'fullname' => trim($associate->firstname . ' ' . $associate->lastname),
                'vehicles' => $vehicles,
                'totalquotas' => 0,
                'totalmonthly' => 0.0,
                'totaladmintax' => 0.0,
            ];

            foreach ($vehicles as $vehicle) {
                foreach (array_merge([$vehicle], $vehicle['annex']) as $row) {
                    $item['totalquotas'] += (int) $row['quota'];
                    $item['totalmonthly'] += (float) $row['monthly'];
                    $item['totaladmintax'] += (float) $row['admintax'];
                }
            }

            $totals['quotas'] += $item['totalquotas'];
            $totals['monthly'] += $item['totalmonthly'];
            $totals['admintax'] += $item['totaladmintax'];

            $associates[] = $item;
        }

        return [
            'associates' => $associates,
            'totals' => $totals,
        ];
    }

    /**
     * Busca por nome do associado, razão social ou placa.
     * Os totais gerais continuam sendo de todos os associados.
     */
    public function filterAssociates(array $associates, ?string $search): array
    {
        $search = mb_strtolower(trim((string) $search));

        if ($search === '') {
            return $associates;
        }

        return array_values(array_filter(
            $associates,
            fn ($item) => $this->matches($item, $search)
        ));
    }

    /*
     * ------------------------------------------------------------
     * MENSALIDADE SIMPLES
     * ------------------------------------------------------------
     */

    public function simpleMonthly(): array
    {
        $associates = $this->repository
            ->getSimpleMonthly($this->isAproctec())
            ->map(fn ($associate) => [
                'id' => $associate->id,
                'associate' => trim($associate->name . ' ' . ($associate->lastname ?? '')),
                'monthly' => round((float) $associate->monthly, 2),
            ])
            ->all();

        return [
            'associates' => $associates,
            'total' => round(array_sum(array_column($associates, 'monthly')), 2),
        ];
    }

    /*
     * ------------------------------------------------------------
     * BALANCETE FINANCEIRO
     * ------------------------------------------------------------
     */

    public function balanceFilters(): array
    {
        return [
            'rubrics' => $this->repository->getActiveRubrics(),
            'movements' => $this->repository->getActiveMovements(),
            'situations' => [1 => 'Pendente', 2 => 'Quitado'],
        ];
    }

    /**
     * Total de cada item = valor + multa − desconto.
     * Receita (tipo 1) soma e despesa (tipo 2) subtrai no total geral.
     */
    public function balance(array $filters): array
    {
        $items = $this->repository->getBalanceItems(
            $this->toDatabaseDate($filters['datei']),
            $this->toDatabaseDate($filters['datef']),
            (int) $filters['idmovement'],
            (int) $filters['subrubric'],
            (int) $filters['situation']
        );

        [$rows, $totals] = $this->financeRows($items);

        return [
            'items' => $rows,
            'totals' => $totals,
            'filters' => [
                'period' => $filters['datei'] . ' - ' . $filters['datef'],
                'movement' => $this->repository->getDescription('tb_Movimento', 'idMovimento', (int) $filters['idmovement']),
                'rubric' => $this->repository->getDescription('tb_Rubrica', 'idRubrica', (int) $filters['rubric']),
                'subrubric' => $this->repository->getDescription('tb_SubRubrica', 'idSubRubrica', (int) $filters['subrubric']),
                'situation' => (int) $filters['situation'] === 1 ? 'Pendente' : 'Quitado',
            ],
        ];
    }

    /*
     * ------------------------------------------------------------
     * FLUXO DE CAIXA
     * ------------------------------------------------------------
     */

    public function cashFlow(array $filters): array
    {
        $items = $this->repository->getCashFlowItems(
            $this->toDatabaseDate($filters['datei']),
            $this->toDatabaseDate($filters['datef']),
            (int) $filters['idmovement']
        );

        [$rows, $totals] = $this->financeRows($items);

        return [
            'items' => $rows,
            'totals' => $totals,
            'filters' => [
                'period' => $filters['datei'] . ' - ' . $filters['datef'],
                'movement' => $this->repository->getDescription('tb_Movimento', 'idMovimento', (int) $filters['idmovement']),
            ],
        ];
    }

    /**
     * Linhas e totais dos relatórios financeiros (balancete e fluxo).
     * Total de cada item = valor + multa − desconto.
     * Receita (tipo 1) soma e despesa (tipo 2) subtrai no total geral.
     */
    private function financeRows($items): array
    {
        $totals = ['value' => 0.0, 'mulct' => 0.0, 'discount' => 0.0, 'full' => 0.0];

        $rows = $items->map(function ($item) use (&$totals) {
            $value = (float) $item->value;
            $mulct = (float) $item->mulct;
            $discount = (float) $item->discount;
            $total = $value + $mulct - $discount;
            $isIncome = (int) $item->type === 1;

            $totals['value'] += $value;
            $totals['mulct'] += $mulct;
            $totals['discount'] += $discount;
            $totals['full'] += $isIncome ? $total : -$total;

            return [
                'duedate' => $this->formatDate($item->duedate),
                'paydate' => $this->formatDate($item->paydate),
                'description' => $item->description,
                'generaldescription' => $item->generaldescription,
                'paynumber' => $item->paynumber,
                'value' => $value,
                'mulct' => $mulct,
                'discount' => $discount,
                'total' => $total,
                'income' => $isIncome,
            ];
        })->all();

        return [$rows, $totals];
    }

    private function toDatabaseDate(string $date): string
    {
        return Carbon::createFromFormat('!d/m/Y', $date)->format('Y-m-d');
    }

    /*
     * ------------------------------------------------------------
     * VEÍCULOS
     * ------------------------------------------------------------
     */

    /* Mesma lista de cores do cadastro de veículos */
    public const COLORS = [
        1 => 'AMARELO', 2 => 'AZUL', 3 => 'BEGE', 4 => 'BRANCO',
        5 => 'BORDO', 6 => 'CINZA', 7 => 'DOURADO', 8 => 'LARANJA',
        9 => 'MARROM', 10 => 'PRATA', 11 => 'VERDE', 12 => 'VERMELHA',
        13 => 'PRETA', 14 => 'FANTASIA', 15 => 'INDEFINIDO', 16 => 'GRENA',
        17 => 'ROSA', 18 => 'ROXA',
    ];

    /**
     * Colunas disponíveis (as mesmas do relatório do front React).
     */
    public function vehicleColumnsAvailable(): array
    {
        return [
            'name' => 'Associado',
            'board' => 'Placa',
            'cpf_cnpj' => 'CPF/CNPJ',
            'frame' => 'Chassi',
            'renavan' => 'Renavan',
            'price' => 'Preço R$',
            'model' => 'Modelo de veículo',
            'yearmodel' => 'Ano/Modelo',
            'color' => 'Cor',
        ];
    }

    public function vehicleTypes()
    {
        return $this->repository->getActiveVehicleTypes();
    }

    /**
     * @param array $input filtros vindos da tela (checkboxes)
     */
    public function vehicles(array $input): array
    {
        $active = !empty($input['active']);
        $inactive = !empty($input['inactive']);
        $withEngine = !empty($input['withengine']);
        $withoutEngine = !empty($input['withoutengine']);

        $filters = [
            // Regra do antigo: nenhum ou só "ativos" = ativos; só "inativos" = inativos; os dois = todos
            'status' => $active && $inactive ? null : ($inactive ? 0 : 1),
            // Só um dos dois marcados filtra; nenhum ou os dois = todos
            'engine' => $withEngine === $withoutEngine ? null : $withEngine,
            'tracker' => !empty($input['tracker']),
            'blocker' => !empty($input['blocker']),
            'cover' => !empty($input['cover']),
            'vehicletype' => !empty($input['vehicletype']) ? (int) $input['vehicletype'] : null,
        ];

        return $this->repository->getVehiclesReport($filters)
            ->map(function ($vehicle) {
                $price = $vehicle->fipe !== null && $vehicle->fipe !== ''
                    ? $vehicle->fipe
                    : $vehicle->value;

                return [
                    'name' => $vehicle->rs ?: trim($vehicle->name . ' ' . ($vehicle->lastname ?? '')),
                    'board' => mb_strtoupper((string) $vehicle->board),
                    'cpf_cnpj' => $vehicle->cpf ?: ($vehicle->cnpj ?? ''),
                    'frame' => mb_strtoupper((string) $vehicle->frame),
                    'renavan' => (string) $vehicle->renavan,
                    'price' => $price !== null && $price !== '' ? round((float) $price, 2) : null,
                    'model' => mb_strtoupper(trim(($vehicle->brand ?? '') . ' ' . ($vehicle->model ?? ''))),
                    'yearmodel' => trim(($vehicle->yearmanufacture ?? '') . '/' . ($vehicle->yearmodel ?? ''), '/'),
                    'color' => self::COLORS[(int) $vehicle->color] ?? '',
                ];
            })
            ->all();
    }

    /**
     * Veículos com motor (Relatorio_model->getVehiclesEngine):
     * veículos ativos, com motor, de associados ativos.
     */
    public function vehiclesWithEngine(): array
    {
        return $this->vehicles(['active' => 1, 'withengine' => 1]);
    }

    /**
     * Colunas do relatório de veículos com motor (sem preço, como no antigo).
     */
    public function engineColumnsAvailable(): array
    {
        return array_diff_key($this->vehicleColumnsAvailable(), ['price' => true]);
    }

    /**
     * Colunas escolhidas na tela, na ordem padrão (todas se nenhuma).
     */
    public function selectedVehicleColumns(array $selected, ?array $available = null): array
    {
        $available ??= $this->vehicleColumnsAvailable();
        $chosen = array_intersect_key($available, array_flip($selected));

        return $chosen ?: $available;
    }

    /*
     * ------------------------------------------------------------
     * ASSOCIADOS
     * ------------------------------------------------------------
     */

    /**
     * Opções do relatório (as mesmas caixas do front React).
     */
    public function associateOptions(): array
    {
        return [
            'contact' => 'Contato',
            'partner' => 'Sócios',
            'partnercontact' => 'Contatos de sócios',
            'quota' => 'Quota',
            'address' => 'Cidade/Estado',
        ];
    }

    public function states()
    {
        return $this->repository->getStates();
    }

    /**
     * Colunas conforme as opções marcadas (ID e Nome sempre).
     */
    public function associateColumns(array $input): array
    {
        $columns = ['id' => 'ID', 'name' => 'Nome'];

        if (!empty($input['contact'])) {
            $columns['contact'] = 'Contato';
        }

        if (!empty($input['partner'])) {
            $columns['partners'] = 'Sócios';
        }

        if (!empty($input['quota'])) {
            $columns['quota'] = 'Quotas';
        }

        if (!empty($input['address'])) {
            $columns['address'] = 'Cidade/Estado';
        }

        return $columns;
    }

    /**
     * Situação como no antigo: só "Ativos" ou nenhum = ativos;
     * só "Desativados" = desativados; os dois = todos.
     */
    public function associates(array $input): array
    {
        $active = !empty($input['active']);
        $inactive = !empty($input['inactive']);
        $status = $active && $inactive ? null : ($inactive ? 0 : 1);

        $associates = $this->repository->getAssociatesReport(
            $status,
            !empty($input['idcity']) ? (int) $input['idcity'] : null
        );

        $ids = $associates->pluck('idperson')->all();

        $partners = !empty($input['partner'])
            ? $this->repository->getPartners($ids)
            : collect();

        $contactIds = !empty($input['contact']) ? $ids : [];

        if (!empty($input['partner']) && !empty($input['partnercontact'])) {
            $contactIds = array_merge(
                $contactIds,
                $partners->flatten(1)->pluck('idperson')->all()
            );
        }

        $contacts = $this->repository->getContacts(array_unique($contactIds));

        return $associates->map(function ($associate) use ($input, $partners, $contacts) {
            $row = [
                'id' => $associate->idperson,
                'name' => $associate->rs ?: trim($associate->firstname . ' ' . ($associate->lastname ?? '')),
                'contact' => [],
                'partners' => [],
                'quota' => (int) $associate->totalquota,
                'address' => trim(($associate->city ?? '') . ' - ' . ($associate->uf ?? ''), ' -'),
            ];

            if (!empty($input['contact'])) {
                $row['contact'] = $this->contactLines($contacts[$associate->idperson] ?? collect());
            }

            foreach ($partners[$associate->idperson] ?? [] as $partner) {
                $line = trim($partner->firstname . ' ' . ($partner->lastname ?? ''));

                if (!empty($input['partnercontact'])) {
                    $partnerContacts = $this->contactLines($contacts[$partner->idperson] ?? collect());

                    if ($partnerContacts) {
                        $line .= ' (' . implode('; ', $partnerContacts) . ')';
                    }
                }

                $row['partners'][] = $line;
            }

            return $row;
        })->all();
    }

    /**
     * "Nome - número" ou "Nome - e-mail", como no React.
     */
    private function contactLines($contacts): array
    {
        return $contacts
            ->map(fn ($contact) => trim(($contact->name ?? '') . ' - ' . ($contact->number ?: $contact->email), ' -'))
            ->filter()
            ->values()
            ->all();
    }

    /*
     * ------------------------------------------------------------
     * SINISTROS
     * ------------------------------------------------------------
     */

    public function sinisters(): array
    {
        $sinisters = $this->repository->getActiveSinisters();

        $boards = $this->repository->getSinisterBoards(
            $sinisters->pluck('id')->all()
        );

        return $sinisters->map(fn ($sinister) => [
            'id' => $sinister->id,
            'associate' => trim($sinister->name . ' ' . ($sinister->lastname ?? '')),
            'datesinister' => $this->formatDate($sinister->datesinister),
            'datei' => $this->formatDate($sinister->datei),
            'datef' => $this->formatDate($sinister->datef),
            'boards' => ($boards[$sinister->id] ?? collect())
                ->map(fn ($board) => [
                    'board' => mb_strtoupper((string) $board->board),
                    'frame' => mb_strtoupper((string) $board->frame),
                ])
                ->values()
                ->all(),
        ])->all();
    }

    private function formatDate(?string $date): ?string
    {
        return $date ? Carbon::parse($date)->format('d/m/Y') : null;
    }

    private function vehicleRow($vehicle): array
    {
        return [
            'idvehicle' => (int) $vehicle->idvehicle,
            'board' => mb_strtoupper((string) $vehicle->board),
            'brandvehicle' => mb_strtoupper((string) $vehicle->brandvehicle),
            'modelvehicle' => mb_strtoupper((string) $vehicle->modelvehicle),
            'year' => trim(($vehicle->manufactureyear ?? '') . '/' . ($vehicle->modelyear ?? ''), '/'),
            'codfipe' => $vehicle->codfipe ?? null,
            'monthly' => $vehicle->monthly,
            'quota' => $vehicle->quota,
            'admintax' => $vehicle->admintax,
        ];
    }

    private function matches(array $item, string $search): bool
    {
        $texts = [$item['associate'], $item['fullname']];

        foreach ($item['vehicles'] as $vehicle) {
            $texts[] = $vehicle['board'];

            foreach ($vehicle['annex'] as $annex) {
                $texts[] = $annex['board'];
            }
        }

        foreach ($texts as $text) {
            if (str_contains(mb_strtolower((string) $text), $search)) {
                return true;
            }
        }

        return false;
    }
}
