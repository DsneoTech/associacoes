<?php

namespace App\Services;

use App\Models\AndamentoEvento;
use App\Models\Evento;
use App\Repositories\EventoRepository;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class EventoService
{
    private const STATUS_ACTIVE = 1;
    private const STATUS_INACTIVE = 0;

    private const PROGRESS_OPENING = 1;
    private const PROGRESS_CLOSING = 3;

    public function __construct(
        private EventoRepository $repository
    ) {
    }

    public function paginate(
        array $filters = [],
        int $perPage = 10
    ) {
        $events = $this->repository->paginate(
            $filters,
            $perPage
        );

        $events->getCollection()->transform(
            function ($event) {
                $event->finished = !empty($event->datef);

                $event->associate = $this->formatAssociateName(
                    $event->typeperson,
                    $event->firstname,
                    $event->lastname,
                    $event->rs
                );

                if ($event->dateevent) {
                    $event->dateevent = Carbon::parse(
                        $event->dateevent
                    )->format('d/m/Y');
                }

                if ($event->datef) {
                    $event->datef = Carbon::parse(
                        $event->datef
                    )->format('d/m/Y');
                }

                return $event;
            }
        );

        return $events;
    }

    public function find(int $idEvento)
    {
        $event = $this->repository->find($idEvento);

        if (!$event) {
            return null;
        }

        $event->finished = !empty($event->datef);

        $event->associate = $this->formatAssociateName(
            $event->typeperson,
            $event->firstname,
            $event->lastname,
            $event->rs
        );

        $event->dateevent = $event->dateevent
            ? Carbon::parse($event->dateevent)->format('d/m/Y')
            : null;

        $event->datei = $event->datei
            ? Carbon::parse($event->datei)->format('d/m/Y')
            : null;

        $event->datef = $event->datef
            ? Carbon::parse($event->datef)->format('d/m/Y')
            : null;

        $progressList = $this->repository->getProgress($idEvento);

        $progressList = array_map(function (array $progress) {
            if (!empty($progress['date'])) {
                $progress['date'] = Carbon::parse(
                    $progress['date']
                )->format('d/m/Y');
            }

            $progress['annexes'] = $this->repository->getAnnexes(
                (int) $progress['idprogress']
            );

            return $progress;
        }, $progressList);

        $event->setAttribute('progress', $progressList);

        return $event;
    }

    public function create(array $data): Evento
    {
        return DB::transaction(function () use ($data) {
            $event = $this->repository->createEvent([
                'Titulo' => $data['title'],
                'TipoEvento' => (int) $data['eventtype'],
                'DataEvento' => $this->normalizeDate(
                    $data['dateevent']
                ),
                'DataI' => now()->format('Y-m-d'),
                'DataF' => null,
                'Status' => self::STATUS_ACTIVE,
                'idPessoa' => (int) $data['idperson'],
                'Responsavel' => $data['responsible'],
            ]);

            $this->repository->createProgress([
                'idEvento' => $event->idEvento,
                'Titulo' => 'Abertura do Evento',
                'Descricao' => 'Andamento criado automaticamente',
                'Data' => $this->normalizeDate($data['date']),
                'TipoAndamento' => self::PROGRESS_OPENING,
                'Status' => self::STATUS_ACTIVE,
            ]);

            return $event;
        });
    }

    public function update(
        int $idEvento,
        array $data
    ): bool {
        $event = $this->repository->find($idEvento);

        if (!$event) {
            return false;
        }

        if (!empty($event->datef)) {
            throw ValidationException::withMessages([
                'event' => 'Evento finalizado não pode ser editado.',
            ]);
        }

        return $this->repository->updateEvent(
            $idEvento,
            [
                'Titulo' => $data['title'],
                'TipoEvento' => (int) $data['eventtype'],
                'DataEvento' => $this->normalizeDate(
                    $data['dateevent']
                ),
                'Responsavel' => $data['responsible'],
            ]
        );
    }

    public function destroy(int $idEvento): bool
    {
        return $this->repository->changeEventStatus(
            $idEvento,
            self::STATUS_INACTIVE
        );
    }

    public function restore(int $idEvento): bool
    {
        return $this->repository->changeEventStatus(
            $idEvento,
            self::STATUS_ACTIVE
        );
    }

    public function createProgress(
        int $idEvento,
        array $data,
        array $files = []
    ): AndamentoEvento {
        $event = $this->repository->find($idEvento);

        if (!$event) {
            throw ValidationException::withMessages([
                'event' => 'Evento não encontrado.',
            ]);
        }

        if (!empty($event->datef)) {
            throw ValidationException::withMessages([
                'event' => 'Evento já finalizado.',
            ]);
        }

        return DB::transaction(function () use (
            $idEvento,
            $data,
            $files
        ) {
            $typeProgress = (int) $data['typeprogress'];

            if ($typeProgress === self::PROGRESS_CLOSING) {
                $title = 'Fechamento do Evento';
                $description = 'Efetuado o fechamento do evento.';
            } else {
                $title = $data['title'];
                $description = $data['description'];
            }

            $progress = $this->repository->createProgress([
                'idEvento' => $idEvento,
                'Titulo' => $title,
                'Descricao' => $description,
                'Data' => $this->normalizeDate($data['date']),
                'TipoAndamento' => $typeProgress,
                'Status' => self::STATUS_ACTIVE,
            ]);

            if ($typeProgress === self::PROGRESS_CLOSING) {
                $this->repository->finishEvent(
                    $idEvento,
                    $this->normalizeDate($data['date'])
                );
            }

            foreach ($files as $file) {
                if ($file instanceof UploadedFile) {
                    $this->storeAnnex(
                        $idEvento,
                        $progress->idAndamentoEvento,
                        $file
                    );
                }
            }

            return $progress;
        });
    }

    public function destroyProgress(int $idProgress): bool
    {
        $progress = $this->repository->findProgress($idProgress);

        if (!$progress) {
            return false;
        }

        return DB::transaction(function () use ($progress) {
            $updated = $this->repository->changeProgressStatus(
                $progress->idAndamentoEvento,
                self::STATUS_INACTIVE
            );

            if (
                $updated &&
                (int) $progress->TipoAndamento === self::PROGRESS_CLOSING
            ) {
                $anotherClosingProgress =
                    $this->repository->getLastActiveClosingProgress(
                        (int) $progress->idEvento
                    );

                if (!$anotherClosingProgress) {
                    $this->repository->reopenEvent(
                        (int) $progress->idEvento
                    );
                }
            }

            return $updated;
        });
    }

    public function restoreProgress(int $idProgress): bool
    {
        $progress = $this->repository->findProgress($idProgress);

        if (!$progress) {
            return false;
        }

        return DB::transaction(function () use ($progress) {
            $updated = $this->repository->changeProgressStatus(
                $progress->idAndamentoEvento,
                self::STATUS_ACTIVE
            );

            if (
                $updated &&
                (int) $progress->TipoAndamento === self::PROGRESS_CLOSING
            ) {
                $this->repository->finishEvent(
                    (int) $progress->idEvento,
                    $progress->Data
                        ? Carbon::parse($progress->Data)->format('Y-m-d')
                        : now()->format('Y-m-d')
                );
            }

            return $updated;
        });
    }

    public function getAnnexes(int $idProgress): array
    {
        return $this->repository->getAnnexes($idProgress);
    }

    public function deleteAnnex(int $idAnnex): bool
    {
        $annex = $this->repository->findAnnex($idAnnex);

        if (!$annex) {
            return false;
        }

        if (!empty($annex->Arquivo)) {
            Storage::disk('public')->delete($annex->Arquivo);
        }

        if (!empty($annex->Thumb)) {
            Storage::disk('public')->delete($annex->Thumb);
        }

        return $this->repository->deleteAnnex($idAnnex);
    }

    public function searchAssociates(string $search)
    {
        if (mb_strlen(trim($search)) < 2) {
            return collect();
        }

        return $this->repository
            ->searchAssociates(trim($search))
            ->map(function ($associate) {
                return [
                    'idperson' => $associate->idperson,
                    'typeperson' => (int) $associate->typeperson,
                    'firstname' => $associate->firstname,
                    'lastname' => $associate->lastname,
                    'rs' => $associate->rs,
                    'fullname' => $this->formatAssociateName(
                        $associate->typeperson,
                        $associate->firstname,
                        $associate->lastname,
                        $associate->rs
                    ),
                ];
            });
    }

    public function getEventTypes(): array
    {
        return [
            1 => 'Entrada de associado',
            2 => 'Transferência de titularidade (Veículo)',
            3 => 'Desativação por solicitação do associado',
            4 => 'Desativação por inadimplência',
            5 => 'Substituição de veículo',
            6 => 'Alteração de placa',
            7 => 'Erro de digitação',
            8 => 'Cancelamento de boleto/lançamento',
            9 => 'Outros',
        ];
    }

    public function getProgressTypes(): array
    {
        return [
            1 => 'Abertura',
            2 => 'Andamento',
            3 => 'Finalização',
        ];
    }

    private function storeAnnex(
        int $idEvento,
        int $idProgress,
        UploadedFile $file
    ): void {
        if (!$file->isValid()) {
            throw new RuntimeException(
                'Arquivo inválido enviado para o andamento.'
            );
        }

        $extension = strtolower(
            $file->getClientOriginalExtension()
        );

        $allowedExtensions = [
            'jpg',
            'jpeg',
            'png',
            'pdf',
            'doc',
            'docx',
            'xls',
            'xlsx',
        ];

        if (!in_array($extension, $allowedExtensions, true)) {
            throw ValidationException::withMessages([
                'files' => 'Tipo de arquivo não permitido.',
            ]);
        }

        $directory = "events/{$idEvento}";

        $fileName = sprintf(
            '%d_%s.%s',
            $idProgress,
            uniqid(),
            $extension
        );

        $path = $file->storeAs(
            $directory,
            $fileName,
            'public'
        );

        $thumbPath = null;

        if (
            in_array(
                $extension,
                ['jpg', 'jpeg', 'png'],
                true
            )
        ) {
            /*
             * Por enquanto usa a imagem original como visualização.
             * Depois podemos gerar uma miniatura real com Intervention Image.
             */
            $thumbPath = $path;
        }

        $this->repository->createAnnex([
            'idAndamentoEvento' => $idProgress,
            'Tipo' => '.' . $extension,
            'Arquivo' => $path,
            'Thumb' => $thumbPath,
        ]);
    }

    private function normalizeDate(string $date): string
    {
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
            'dateevent' => 'Data do evento inválida.',
        ]);
    }

    private function formatAssociateName(
        mixed $personType,
        ?string $firstname,
        ?string $lastname,
        ?string $companyName
    ): string {
        if ((int) $personType === 1) {
            return trim(
                ($firstname ?? '') . ' ' . ($lastname ?? '')
            );
        }

        return $companyName
            ?: ($firstname ?? 'Associado não informado');
    }
}