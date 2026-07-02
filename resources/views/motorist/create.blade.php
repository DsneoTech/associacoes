@extends('layouts.app')

@section('content')

<div class="container">

    <h4>Cadastrar motorista</h4>
    <p>Cadastre um novo motorista.</p>

    <form method="POST" action="{{ route('motorist.store') }}">
        @csrf

        @include('motorist.partials.form', [
            'motorist' => null,
            'contacts' => old('contacts', []),
            'cities' => []
        ])

    </form>

</div>

@endsection