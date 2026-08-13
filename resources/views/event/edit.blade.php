@extends('layouts.app')

@section('content')

<div class="container">

    <h4>Editar evento</h4>
    <p>Aqui você pode editar as informações do evento.</p>

    <form
        method="POST"
        action="{{ route('event.update', $event->idevent) }}"
        id="event-form"
    >
        @csrf
        @method('PUT')

        @include('event.partials.form', [
            'buttonText' => 'Salvar',
            'isEditing' => true,
        ])
    </form>

</div>

@endsection