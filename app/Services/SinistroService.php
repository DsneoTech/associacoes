<?php

namespace App\Services;

use App\Models\Sinistro;
use App\Repositories\SinistroRepository;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class SinistroService
{
    private const STATUS_ACTIVE = 1;
    private const STATUS_INACTIVE = 0;

    private const PROGRESS_OPENING = 1;
    private const PROGRESS_CLOSING = 3;

    private const IMAGE_EXTENSIONS = ['jpg', 'jpeg', 'png'];

    /* Altura da miniatura das imagens, como no sistema antigo */
    private const THUMB_HEIGHT = 80;

    /* Rubrica "SINISTROS", onde nasce a SubRubrica de cada sinistro */
    private const RUBRICA_SINISTER = 2;

    public function __construct(
        private SinistroRepository $repository,
        private EventoService $eventoService
    ) {
    }

    public function paginate(
        array $filters = [],
        int $perPage = 15
    ) {
        $sinisters = $this->repository->paginate(
            $filters,
            $perPage
        );

        $boards = $this->repository->getBoardsBySinisters(
            $sinisters->getCollection()
                ->pluck('idsinister')
                ->all()
        );

        $sinisters->getCollection()->transform(
            function ($sinister) use ($boards) {
                $sinister->finished = !empty($sinister->datef);

                $sinister->associate = trim(
                    ($sinister->firstname ?? '') . ' ' .
                    ($sinister->lastname ?? '')
                );

                $sinister->boards = ($boards[$sinister->idsinister] ?? collect())
                    ->pluck('board')
                    ->map(fn ($board) => mb_strtoupper((string) $board))
                    ->all();

                $sinister->datesinister = $this->formatDate(
                    $sinister->datesinister
                );

                $sinister->datef = $this->formatDate(
                    $sinister->datef
                );

                return $sinister;
            }
        );

        return $sinisters;
    }

    /**
     * Desativa o sinistro (Status = 0).
     * Sinistro encerrado não pode ser desativado (regra da tela antiga).
     *
     * @return string|null mensagem de erro ou null em caso de sucesso
     */
    public function destroy(int $idSinistro): ?string
    {
        $sinister = $this->repository->findSinister($idSinistro);

        if (!$sinister || (int) $sinister->Status !== self::STATUS_ACTIVE) {
            return 'Sinistro não encontrado.';
        }

        if (!empty($sinister->DataF)) {
            return 'Sinistro encerrado não pode ser desativado.';
        }

        $this->repository->changeStatus(
            $idSinistro,
            self::STATUS_INACTIVE
        );

        return null;
    }

    public function restore(int $idSinistro): bool
    {
        $sinister = $this->repository->findSinister($idSinistro);

        if (!$sinister) {
            return false;
        }

        $this->repository->changeStatus(
            $idSinistro,
            self::STATUS_ACTIVE
        );

        return true;
    }

    /**
     * Tipos de sinistro por veículo (sys_SinistroVeiculo.TipoSinistro).
     */
    public function getSinisterTypes(): array
    {
        return [
            1 => 'Sinistro',
            4 => 'Roubo',
            2 => 'Furto',
            3 => 'Perda total',
            5 => 'Recuperado',
        ];
    }

    /*
     * ------------------------------------------------------------
     * VISUALIZAR / EDITAR
     * ------------------------------------------------------------
     */

    /**
     * Sinistro com veículos, andamentos ativos e anexos
     * (Sinistro_model->getOne).
     */
    public function find(int $idSinistro)
    {
        $sinister = $this->repository->find($idSinistro);

        if (!$sinister) {
            return null;
        }

        $sinister->finished = !empty($sinister->datef);
        $sinister->active = (int) $sinister->status === self::STATUS_ACTIVE;

        $sinister->associate = trim(
            ($sinister->firstname ?? '') . ' ' .
            ($sinister->lastname ?? '')
        );

        $sinister->datesinister = $this->formatDate($sinister->datesinister);
        $sinister->datei = $this->formatDate($sinister->datei);
        $sinister->datef = $this->formatDate($sinister->datef);

        $sinister->setAttribute(
            'boards',
            ($this->repository->getBoardsBySinisters([$idSinistro])[$idSinistro] ?? collect())
                ->map(fn ($board) => [
                    'idvehicle' => $board->idvehicle,
                    'board' => mb_strtoupper((string) $board->board),
                    'frame' => mb_strtoupper((string) $board->frame),
                    'sinistertype' => $board->sinistertype,
                ])
                ->values()
                ->all()
        );

        $progressList = $this->repository->getProgress($idSinistro);

        $annexes = $this->repository->getAnnexesByProgress(
            array_column($progressList, 'idprogress')
        );

        $sinister->setAttribute(
            'progress',
            array_map(function (array $progress) use ($annexes) {
                $progress['date'] = $this->formatDate($progress['date']);

                $progress['annexes'] = ($annexes[$progress['idprogress']] ?? collect())
                    ->map(function (array $annex) {
                        $annex['url'] = $this->annexUrl($annex['file']);
                        $annex['thumburl'] = $this->annexUrl(
                            $annex['thumb'] ?: $annex['file']
                        );

                        return $annex;
                    })
                    ->values()
                    ->all();

                return $progress;
            }, $progressList)
        );

        return $sinister;
    }

    /**
     * Só a data do sinistro é editável (Sinistro_model->Update / tela antiga).
     *
     * @return string|null mensagem de erro ou null em caso de sucesso
     */
    public function update(
        int $idSinistro,
        array $data
    ): ?string {
        $error = $this->editBlockReason($idSinistro);

        if ($error) {
            return $error;
        }

        $this->repository->updateSinister($idSinistro, [
            'DataSinistro' => $this->parseDate(
                $data['datesinister']
            )->format('Y-m-d'),
        ]);

        return null;
    }

    /**
     * Motivo para não permitir editar (ou null se pode editar).
     */
    public function editBlockReason(int $idSinistro): ?string
    {
        $sinister = $this->repository->findSinister($idSinistro);

        if (!$sinister) {
            return 'Sinistro não encontrado.';
        }

        if ((int) $sinister->Status !== self::STATUS_ACTIVE) {
            return 'Sinistro desativado não pode ser editado.';
        }

        if (!empty($sinister->DataF)) {
            return 'Sinistro encerrado não pode ser editado.';
        }

        return null;
    }

    public function getProgressTypes(): array
    {
        return [
            1 => 'Abertura',
            2 => 'Andamento',
            3 => 'Fechamento',
        ];
    }

    /**
     * Arquivos do sistema antigo ficam em "includes/...";
     * os novos ficam no disco public do Laravel.
     */
    private function annexUrl(?string $path): ?string
    {
        if (!$path) {
            return null;
        }

        if (str_starts_with($path, 'includes/')) {
            $base = config('services.legacy_files.url') ?: url('/');

            return rtrim($base, '/') . '/' . $path;
        }

        return asset('storage/' . $path);
    }

    /*
     * ------------------------------------------------------------
     * ANDAMENTOS
     * ------------------------------------------------------------
     */

    /**
     * Cadastro de andamento (AndamentoSinistro->Progress + Anexos_post).
     * Fechamento usa título/descrição fixos e encerra o sinistro.
     *
     * @return string|null mensagem de erro ou null em caso de sucesso
     */
    public function createProgress(
        int $idSinistro,
        array $data,
        array $files = []
    ): ?string {
        $error = $this->progressBlockReason($idSinistro);

        if ($error) {
            return $error;
        }

        $typeProgress = (int) $data['typeprogress'];
        $today = now()->format('Y-m-d');
        $storedFiles = [];

        try {
            DB::transaction(function () use (
                $idSinistro,
                $data,
                $files,
                $typeProgress,
                $today,
                &$storedFiles
            ) {
                if ($typeProgress === self::PROGRESS_CLOSING) {
                    $title = 'Fechamento de Sinistro.';
                    $description = 'Efetuada o fechamento do processo de sinistro.';
                } else {
                    $title = $data['title'];
                    $description = $data['description'];
                }

                $progress = $this->repository->createProgress([
                    'idSinistro' => $idSinistro,
                    'Data' => $today,
                    'Titulo' => $title,
                    'Descricao' => $description,
                    'TipoAndamento' => $typeProgress,
                    'Status' => self::STATUS_ACTIVE,
                ]);

                if ($typeProgress === self::PROGRESS_CLOSING) {
                    $this->repository->finishSinister($idSinistro, $today);
                }

                foreach ($files as $file) {
                    if ($file instanceof UploadedFile) {
                        $this->storeAnnex(
                            $idSinistro,
                            $progress->idAndamentoSinistro,
                            $file,
                            $storedFiles
                        );
                    }
                }
            });
        } catch (Throwable $exception) {
            // Banco voltou atrás: remove os arquivos já gravados.
            Storage::disk('public')->delete($storedFiles);

            throw $exception;
        }

        return null;
    }

    /**
     * Desativa o andamento (Status = 0), como no antigo.
     *
     * @return string|null mensagem de erro ou null em caso de sucesso
     */
    public function destroyProgress(
        int $idSinistro,
        int $idProgress
    ): ?string {
        return $this->changeProgressStatus(
            $idSinistro,
            $idProgress,
            self::STATUS_INACTIVE
        );
    }

    public function restoreProgress(
        int $idSinistro,
        int $idProgress
    ): ?string {
        return $this->changeProgressStatus(
            $idSinistro,
            $idProgress,
            self::STATUS_ACTIVE
        );
    }

    /**
     * Motivo para não permitir mexer nos andamentos (ou null).
     */
    public function progressBlockReason(int $idSinistro): ?string
    {
        $sinister = $this->repository->findSinister($idSinistro);

        if (!$sinister) {
            return 'Sinistro não encontrado.';
        }

        if ((int) $sinister->Status !== self::STATUS_ACTIVE) {
            return 'Sinistro desativado.';
        }

        if (!empty($sinister->DataF)) {
            return 'Sinistro já finalizado.';
        }

        return null;
    }

    private function changeProgressStatus(
        int $idSinistro,
        int $idProgress,
        int $status
    ): ?string {
        $error = $this->progressBlockReason($idSinistro);

        if ($error) {
            return $error;
        }

        if (!$this->repository->findProgress($idSinistro, $idProgress)) {
            return 'Andamento não encontrado.';
        }

        $this->repository->changeProgressStatus($idProgress, $status);

        return null;
    }

    /**
     * Grava o arquivo em storage/app/public/sinisters/{id}
     * e cria a miniatura das imagens.
     *
     * Cada arquivo gravado entra em $storedFiles na hora,
     * para ser apagado se a transação falhar.
     */
    private function storeAnnex(
        int $idSinistro,
        int $idProgress,
        UploadedFile $file,
        array &$storedFiles
    ): void {
        $extension = strtolower($file->getClientOriginalExtension());
        $directory = "sinisters/{$idSinistro}";
        $name = $idProgress . '_' . uniqid();

        $path = $file->storeAs(
            $directory,
            "{$name}.{$extension}",
            'public'
        );

        if ($path === false) {
            throw new \RuntimeException('Não foi possível gravar o anexo.');
        }

        $storedFiles[] = $path;
        $thumb = null;

        if (in_array($extension, self::IMAGE_EXTENSIONS, true)) {
            $thumb = $this->createThumb(
                $path,
                "{$directory}/{$name}_thumb.{$extension}"
            ) ?? $path;

            if ($thumb !== $path) {
                $storedFiles[] = $thumb;
            }
        }

        $this->repository->createAnnex([
            'idAndamentoSinistro' => $idProgress,
            'Tipo' => '.' . $extension,
            'Arquivo' => $path,
            'Thumb' => $thumb,
        ]);
    }

    /**
     * Miniatura com 80px de altura (GD). Sem GD, usa a imagem original.
     */
    private function createThumb(
        string $path,
        string $thumbPath
    ): ?string {
        if (!function_exists('imagecreatefromstring')) {
            return null;
        }

        $disk = Storage::disk('public');
        $image = @imagecreatefromstring($disk->get($path));

        if (!$image) {
            return null;
        }

        $width = imagesx($image);
        $height = imagesy($image);

        if ($height <= self::THUMB_HEIGHT) {
            imagedestroy($image);

            return null;
        }

        $thumbWidth = max(1, (int) round($width * self::THUMB_HEIGHT / $height));
        $thumb = imagecreatetruecolor($thumbWidth, self::THUMB_HEIGHT);

        imagealphablending($thumb, false);
        imagesavealpha($thumb, true);

        imagecopyresampled(
            $thumb,
            $image,
            0,
            0,
            0,
            0,
            $thumbWidth,
            self::THUMB_HEIGHT,
            $width,
            $height
        );

        ob_start();

        str_ends_with($thumbPath, '.png')
            ? imagepng($thumb)
            : imagejpeg($thumb, null, 85);

        $disk->put($thumbPath, ob_get_clean());

        imagedestroy($image);
        imagedestroy($thumb);

        return $thumbPath;
    }

    /*
     * ------------------------------------------------------------
     * CADASTRO
     * ------------------------------------------------------------
     */

    /**
     * Mesma busca de associados usada em Eventos
     * (ativos, permissão 2 ou 4), igual ao Pessoa_model->Search antigo.
     */
    public function searchAssociates(string $search)
    {
        return $this->eventoService->searchAssociates($search);
    }

    /**
     * Veículo pela placa, com a data da última ocorrência.
     */
    public function findVehicleByBoard(string $board): ?array
    {
        $vehicle = $this->repository->findVehicleByBoard(trim($board));

        if (!$vehicle) {
            return null;
        }

        return $this->formatBoard($vehicle);
    }

    /**
     * Veículos do associado e se ele teve sinistro
     * nos 12 meses anteriores à data do sinistro.
     */
    public function getAssociateVehicles(
        int $idPessoa,
        ?string $dateSinister
    ): array {
        $date = $dateSinister
            ? $this->parseDate($dateSinister)
            : null;

        return [
            'listboards' => $this->repository
                ->getVehiclesByPerson($idPessoa)
                ->map(fn ($vehicle) => $this->formatBoard($vehicle))
                ->values()
                ->all(),

            'hassinister' => $date
                ? $this->repository->hasSinisterInPeriod(
                    $idPessoa,
                    $date->copy()->subYear()->format('Y-m-d'),
                    $date->format('Y-m-d')
                )
                : null,
        ];
    }

    /**
     * Cadastro do sinistro (Sinistro_model->Create):
     * sinistro, placas, andamento de abertura, SubRubrica
     * e foto do rateio, tudo na mesma transação.
     */
    public function create(array $data): Sinistro
    {
        $person = $this->repository->findPerson((int) $data['idperson']);

        $boards = array_values($data['boards']);

        $boardNames = $this->repository->getBoardsByIds(
            array_column($boards, 'idvehicle')
        );

        return DB::transaction(function () use (
            $data,
            $person,
            $boards,
            $boardNames
        ) {
            $today = now()->format('Y-m-d');

            $sinister = $this->repository->createSinister([
                'idPessoa' => (int) $data['idperson'],
                'DataSinistro' => $this->parseDate(
                    $data['datesinister']
                )->format('Y-m-d'),
                'DataI' => $today,
                'Status' => self::STATUS_ACTIVE,
            ]);

            $this->repository->createSinisterVehicles(
                $sinister->idSinistro,
                $boards
            );

            $this->repository->createProgress([
                'idSinistro' => $sinister->idSinistro,
                'Data' => $today,
                'Titulo' => 'Abertura do Sinistro',
                'Descricao' => 'Efetuada a abertura do processo de sinistro.',
                'TipoAndamento' => self::PROGRESS_OPENING,
                'Status' => self::STATUS_ACTIVE,
            ]);

            $description = $sinister->idSinistro . ' - ' .
                $this->personName($person);

            foreach ($boards as $board) {
                $description .= ' - ' .
                    ($boardNames[(int) $board['idvehicle']] ?? '');
            }

            $this->repository->createSubRubrica([
                'idRubrica' => self::RUBRICA_SINISTER,
                'descricao' => mb_substr($description, 0, 200),
                'idPessoa' => 0,
                'Status' => self::STATUS_ACTIVE,
            ]);

            $this->repository->createRateioImage(
                $sinister->idSinistro,
                $this->buildRateioImage()
            );

            return $sinister;
        });
    }

    public function parseDate(string $date): ?Carbon
    {
        foreach (['d/m/Y', 'Y-m-d'] as $format) {
            try {
                $parsed = Carbon::createFromFormat('!' . $format, $date);

                if ($parsed && $parsed->format($format) === $date) {
                    return $parsed;
                }
            } catch (\Throwable) {
                // Tenta o próximo formato.
            }
        }

        return null;
    }

    private function formatBoard($vehicle): array
    {
        return [
            'idvehicle' => (int) $vehicle->idvehicle,
            'board' => $vehicle->board,
            'lastdate' => $this->formatDate(
                $this->repository->getLastSinisterDate(
                    (int) $vehicle->idvehicle
                )
            ),
        ];
    }

    /**
     * Nome como o sistema antigo enviava:
     * pessoa física = nome + sobrenome, jurídica = nome.
     */
    private function personName($person): string
    {
        if (!$person) {
            return '';
        }

        if ((int) $person->typeperson === 1) {
            return trim($person->firstname . ' ' . $person->lastname);
        }

        return (string) $person->firstname;
    }

    /**
     * Foto do rateio no momento do sinistro (Rateio_model->CreateImg),
     * gravada em sys_ImagemRateio no mesmo formato JSON do sistema antigo:
     * campos do banco como texto ("100.00", "6") e totais numéricos.
     */
    private function buildRateioImage(): string
    {
        $text = fn ($value) => $value === null ? null : (string) $value;
        $money = fn ($value) => $value === null
            ? null
            : number_format((float) $value, 2, '.', '');
        $number = fn ($value) => (float) $value == (int) $value
            ? (int) $value
            : (float) $value;

        $vehicles = $this->repository
            ->getRateioVehicles()
            ->groupBy('idperson');

        $image = ['assoc' => []];
        $totalQuota = 0;

        foreach ($this->repository->getRateioAssociates() as $associate) {
            $list = [];
            $totalTax = 0;
            $totalMonthly = 0;

            foreach ($vehicles[$associate->idperson] ?? [] as $vehicle) {
                $totalQuota += (float) $vehicle->quota;
                $totalTax += (float) $vehicle->admintax;
                $totalMonthly += (float) $vehicle->monthly;

                $list[] = [
                    'idboard' => $text($vehicle->idboard),
                    'board' => $text($vehicle->board),
                    'idperson' => $text($vehicle->idperson),
                    'admintax' => $money($vehicle->admintax),
                    'monthly' => $money($vehicle->monthly),
                    'quota' => $text($vehicle->quota),
                    'value' => $money($vehicle->value),
                    'fipe' => $money($vehicle->fipe),
                ];
            }

            $image['assoc'][] = [
                'person' => [
                    'idperson' => $text($associate->idperson),
                    'name' => $text($associate->name),
                    'typeperson' => $text($associate->typeperson),
                    'lastname' => $text($associate->lastname),
                    'rs' => $text($associate->rs),
                    'totalquota' => $associate->totalquota === null
                        ? null
                        : (string) $number($associate->totalquota),
                ],
                'payment' => [
                    'totalMonthly' => $number($totalMonthly),
                    'totalTax' => $number($totalTax),
                ],
                'vehicle' => $list,
            ];
        }

        $image['totalquota'] = $number($totalQuota);

        return json_encode($image);
    }

    private function formatDate(?string $date): ?string
    {
        return $date
            ? Carbon::parse($date)->format('d/m/Y')
            : null;
    }
}
