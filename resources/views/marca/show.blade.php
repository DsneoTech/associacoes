@extends('layouts.app')

@section('content')

<div class="container">

    <h4>Visualizar marca</h4>

    <div class="card-panel">

        <div class="input-field">
            <input type="text" value="{{ $marca->Descricao }}" disabled>
            <label class="active">Descrição</label>
        </div>

        <a href="{{ route('marca.index') }}" class="btn grey">
            Voltar
        </a>

    </div>

</div>

@endsection