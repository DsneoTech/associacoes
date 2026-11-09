<?php

namespace App\Http\Controllers;

use App\Services\MalaDiretaService;
use Illuminate\Http\Request;
use Throwable;

class MalaDiretaController extends Controller
{
    public function __construct(
        private MalaDiretaService $service
    ) {
    }

    public function index()
    {
        $recipients = $this->service->recipients();

        return view('direct-mail.create', [
            'totalEmails' => count($recipients['emails']),
            'totalNoEmail' => count($recipients['noemail']),
        ]);
    }

    public function send(Request $request)
    {
        $validated = $request->validate([
            'subject' => [
                'required',
                'string',
                'max:60',
            ],
            'message' => [
                'required',
                'string',
                'max:10000',
            ],
        ], [
            'subject.required' => 'Informe o assunto.',
            'subject.max' => 'Preencha o assunto com no máximo 60 caracteres.',
            'message.required' => 'Informe a mensagem.',
        ]);

        set_time_limit(300);

        try {
            $result = $this->service->send(
                $validated['subject'],
                $validated['message']
            );
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Erro ao enviar e-mails. Verifique a configuração de e-mail do sistema.');
        }

        return redirect()
            ->route('direct-mail.index')
            ->with('success', "E-mails enviados com sucesso para {$result['sent']} associado(s).")
            ->with('noemail', $result['noemail']);
    }
}
