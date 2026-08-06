@extends('layouts.app')

@section('content')

<div class="container">

    <h4>Novo associado</h4>
    <p>Aqui você pode adicionar um novo associado.</p>

    <form
        method="POST"
        action="{{ route('associate.store') }}"
        id="associate-form"
    >
        @csrf

        @include('associate.partials.form', [
            'buttonText' => 'Cadastrar',
            'isEditing' => false,
        ])
    </form>

</div>

@endsection