@extends('layouts.app')

@section('content')

<div class="container">

    <h4>Visualizar SubRúbrica</h4>

    <div class="card-panel">

        <div class="row">

            <div class="input-field col s12 m6">
                <input type="text" value="{{ $subrubrica->rubrica->Descricao }}" disabled>
                <label class="active">Rúbrica</label>
            </div>

            <div class="input-field col s12 m6">
                <input type="text" value="{{ $subrubrica->Descricao }}" disabled>
                <label class="active">Descrição</label>
            </div>

        </div>

        <div class="right-align" style="margin-top: 20px;">

            <a href="{{ route('rubrica.list') }}" class="btn grey">
                <i class="material-icons left">arrow_back</i>
                Voltar
            </a>

        </div>

    </div>

</div>

@endsection