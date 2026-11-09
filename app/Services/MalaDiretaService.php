<?php

namespace App\Services;

use App\Mail\MalaDireta;
use App\Repositories\MalaDiretaRepository;
use Illuminate\Support\Facades\Mail;

class MalaDiretaService
{
    /* Domínio usado no cadastro de quem não tem e-mail (regra do antigo) */
    private const PLACEHOLDER_DOMAIN = 'cromo.com.br';

    /* Destinatários por mensagem (em cópia oculta) */
    private const CHUNK_SIZE = 50;

    public function __construct(
        private MalaDiretaRepository $repository
    ) {
    }

    /**
     * Separa quem recebe e quem não tem e-mail válido.
     *
     * @return array{emails: array<string>, noemail: array<array>}
     */
    public function recipients(): array
    {
        $emails = [];
        $noEmail = [];

        foreach ($this->repository->getAssociates() as $associate) {
            $email = mb_strtolower(trim((string) $associate->email));

            if ($this->isValidEmail($email)) {
                $emails[$email] = $email;
                continue;
            }

            $noEmail[] = [
                'idperson' => (int) $associate->idperson,
                'fullname' => trim($associate->name . ' ' . ($associate->lastname ?? '')),
                'rs' => $associate->rs,
                'contactnumber' => $associate->contactnumber,
                'contactname' => $associate->contactname,
            ];
        }

        return [
            'emails' => array_values($emails),
            'noemail' => $noEmail,
        ];
    }

    /**
     * Envia a mensagem para todos os associados com e-mail.
     * Os endereços vão em cópia oculta, em grupos, para um associado
     * não ver o e-mail dos outros.
     */
    public function send(string $subject, string $message): array
    {
        $recipients = $this->recipients();

        foreach (array_chunk($recipients['emails'], self::CHUNK_SIZE) as $chunk) {
            Mail::to(config('mail.from.address'), config('mail.from.name'))
                ->bcc($chunk)
                ->send(new MalaDireta($subject, $message));
        }

        return [
            'sent' => count($recipients['emails']),
            'noemail' => $recipients['noemail'],
        ];
    }

    private function isValidEmail(string $email): bool
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        return !str_ends_with($email, '@' . self::PLACEHOLDER_DOMAIN);
    }
}
