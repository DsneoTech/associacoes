@extends('layouts.app')

@section('content')

<div class="container">

    <h4>Novo funcionário</h4>
    <p>Aqui você pode adicionar um novo funcionário para utilizar o sistema.</p>

    <form method="POST" action="{{ route('employee.store') }}">
        @csrf

        @include('employee.partials.form', [
            'employee' => null,
            'contacts' => old('contacts', []),
            'cities' => []
        ])

    </form>

</div>

@endsection