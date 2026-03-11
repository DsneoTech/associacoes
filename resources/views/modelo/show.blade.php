@extends('layouts.app')

@section('content')

<div class="row">

<div class="col s12">
<h5>Visualizar modelo</h5>
<p>Aqui você pode visualizar as informações do modelo.</p>
</div>

<div class="col s12">
<div class="card-panel">

<h5>Dados</h5>

<div class="row">

<div class="input-field col s12 m6">
<input type="text" value="{{ $modelo->marca->Descricao ?? '' }}" disabled>
<label class="active">Marca</label>
</div>

<div class="input-field col s12 m6">
<input type="text" value="{{ $modelo->Descricao }}" disabled>
<label class="active">Descrição</label>
</div>

</div>

</div>
</div>

</div>

@endsection