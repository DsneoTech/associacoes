@extends('layouts.app')

@section('content')

<div class="container">

    <h4>Editar marca</h4>

    <div class="card-panel">
        <form method="POST" action="{{ route('marca.update', $marca->idMarcaVeiculo) }}">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="input-field col s12">
                    <input 
                        id="description" 
                        type="text" 
                        name="description"
                        value="{{ old('description', $marca->Descricao) }}"
                        required
                    >
                    <label class="active">Descrição *</label>

                    @error('description')
                        <span class="red-text">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="right-align">
                <a href="{{ route('marca.index') }}" class="btn grey">Voltar</a>

                <button type="submit" class="btn green">
                    <i class="material-icons left">check</i>
                    Salvar
                </button>
            </div>

        </form>
    </div>

</div>

@endsection