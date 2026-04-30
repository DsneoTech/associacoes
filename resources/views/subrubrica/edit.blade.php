@extends('layouts.app')

@section('content')

<div class="container">

    <h4>Editar SubRúbrica</h4>

    <div class="card-panel">

        <form action="{{ route('subrubrica.update',$subrubrica->idSubRubrica) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">

               {{-- RUBRICA --}}
                <div class="input-field col s12 m6">
                    <input type="text" value="{{ $subrubrica->rubrica->Descricao }}" disabled>
                    <label class="active">Rúbrica</label>

                    {{-- IMPORTANTE --}}
                    <input type="hidden" name="idrubric" value="{{ $subrubrica->idRubrica }}">
                </div>

                {{-- DESCRIÇÃO --}}
                <div class="input-field col s12 m6">
                    <input type="text" name="description" value="{{ $subrubrica->Descricao }}" required>
                    <label class="active">Descrição</label>
                </div>

            </div>

             <button type="submit" class="btn green">
                <i class="material-icons left">check</i>
                Salvar
            </button>

        </form>

    </div>

</div>

@endsection