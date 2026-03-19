@extends('layouts.app')

@section('content')

<div class="container">

    <h4>Cadastrar marca</h4>
    <p>Aqui você pode cadastrar uma nova marca.</p>

    <div class="card-panel">
        <form method="POST" action="{{ route('marca.store') }}">
            @csrf

            <div class="row">
                <div class="input-field col s12">
                    <input 
                        id="description" 
                        type="text" 
                        name="description"
                        value="{{ old('description') }}"
                        required
                    >
                    <label for="description" class="active">Descrição *</label>

                    @error('description')
                        <span class="red-text">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="right-align">
                <a href="{{ route('marca.index') }}" class="btn grey">Voltar</a>

                <button type="submit" class="btn green">
                    <i class="material-icons left">check</i>
                    Cadastrar
                </button>
            </div>

        </form>
    </div>

</div>

@endsection