@extends('layouts.app')

@section('content')

@php
    $canEdit = $sinister->active && !$sinister->finished;
@endphp

<div class="container">

    <h4>Visualizar sinistro</h4>
    <p>Aqui você pode visualizar as informações do sinistro.</p>

    @if(!$sinister->active)
        <div class="card-panel red lighten-4 red-text text-darken-4">
            <i class="material-icons left">block</i>
            Este sinistro está desativado.
        </div>
    @endif

    <div class="card-panel">

        <h5>Dados do sinistro</h5>

        <div class="row">

            <div class="input-field col s12 m6">
                <input
                    type="text"
                    value="{{ $sinister->associate ?: '-' }}"
                    readonly
                >
                <label class="active">Nome proprietário</label>

                @if((int) $sinister->typeperson !== 1 && $sinister->rs)
                    <small>{{ $sinister->rs }}</small>
                @endif
            </div>

            <div class="input-field col s12 m6">
                <input
                    type="text"
                    value="{{ $sinister->datesinister ?? '-' }}"
                    readonly
                >
                <label class="active">Data do sinistro</label>
            </div>

        </div>

        <div class="row">

            <div class="input-field col s12 m6">
                <input
                    type="text"
                    value="{{ $sinister->datei ?? '-' }}"
                    readonly
                >
                <label class="active">Data início</label>
            </div>

            <div class="input-field col s12 m6">
                <input
                    type="text"
                    value="{{ $sinister->datef ?? '-' }}"
                    readonly
                >
                <label class="active">Data final</label>
            </div>

        </div>

        <div class="right-align">

            <a
                href="{{ route('sinister.index') }}"
                class="btn grey"
            >
                <i class="material-icons left">arrow_back</i>
                Voltar
            </a>

            @if($canEdit)

                <a
                    href="{{ route('sinister.edit', $sinister->idsinister) }}"
                    class="btn orange"
                >
                    <i class="material-icons left">edit</i>
                    Editar
                </a>

            @endif

        </div>

    </div>

    @include('sinister.partials.boards-table')

    @include('sinister.partials.progress-list', [
        'canChangeProgress' => $canEdit,
    ])

    @if($sinister->finished)
        <div class="card-panel">
            <h5 class="red-text">
                Sinistro encerrado em {{ $sinister->datef }}.
                Não é possível cadastrar novos andamentos.
            </h5>
        </div>
    @elseif($canEdit)
        @include('sinister.partials.progress-form')
    @endif

</div>

{{-- Formulário usado pelo botão "Desfazer" após excluir andamento --}}
@if(session('undoprogress'))
    <form
        id="undo-progress-form"
        method="POST"
        action="{{ route('sinister.progress.restore', [$sinister->idsinister, session('undoprogress')]) }}"
        style="display:none;"
    >
        @csrf
        @method('PATCH')
    </form>
@endif

<script>
document.addEventListener('DOMContentLoaded', function () {
    M.Collapsible.init(
        document.querySelectorAll('.collapsible')
    );

    document.addEventListener('click', function (event) {
        if (event.target.closest('.btn-undo-progress')) {
            event.preventDefault();
            document.getElementById('undo-progress-form')?.submit();
        }
    });

    M.FormSelect.init(
        document.querySelectorAll('select')
    );
});
</script>

@endsection

@if(session('success'))
<script>
document.addEventListener('DOMContentLoaded', function () {
    M.toast({
        html: @json(session('success'))
            @if(session('undoprogress'))
                + '<button class="btn-flat toast-action btn-undo-progress">Desfazer</button>'
            @endif,
        classes: 'green',
        displayLength: {{ session('undoprogress') ? 8000 : 4000 }}
    });
});
</script>
@endif

@if(session('error'))
<script>
document.addEventListener('DOMContentLoaded', function () {
    M.toast({
        html: @json(session('error')),
        classes: 'red',
        displayLength: 4000
    });
});
</script>
@endif

@if($errors->any())
<script>
document.addEventListener('DOMContentLoaded', function () {
    M.toast({
        html: @json($errors->first()),
        classes: 'red',
        displayLength: 4000
    });
});
</script>
@endif
