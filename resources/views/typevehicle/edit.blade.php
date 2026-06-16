@extends('layouts.app')

@section('content')

<div class="container">

    <h4>Editar tipo de veículo</h4>
    <p>Altere as informações do tipo de veículo.</p>

    <div class="card-panel">

        <form method="POST" action="{{ route('typevehicle.update', $typeVehicle->idTipoVeiculo) }}">
            @csrf
            @method('PUT')

            <div class="row">

                {{-- DESCRIÇÃO --}}
                <div class="input-field col s12">

                    <input
                        type="text"
                        id="description"
                        name="description"
                        value="{{ old('description', $typeVehicle->Descricao) }}"
                        required
                    >

                    <label class="active" for="description">
                        Descrição *
                    </label>

                    @error('description')
                        <span class="red-text">
                            {{ $message }}
                        </span>
                    @enderror

                </div>

            </div>

            <div class="row">
                <div class="col s12 right-align">

                    <a href="{{ route('typevehicle.index') }}" class="btn grey">
                        <i class="material-icons left">arrow_back</i>
                        Voltar
                    </a>

                    <button type="submit" class="btn green">
                        <i class="material-icons left">check</i>
                        Salvar
                    </button>

                </div>
            </div>

        </form>

    </div>

</div>

@endsection