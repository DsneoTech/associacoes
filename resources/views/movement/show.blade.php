@extends('layouts.app')

@section('content')

<div class="container">

    <h4>Visualizar movimento</h4>
    <p>Consulte as informações do movimento.</p>

    <div class="card-panel">

        <h5>Dados</h5>

        <div class="row">

            <div class="input-field col s12 m4">
                <input
                    type="text"
                    value="{{ $movement->idmovement }}"
                    readonly
                >
                <label class="active">ID</label>
            </div>

            <div class="input-field col s12 m4">
                <input
                    type="text"
                    value="{{ $movement->description }}"
                    readonly
                >
                <label class="active">Descrição</label>
            </div>

            <div class="input-field col s12 m4">
                <input
                    type="text"
                    value="{{ (int) $movement->able === 1 ? 'Sim' : 'Não' }}"
                    readonly
                >
                <label class="active">Habilitado</label>
            </div>

        </div>

    </div>

    <div class="card-panel">

        <div class="row">
            <div class="col s12 right-align">

                <a href="{{ route('movement.index') }}" class="btn grey">
                    <i class="material-icons left">arrow_back</i>
                    Voltar
                </a>

            </div>
        </div>

    </div>

</div>

@endsection