@extends('layouts.app')

@section('content')

<div class="container">

    <h4>Editar sinistro</h4>
    <p>Aqui você pode editar um sinistro.</p>

    <form
        method="POST"
        action="{{ route('sinister.update', $sinister->idsinister) }}"
        id="sinister-form"
    >
        @csrf
        @method('PUT')

        <div class="card-panel">

            <h5>Dados</h5>

            <div class="row">

                <div class="input-field col s12 m6">
                    <input
                        id="associate"
                        type="text"
                        value="{{ $sinister->associate ?: '-' }}"
                        readonly
                    >
                    <label class="active" for="associate">Nome proprietário</label>
                </div>

                <div class="input-field col s12 m3">
                    <input
                        id="datei"
                        type="text"
                        value="{{ $sinister->datei ?? '-' }}"
                        readonly
                    >
                    <label class="active" for="datei">Data início</label>
                </div>

                <div class="input-field col s12 m3">

                    <input
                        id="datesinister"
                        name="datesinister"
                        type="text"
                        value="{{ old('datesinister', $sinister->datesinister) }}"
                        placeholder="dd/mm/aaaa"
                        maxlength="10"
                        autocomplete="off"
                        required
                    >

                    <label class="active" for="datesinister">
                        Data do sinistro *
                    </label>

                    @error('datesinister')
                        <span class="red-text">{{ $message }}</span>
                    @enderror

                </div>

            </div>

        </div>

        @include('sinister.partials.boards-table')

        <div class="card-panel">

            <div class="row" style="margin-bottom:0;">

                <div class="col s12 m4">
                    <p>* Campos obrigatórios</p>
                </div>

                <div class="col s12 m8 right-align">

                    <a
                        href="{{ route('sinister.show', $sinister->idsinister) }}"
                        class="btn grey"
                    >
                        <i class="material-icons left">close</i>
                        Cancelar
                    </a>

                    <button
                        type="submit"
                        class="btn green"
                    >
                        <i class="material-icons left">check</i>
                        Salvar
                    </button>

                </div>

            </div>

        </div>

    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    /*
     * Máscara dd/mm/aaaa
     */
    document.getElementById('datesinister').addEventListener('input', function () {
        let value = this.value.replace(/\D/g, '').slice(0, 8);

        if (value.length > 4) {
            value = value.slice(0, 2) + '/' + value.slice(2, 4) + '/' + value.slice(4);
        } else if (value.length > 2) {
            value = value.slice(0, 2) + '/' + value.slice(2);
        }

        this.value = value;
    });
});
</script>

@endsection

@if($errors->any())
<script>
document.addEventListener('DOMContentLoaded', function () {
    M.toast({
        html: @json($errors->first()),
        classes: 'red',
        displayLength: 4000
    });
});
</script>
@endif
