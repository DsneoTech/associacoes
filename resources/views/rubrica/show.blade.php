@extends('layouts.app')

@section('content')

<div class="container">

    <h4>Visualizar Rúbrica</h4>

    <div class="card-panel">

        <div class="row">

            <div class="input-field col s12">
                <input 
                    type="text" 
                    value="{{ $rubrica->Descricao }}" 
                    disabled
                >
                <label class="active">Descrição</label>
            </div>

        </div>

        <div class="right-align">
            <a href="{{ route('rubrica.list') }}" class="btn grey">
                Voltar
            </a>
        </div>

    </div>

</div>

@endsection