@extends('layouts.app')

@section('content')

<div class="container">

    <h4>Visualizar modelo</h4>
    <p>Detalhes do modelo cadastrado.</p>

    <div class="card-panel">

        <div class="row">

            <div class="input-field col s12 m6">
                <input 
                    type="text" 
                    value="{{ $modelo->marca->Descricao ?? '-' }}" 
                    disabled
                >
                <label class="active">Marca</label>
            </div>

            <div class="input-field col s12 m6">
                <input 
                    type="text" 
                    value="{{ $modelo->Descricao }}" 
                    disabled
                >
                <label class="active">Descrição</label>
            </div>

        </div>

        <div class="row">
            <div class="col s12 right-align">
                <a href="{{ route('modelo.list') }}" class="btn grey">
                    <i class="material-icons left">arrow_back</i>
                    Voltar
                </a>
            </div>
        </div>

    </div>

</div>

@endsection