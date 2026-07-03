@extends('layouts.app')

@section('content')

<div class="container">

    <h4>Nova permissão</h4>
    <p>Aqui você pode criar novos perfis de usuário para configurar os níveis de acesso.</p>

    <form method="POST" action="{{ route('permission.store') }}">
        @csrf

        @include('permission.partials.form', [
            'permission' => $permission,
            'buttonText' => 'Cadastrar'
        ])

    </form>

</div>

@endsection