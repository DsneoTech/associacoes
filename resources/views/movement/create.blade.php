@extends('layouts.app')

@section('content')

<h4>Novo movimento</h4>

<p>
    Aqui você pode cadastrar um novo movimento.
</p>


<div class="card-panel">

<form method="POST"
      action="{{ route('movement.store') }}">

    @csrf


    @include('movement.partials.form')


</form>

</div>

@endsection