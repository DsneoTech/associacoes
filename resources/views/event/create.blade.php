@extends('layouts.app')

@section('content')

<div class="container">

    <h4>Cadastrar evento</h4>
    <p>Aqui você pode cadastrar um novo evento.</p>

    <form
        method="POST"
        action="{{ route('event.store') }}"
        id="event-form"
    >
        @csrf

        @include('event.partials.form', [
            'buttonText' => 'Cadastrar',
            'isEditing' => false,
        ])
    </form>

</div>

@endsection