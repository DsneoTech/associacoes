@extends('layouts.app')

@section('content')

<div class="container">

    <h4>Nova SubRúbrica</h4>

    <div class="card-panel">

        <form action="{{ route('subrubrica.store') }}" method="POST">
            @csrf

            <div class="row">

                {{-- RUBRICA --}}
                <div class="input-field col s12 m6">
                    <select name="idrubric" required>
                        <option value="">Selecione</option>
                        @foreach($rubricas as $r)
                            <option value="{{ $r->idRubrica }}"
                                {{ old('idrubric') == $r->idRubrica ? 'selected' : '' }}>
                                {{ $r->Descricao }}
                            </option>
                        @endforeach
                    </select>
                    <label>Rúbrica *</label>
                </div>

                {{-- DESCRIÇÃO --}}
                <div class="input-field col s12 m6">
                    <input type="text" name="description" value="{{ old('description') }}" required>
                    <label class="active">Descrição *</label>
                </div>

            </div>

            <div class="right-align">
                <button class="btn green">
                    Cadastrar
                </button>
            </div>

        </form>

    </div>

</div>

@endsection

<script>
document.addEventListener('DOMContentLoaded', function() {
    var elems = document.querySelectorAll('select');
    M.FormSelect.init(elems);
});
</script>