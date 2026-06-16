@extends('layouts.app')

@section('content')

<div class="container">

    <h4>Cadastrar tipo de veículo</h4>
    <p>Cadastre um novo tipo de veículo.</p>

    <div class="card-panel">

        <form method="POST" action="{{ route('typevehicle.store') }}">
            @csrf

            <div class="row">

                {{-- DESCRIÇÃO --}}
                <div class="input-field col s12">
                    <input
                        type="text"
                        id="description"
                        name="description"
                        value="{{ old('description') }}"
                        required
                    >

                    <label for="description">Descrição *</label>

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
                        Cadastrar
                    </button>

                </div>
            </div>

        </form>

    </div>

</div>

@endsection