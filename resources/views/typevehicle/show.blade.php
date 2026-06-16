@extends('layouts.app')

@section('content')

<div class="container">

    <h4>Visualizar tipo de veículo</h4>
    <p>Consulte as informações do tipo de veículo.</p>

    <div class="card-panel">

        <div class="row">

            <div class="input-field col s12">

                <input
                    type="text"
                    id="description"
                    value="{{ $typeVehicle->Descricao }}"
                    readonly
                >

                <label class="active" for="description">
                    Descrição
                </label>

            </div>

        </div>

        <div class="row">
            <div class="col s12 right-align">

                <a href="{{ route('typevehicle.index') }}" class="btn grey">
                    <i class="material-icons left">arrow_back</i>
                    Voltar
                </a>

            </div>
        </div>

    </div>

</div>

@endsection