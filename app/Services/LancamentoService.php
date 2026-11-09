<?php

namespace App\Services;

use App\Repositories\LancamentoRepository;
use App\Models\Lancamento;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LancamentoService
{
    private const STATUS_ACTIVE = 1;
    private const STATUS_INACTIVE = 0;

    private const ITEM_OPEN = 1;
    private const ITEM_PAID = 2;

    public function __construct(
        private LancamentoRepository $repository
    ) {
    }

    public function paginate(
        array $filters = [],
        int $perPage = 15
    ) {
        $entries = $this->repository->paginate(
            $filters,
            $perPage
        );

        $entries->getCollection()->transform(function ($entry) {
            $entry->totalrelease = (float) $entry->totalrelease;
            $entry->totalparcels = (int) $entry->totalparcels;
            $entry->totalquitparcels = (int) $entry->totalquitparcels;

            $entry->quit = $entry->totalquitparcels === $entry->totalparcels;

            $entry->daterelease = $entry->daterelease
                ? Carbon::parse($entry->daterelease)->format('d/m/Y')
                : null;

            return $entry;
        });

        return $entries;
    }

    public function destroy(int $idLancamento): bool
    {
        $entry = $this->repository->findEntry($idLancamento);

        if (!$entry || (int) $entry->Status !== self::STATUS_ACTIVE) {
            return false;
        }

        return $this->repository->changeStatus(
            $idLancamento,
            self::STATUS_INACTIVE
        );
    }

    public function restore(int $idLancamento): bool
    {
        if (!$this->repository->findEntry($idLancamento)) {
            return false;
        }

        $this->repository->changeStatus(
            $idLancamento,
            self::STATUS_ACTIVE
        );

        return true;
    }

    /*
     * ------------------------------------------------------------
     * VISUALIZAR / EDITAR
     * ------------------------------------------------------------
     */

    public function find(int $idLancamento)
    {
        $entry = $this->repository->find($idLancamento);

        if (!$entry) {
            return null;
        }

        $entry->daterelease = $this->formatDate($entry->daterelease);

        $items = $this->repository->getItems($idLancamento)
            ->map(function ($item) {
                return [
                    'id' => (int) $item->id,
                    'itemstatus' => (string) $item->itemstatus,
                    'paynumber' => $item->paynumber,
                    'idrubric' => $item->idrubric,
                    'descriptionrubric' => $item->descriptionrubric,
                    'idsubrubric' => $item->idsubrubric,
                    'descriptionsubrubric' => $item->descriptionsubrubric,
                    'idmovement' => $item->idmovement,
                    'descriptionmovement' => $item->descriptionmovement,
                    'duedate' => $this->formatDate($item->duedate),
                    'paydate' => $this->formatDate($item->paydate),
                    'value' => $this->decimal($item->value),
                    'mulct' => $this->decimal($item->mulct),
                    'discount' => $this->decimal($item->discount),
                    'obs' => $item->obs,
                ];
            })
            ->values()
            ->all();

        $entry->setAttribute('items', $items);
        $entry->setAttribute(
            'total',
            array_sum(array_map(fn ($item) => (float) $item['value'], $items))
        );

        return $entry;
    }

    /**
     * Atualização (Lancamentos_model->Update + ItensLancamento_model->Create):
     * - data do lançamento passa a ser a do dia, como no antigo;
     * - itens removidos da lista são desativados;
     * - itens em aberto são atualizados e os novos são incluídos;
     * - itens já quitados não mudam (só o número da parcela).
     */
    public function update(int $idLancamento, array $data): bool
    {
        if (!$this->repository->find($idLancamento)) {
            return false;
        }

        $statuses = $this->repository->getItemStatuses($idLancamento);
        $items = array_values($data['items']);
        $total = count($items);

        $sentIds = array_filter(array_map(
            fn ($item) => (int) ($item['id'] ?? 0),
            $items
        ));

        foreach ($sentIds as $idItem) {
            if (!$statuses->has($idItem)) {
                throw ValidationException::withMessages([
                    'items' => 'Um dos itens não pertence a este lançamento.',
                ]);
            }
        }

        DB::transaction(function () use ($idLancamento, $data, $items, $total, $statuses, $sentIds) {
            $this->repository->updateEntry($idLancamento, [
                'DataLancamento' => now()->format('Y-m-d'),
                'DescricaoGeral' => $data['generaldescription'],
                'TipoLancamento' => (int) $data['typerelease'],
            ]);

            /* Removidos da lista: desativa, menos os já quitados */
            $removed = $statuses
                ->filter(fn ($status, $idItem) =>
                    (int) $status !== self::ITEM_PAID &&
                    !in_array((int) $idItem, $sentIds, true)
                )
                ->keys()
                ->all();

            $this->repository->deactivateItems($removed);

            $newItems = [];

            foreach ($items as $index => $item) {
                $payNumber = ($index + 1) . '/' . $total;
                $idItem = (int) ($item['id'] ?? 0);

                if (!$idItem) {
                    $newItems[] = $this->itemData($item, $idLancamento, $payNumber);
                    continue;
                }

                if ((int) $statuses[$idItem] === self::ITEM_PAID) {
                    $this->repository->updateItem($idItem, [
                        'NumeroPagamento' => $payNumber,
                    ]);
                    continue;
                }

                $itemData = $this->itemData($item, $idLancamento, $payNumber);
                unset($itemData['idLancamentos'], $itemData['Status']);

                $this->repository->updateItem($idItem, $itemData);
            }

            if ($newItems) {
                $this->repository->createItems($newItems);
            }
        });

        return true;
    }

    /**
     * Ids dos itens já quitados do lançamento (não editáveis).
     */
    public function paidItemIds(int $idLancamento): array
    {
        return $this->repository->getItemStatuses($idLancamento)
            ->filter(fn ($status) => (int) $status === self::ITEM_PAID)
            ->keys()
            ->map(fn ($id) => (int) $id)
            ->all();
    }

    /**
     * Itens no formato usado pela tela de edição.
     */
    public function editItems($entry): array
    {
        return array_map(
            fn ($item) => array_intersect_key($item, array_flip([
                'id', 'itemstatus', 'idrubric', 'descriptionrubric',
                'idsubrubric', 'descriptionsubrubric', 'idmovement',
                'duedate', 'value', 'obs', 'paydate', 'mulct', 'discount',
            ])),
            $entry->items
        );
    }

    private function formatDate(?string $date): ?string
    {
        return $date ? Carbon::parse($date)->format('d/m/Y') : null;
    }

    private function decimal($value): ?string
    {
        return $value === null ? null : number_format((float) $value, 2, '.', '');
    }

    /*
     * ------------------------------------------------------------
     * CADASTRO
     * ------------------------------------------------------------
     */

    public function getRubrics()
    {
        return $this->repository->getRubrics();
    }

    public function getSubRubrics(int $idRubrica)
    {
        return $this->repository->getSubRubrics($idRubrica);
    }

    public function getMovements()
    {
        return $this->repository->getMovements();
    }

    /**
     * Itens enviados no formulário com os nomes de rubrica/subrubrica,
     * para remontar a lista quando a validação falha.
     */
    public function hydrateOldItems(
        array $items,
        ?int $idLancamento = null
    ): array {
        $statuses = $idLancamento
            ? $this->repository->getItemStatuses($idLancamento)
            : collect();

        $info = $this->repository->getSubRubricInfo(
            array_filter(array_map(
                fn ($item) => (int) ($item['idsubrubric'] ?? 0),
                $items
            ))
        );

        return array_values(array_map(function ($item) use ($info, $statuses) {
            $sub = $info[(int) ($item['idsubrubric'] ?? 0)] ?? null;

            $item['descriptionsubrubric'] = $sub->description ?? '';
            $item['idrubric'] = $sub->idrubric ?? '';
            $item['descriptionrubric'] = $sub->descriptionrubric ?? '';

            /* Item já existente: a situação vem do banco, não do formulário */
            $item['itemstatus'] = !empty($item['id'])
                ? (string) ($statuses[(int) $item['id']] ?? '')
                : '';

            return $item;
        }, $items));
    }

    /**
     * Cadastro (Lancamentos_model->Create + ItensLancamento_model->Create).
     * A data do lançamento é a do dia; item com data de pagamento entra quitado.
     */
    public function create(array $data): Lancamento
    {
        return DB::transaction(function () use ($data) {
            $entry = $this->repository->createEntry([
                'DataLancamento' => now()->format('Y-m-d'),
                'DescricaoGeral' => $data['generaldescription'],
                'TipoLancamento' => (int) $data['typerelease'],
                'Status' => self::STATUS_ACTIVE,
            ]);

            $items = array_values($data['items']);
            $total = count($items);

            $this->repository->createItems(
                array_map(
                    fn ($item, $index) => $this->itemData(
                        $item,
                        $entry->idLancamentos,
                        ($index + 1) . '/' . $total
                    ),
                    $items,
                    array_keys($items)
                )
            );

            return $entry;
        });
    }

    private function itemData(
        array $item,
        int $idLancamento,
        string $payNumber
    ): array {
        $paid = !empty($item['paydate']);

        return [
            'idLancamentos' => $idLancamento,
            'idSubRubrica' => (int) $item['idsubrubric'],
            'idMovimento' => (int) $item['idmovement'],
            'Valor' => round((float) $item['value'], 2),
            'DataVencimento' => $this->toDatabaseDate($item['duedate']),
            'Observacao' => ($item['obs'] ?? null) ?: null,
            'SituacaoItem' => $paid ? self::ITEM_PAID : self::ITEM_OPEN,
            'DataQuitacao' => $paid ? $this->toDatabaseDate($item['paydate']) : null,
            'Multa' => $paid && ($item['mulct'] ?? '') !== '' ? round((float) $item['mulct'], 2) : null,
            'Desconto' => $paid && ($item['discount'] ?? '') !== '' ? round((float) $item['discount'], 2) : null,
            'NumeroPagamento' => $payNumber,
            'Status' => self::STATUS_ACTIVE,
        ];
    }

    private function toDatabaseDate(string $date): string
    {
        return Carbon::createFromFormat('!d/m/Y', $date)->format('Y-m-d');
    }

    public function getEntryTypes(): array
    {
        return [
            1 => 'Receita',
            2 => 'Despesa',
        ];
    }
}
