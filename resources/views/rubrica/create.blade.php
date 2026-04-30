@extends('layouts.app')

@section('content')

<div class="container">

    <h4>Nova Rúbrica</h4>

    <div class="card-panel">

        <form action="{{ route('rubrica.store') }}" method="POST">
            @csrf

            <div class="row">

                {{-- DESCRIÇÃO --}}
                <div class="input-field col s12">
                    <input 
                        type="text" 
                        name="description" 
                        value="{{ old('description') }}" 
                        required
                    >
                    <label class="active">Descrição *</label>

                    @error('description')
                        <span class="red-text">{{ $message }}</span>
                    @enderror
                </div>

            </div>

            <div class="row">

                <div class="col s12 m6">
                    <span>* Campos obrigatórios</span>
                </div>

                <div class="col s12 m6 right-align">
                    <button class="btn green">
                        Cadastrar
                    </button>
                </div>

            </div>

        </form>

    </div>

</div>

@endsection