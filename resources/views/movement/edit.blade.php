@extends('layouts.app')

@section('content')


<h4>Editar movimento</h4>

<p>
    Atualize os dados do movimento.
</p>


<div class="card-panel">

<form method="POST"
      action="{{ route('movement.update', $movement->idmovement) }}">

    @csrf
    @method('PUT')


    @include('movement.partials.form')


</form>

</div>


@endsection