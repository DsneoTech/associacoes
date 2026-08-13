@extends('layouts.app')

@section('content')

<div class="container">

    <h4>Visualizar evento</h4>
    <p>Aqui você pode visualizar as informações do evento.</p>

    <div class="card-panel">

        <h5>Dados do evento</h5>

        <div class="row">

            <div class="input-field col s12 m6">
                <input
                    type="text"
                    value="{{ $event->associate }}"
                    readonly
                >
                <label class="active">Associado</label>
            </div>

            <div class="input-field col s12 m6">
                <input
                    type="text"
                    value="{{ $event->responsible }}"
                    readonly
                >
                <label class="active">Responsável</label>
            </div>

        </div>

        <div class="row">

            <div class="input-field col s12 m6">
                <input
                    type="text"
                    value="{{ $event->title }}"
                    readonly
                >
                <label class="active">Título</label>
            </div>

            <div class="input-field col s12 m6">
                <input
                    type="text"
                    value="{{ $eventTypes[$event->eventtype] ?? '-' }}"
                    readonly
                >
                <label class="active">Tipo do evento</label>
            </div>

        </div>

        <div class="row">

            <div class="input-field col s12 m4">
                <input
                    type="text"
                    value="{{ $event->dateevent }}"
                    readonly
                >
                <label class="active">Data do evento</label>
            </div>

            <div class="input-field col s12 m4">
                <input
                    type="text"
                    value="{{ $event->datei }}"
                    readonly
                >
                <label class="active">Data de início</label>
            </div>

            <div class="input-field col s12 m4">
                <input
                    type="text"
                    value="{{ $event->datef }}"
                    readonly
                >
                <label class="active">Data final</label>
            </div>

        </div>

        <div class="right-align">

            <a
                href="{{ route('event.index') }}"
                class="btn grey"
            >
                <i class="material-icons left">arrow_back</i>
                Voltar
            </a>

            @if(!$event->finished)

                <a
                    href="{{ route('event.edit', $event->idevent) }}"
                    class="btn orange"
                >
                    <i class="material-icons left">edit</i>
                    Editar
                </a>

            @endif

        </div>

    </div>

    @include('event.partials.progress-list')

    @if(!$event->finished)
        @include('event.partials.progress-form')
    @else
        <div class="card-panel">
            <h5 class="red-text">
                Evento finalizado em {{ $event->datef }}.
                Não é possível cadastrar novos andamentos.
            </h5>
        </div>
    @endif

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    M.Collapsible.init(
        document.querySelectorAll('.collapsible')
    );

    M.FormSelect.init(
        document.querySelectorAll('select')
    );
});
</script>

@endsection