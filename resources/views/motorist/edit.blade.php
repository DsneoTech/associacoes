@extends('layouts.app')

@section('content')

<div class="container">

    <h4>Editar motorista</h4>
    <p>Altere as informações do motorista.</p>

    <form method="POST" action="{{ route('motorist.update', $motorist->id) }}">
        @csrf
        @method('PUT')

        @include('motorist.partials.form', [
            'motorist' => $motorist,
            'contacts' => old('contacts', $motorist->contacts ?? []),
            'cities' => $cities ?? []
        ])

    </form>

</div>

@endsection