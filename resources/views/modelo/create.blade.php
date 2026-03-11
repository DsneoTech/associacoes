@extends('layouts.app')

@section('content')

<div class="row">

<div class="col s12">
<h5>Cadastrar modelo</h5>
<p>Aqui você pode cadastrar um novo modelo de veículo.</p>
</div>

<form method="POST" action="{{ route('modelo.store') }}">
@csrf

<div class="col s12">
<div class="card-panel">

<h5>Dados</h5>

<div class="row">

<div class="input-field col s12 m6">

<select name="idbrandvehicle" required>
<option value="" disabled selected>Selecione a marca</option>

@foreach($marcas as $marca)
<option value="{{ $marca->idMarcaVeiculo }}">
{{ $marca->Descricao }}
</option>
@endforeach

</select>

<label>Marca *</label>

</div>

<div class="input-field col s12 m6">

<input type="text" id="description" name="description" required>
<label for="description">Descrição *</label>

</div>

</div>

</div>
</div>

<div class="col s12">
<div class="card-panel">

<p>* Campos obrigatórios</p>

<button type="submit" class="btn waves-effect waves-light btn-large green right">
<i class="material-icons left">done</i>
Cadastrar
</button>

</div>
</div>

</form>

</div>

<script>

document.addEventListener('DOMContentLoaded', function() {
var elems = document.querySelectorAll('select');
M.FormSelect.init(elems);
});

</script>

@endsection