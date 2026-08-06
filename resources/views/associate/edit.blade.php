@extends('layouts.app')

@section('content')

<div class="container">

    <h4>Editar associado</h4>
    <p>Aqui você pode editar as informações do associado.</p>

    <form
        method="POST"
        action="{{ route('associate.update', $associate->id) }}"
        id="associate-form"
    >
        @csrf
        @method('PUT')

        @include('associate.partials.form', [
            'buttonText' => 'Salvar',
            'isEditing' => true,
        ])
    </form>

</div>

@endsection