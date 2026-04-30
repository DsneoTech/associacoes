@extends('layouts.app')

@section('content')

<div class="container">

    <h4>Cadastrar modelo</h4>
    <p>Cadastre um novo modelo de veículo.</p>

    <div class="card-panel">

        <form method="POST" action="{{ route('modelo.store') }}">
            @csrf

            <div class="row">

                {{-- MARCA --}}
                <div class="input-field col s12 m6">
                    <select name="idbrandvehicle" required>
                        <option value="" disabled {{ old('idbrandvehicle') ? '' : 'selected' }}>
                            Selecione a marca
                        </option>

                        @foreach($marcas as $marca)
                            <option 
                                value="{{ $marca->idMarcaVeiculo }}"
                                {{ old('idbrandvehicle') == $marca->idMarcaVeiculo ? 'selected' : '' }}
                            >
                                {{ $marca->Descricao }}
                            </option>
                        @endforeach
                    </select>
                    <label>Marca *</label>

                    @error('idbrandvehicle')
                        <span class="red-text">{{ $message }}</span>
                    @enderror
                </div>

                {{-- DESCRIÇÃO --}}
                <div class="input-field col s12 m6">
                    <input 
                        type="text" 
                        id="description" 
                        name="description"
                        value="{{ old('description') }}"
                        required
                    >
                    <label for="description">Descrição *</label>

                    @error('description')
                        <span class="red-text">{{ $message }}</span>
                    @enderror
                </div>

            </div>

            <div class="row">
                <div class="col s12 right-align">

                    <a href="{{ route('modelo.list') }}" class="btn grey">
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

<script>
document.addEventListener('DOMContentLoaded', function() {
    M.FormSelect.init(document.querySelectorAll('select'));
});
</script>

@endsection