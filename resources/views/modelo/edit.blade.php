@extends('layouts.app')

@section('content')

<div class="container">

    <h4>Editar modelo</h4>
    <p>Atualize as informações do modelo.</p>

    <div class="card-panel">

        <form method="POST" action="{{ route('modelo.update',$modelo->idModeloVeiculo) }}">
            @csrf
            @method('PUT')

            <div class="row">

                {{-- MARCA --}}
                <div class="input-field col s12 m6">
                    <select name="idbrandvehicle" required>

                        <option value="">Selecione a marca</option>

                        @foreach($marcas as $marca)
                            <option 
                                value="{{ $marca->idMarcaVeiculo }}"
                                {{ old('idbrandvehicle', $modelo->idMarcaVeiculo) == $marca->idMarcaVeiculo ? 'selected' : '' }}
                            >
                                {{ $marca->Descricao }}
                            </option>
                        @endforeach

                    </select>
                    <label>Marca *</label>
                </div>

                {{-- DESCRIÇÃO --}}
                <div class="input-field col s12 m6">
                    <input 
                        type="text" 
                        name="description"
                        value="{{ old('description', $modelo->Descricao) }}"
                        required
                    >
                    <label class="active">Descrição *</label>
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
                        Salvar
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