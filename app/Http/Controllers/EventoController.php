<?php

namespace App\Http\Controllers;

use App\Services\EventoService;
use Illuminate\Http\Request;

class EventoController extends Controller
{
    public function __construct(
        private EventoService $service
    ) {
    }

    public function index(Request $request)
    {
        $filters = [
            'search' => $request->get('search'),
        ];

        $events = $this->service->paginate(
            $filters,
            10
        );

        if ($request->ajax()) {
            return view(
                'event.partials.table',
                compact('events', 'filters')
            );
        }

        return view(
            'event.list',
            compact('events', 'filters')
        );
    }

    public function create()
    {
        $eventTypes = $this->service->getEventTypes();

        return view(
            'event.create',
            compact('eventTypes')
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => [
                'required',
                'string',
                'max:300',
            ],
            'eventtype' => [
                'required',
                'integer',
                'between:1,9',
            ],
            'dateevent' => [
                'required',
                'string',
            ],
            'idperson' => [
                'required',
                'integer',
                'exists:tb_Pessoa,idPessoa',
            ],
            'responsible' => [
                'required',
                'string',
                'max:100',
            ],
        ], [
            'title.required' =>
                'Informe o título do evento.',

            'eventtype.required' =>
                'Selecione o tipo do evento.',

            'dateevent.required' =>
                'Informe a data do evento.',

            'idperson.required' =>
                'Selecione o associado.',

            'idperson.exists' =>
                'O associado selecionado não foi encontrado.',

            'responsible.required' =>
                'Informe o responsável pelo evento.',
        ]);

        $event = $this->service->create($validated);

        return redirect()
            ->route('event.show', $event->idEvento)
            ->with(
                'success',
                'Evento cadastrado com sucesso.'
            );
    }

    public function show($id)
    {
        $event = $this->service->find((int) $id);

        if (!$event) {
            return redirect()
                ->route('event.index')
                ->with(
                    'error',
                    'Evento não encontrado.'
                );
        }

        $eventTypes = $this->service->getEventTypes();
        $progressTypes = $this->service->getProgressTypes();

        return view(
            'event.show',
            compact(
                'event',
                'eventTypes',
                'progressTypes'
            )
        );
    }

    public function edit($id)
    {
        $event = $this->service->find((int) $id);

        if (!$event) {
            return redirect()
                ->route('event.index')
                ->with(
                    'error',
                    'Evento não encontrado.'
                );
        }

        if ($event->finished) {
            return redirect()
                ->route('event.show', $id)
                ->with(
                    'error',
                    'Evento finalizado não pode ser editado.'
                );
        }

        $eventTypes = $this->service->getEventTypes();

        return view(
            'event.edit',
            compact('event', 'eventTypes')
        );
    }

    public function update(
        Request $request,
        $id
    ) {
        $validated = $request->validate([
            'title' => [
                'required',
                'string',
                'max:300',
            ],
            'eventtype' => [
                'required',
                'integer',
                'between:1,9',
            ],
            'dateevent' => [
                'required',
                'string',
            ],
            'responsible' => [
                'required',
                'string',
                'max:100',
            ],
        ]);

        $updated = $this->service->update(
            (int) $id,
            $validated
        );

        if (!$updated) {
            return redirect()
                ->route('event.index')
                ->with(
                    'error',
                    'Evento não encontrado.'
                );
        }

        return redirect()
            ->route('event.show', $id)
            ->with(
                'success',
                'Evento atualizado com sucesso.'
            );
    }

    public function destroy($id)
    {
        $destroyed = $this->service->destroy(
            (int) $id
        );

        if (!$destroyed) {
            return redirect()
                ->route('event.index')
                ->with(
                    'error',
                    'Evento não encontrado.'
                );
        }

        return redirect()
            ->route('event.index')
            ->with(
                'success',
                'Evento desativado com sucesso.'
            );
    }

    public function restore($id)
    {
        $restored = $this->service->restore(
            (int) $id
        );

        if (!$restored) {
            return redirect()
                ->route('event.index')
                ->with(
                    'error',
                    'Evento não encontrado.'
                );
        }

        return redirect()
            ->route('event.index')
            ->with(
                'success',
                'Evento restaurado com sucesso.'
            );
    }

    public function storeProgress(
        Request $request,
        $id
    ) {
        $validated = $request->validate([
            'typeprogress' => [
                'required',
                'integer',
                'in:1,2,3',
            ],
            'title' => [
                'required_unless:typeprogress,3',
                'nullable',
                'string',
                'max:300',
            ],
            'date' => [
                'required',
                'string',
            ],
            'description' => [
                'required_unless:typeprogress,3',
                'nullable',
                'string',
            ],
            'files' => [
                'nullable',
                'array',
            ],
            'files.*' => [
                'file',
                'max:10240',
                'mimes:jpg,jpeg,png,pdf,doc,docx,xls,xlsx',
            ],
        ], [
            'typeprogress.required' =>
                'Selecione o tipo de andamento.',

            'title.required_unless' =>
                'Informe o título do andamento.',

            'description.required_unless' =>
                'Informe a descrição do andamento.',

            'files.*.max' =>
                'Cada arquivo deve possuir no máximo 10 MB.',

            'files.*.mimes' =>
                'Há um arquivo com formato não permitido.',
        ]);

        $files = $request->file('files', []);

        $this->service->createProgress(
            (int) $id,
            $validated,
            $files
        );

        return redirect()
            ->route('event.show', $id)
            ->with(
                'success',
                'Andamento cadastrado com sucesso.'
            );
    }

    public function destroyProgress(
        $id,
        $idProgress
    ) {
        $destroyed = $this->service->destroyProgress(
            (int) $idProgress
        );

        if (!$destroyed) {
            return redirect()
                ->route('event.show', $id)
                ->with(
                    'error',
                    'Andamento não encontrado.'
                );
        }

        return redirect()
            ->route('event.show', $id)
            ->with(
                'success',
                'Andamento desativado com sucesso.'
            );
    }

    public function restoreProgress(
        $id,
        $idProgress
    ) {
        $restored = $this->service->restoreProgress(
            (int) $idProgress
        );

        if (!$restored) {
            return redirect()
                ->route('event.show', $id)
                ->with(
                    'error',
                    'Andamento não encontrado.'
                );
        }

        return redirect()
            ->route('event.show', $id)
            ->with(
                'success',
                'Andamento restaurado com sucesso.'
            );
    }

    public function annexes(
        $id,
        $idProgress
    ) {
        return response()->json(
            $this->service->getAnnexes(
                (int) $idProgress
            )
        );
    }

    public function destroyAnnex(
        $id,
        $idProgress,
        $idAnnex
    ) {
        $deleted = $this->service->deleteAnnex(
            (int) $idAnnex
        );

        if (!$deleted) {
            return redirect()
                ->route('event.show', $id)
                ->with(
                    'error',
                    'Anexo não encontrado.'
                );
        }

        return redirect()
            ->route('event.show', $id)
            ->with(
                'success',
                'Anexo excluído com sucesso.'
            );
    }

    public function searchAssociates(Request $request)
    {
        $validated = $request->validate([
            'search' => [
                'required',
                'string',
                'min:2',
                'max:100',
            ],
        ]);

        return response()->json(
            $this->service->searchAssociates(
                $validated['search']
            )
        );
    }
}