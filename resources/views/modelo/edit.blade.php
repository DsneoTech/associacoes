@extends('layouts.app')

@section('content')

<div class="row">

<div class="col s12">
<h5>Editar modelo</h5>
<p>Aqui você pode editar as informações do modelo de veículo.</p>
</div>

<form method="POST" action="{{ route('modelo.update',$modelo->idModeloVeiculo) }}">
@csrf

<div class="col s12">
<div class="card-panel">

<h5>Dados</h5>

<div class="row">

<div class="input-field col s12 m6">

<select name="idbrandvehicle" required>

<option value="">Selecione a marca</option>

@foreach($marcas as $marca)

<option value="{{ $marca->idMarcaVeiculo }}"
{{ $marca->idMarcaVeiculo == $modelo->idMarcaVeiculo ? 'selected' : '' }}>

{{ $marca->Descricao }}

</option>

@endforeach

</select>

<label>Marca *</label>

</div>

<div class="input-field col s12 m6">

<input type="text" name="description" value="{{ $modelo->Descricao }}" required>
<label class="active">Descrição *</label>

</div>

</div>

</div>
</div>

<div class="col s12">
<div class="card-panel">

<p>* Campos obrigatórios</p>

<button type="submit" class="btn green right">
<i class="material-icons left">done</i>
Salvar
</button>

</div>
</div>

</form>

</div>

<script>

document.addEventListener('DOMContentLoaded', function() {

var elems = document.querySelectorAll('select');
M.FormSelect.init(elems);
// teste

});

</script>

@endsection