@extends('layouts.app')

@section('content')

<div class="container">

    <h4>Editar Rúbrica</h4>

    <div class="card-panel">

        <form action="{{ route('rubrica.update', $rubrica->idRubrica) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">

                {{-- DESCRIÇÃO --}}
                <div class="input-field col s12">
                    <input 
                        type="text" 
                        name="description" 
                        value="{{ old('description', $rubrica->Descricao) }}" 
                        required
                    >
                    <label class="active">Descrição *</label>
                </div>

            </div>

            <div class="right-align">
                <button class="btn blue">
                    Salvar
                </button>
            </div>

        </form>

    </div>

</div>

@endsection