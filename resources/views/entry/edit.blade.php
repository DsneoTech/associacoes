@extends('layouts.app')

@section('content')

<div class="container">

    <h4>Editar lançamento</h4>
    <p>Aqui você pode editar um lançamento. Itens já quitados não podem ser alterados.</p>

    <form
        method="POST"
        action="{{ route('entry.update', $entry->idrelease) }}"
        id="entry-form"
    >
        @csrf
        @method('PUT')

        <div class="card-panel">

            <h5>Dados</h5>

            <div class="row">

                <div class="input-field col s12 m4">

                    <select id="typerelease" name="typerelease" required>
                        <option value="" disabled>
                            Selecionar
                        </option>

                        @foreach($entryTypes as $value => $name)
                            <option
                                value="{{ $value }}"
                                {{ (string) old('typerelease', $entry->typerelease) === (string) $value ? 'selected' : '' }}
                            >
                                {{ $name }}
                            </option>
                        @endforeach
                    </select>

                    <label>Tipo de lançamento *</label>

                    @error('typerelease')
                        <span class="red-text">{{ $message }}</span>
                    @enderror

                </div>

                <div class="input-field col s12 m8">

                    <input
                        id="generaldescription"
                        name="generaldescription"
                        type="text"
                        value="{{ old('generaldescription', $entry->generaldescription) }}"
                        maxlength="1000"
                        placeholder="Digite aqui"
                        required
                    >

                    <label class="active" for="generaldescription">Descrição *</label>

                    @error('generaldescription')
                        <span class="red-text">{{ $message }}</span>
                    @enderror

                </div>

            </div>

        </div>

        @include('entry.partials.items')

        <div class="card-panel">

            <div class="row" style="margin-bottom:0;">

                <div class="col s12 m4">
                    <p>* Campos obrigatórios</p>
                </div>

                <div class="col s12 m8 right-align">

                    <a
                        href="{{ route('entry.show', $entry->idrelease) }}"
                        class="btn grey"
                    >
                        <i class="material-icons left">close</i>
                        Cancelar
                    </a>

                    <button
                        type="submit"
                        id="btn-submit"
                        class="btn green"
                        disabled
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
    M.FormSelect.init(document.querySelectorAll('#typerelease'));
});

/* Como no antigo: só salva com ao menos um item */
document.addEventListener('entry-items-changed', function (event) {
    document.getElementById('btn-submit').disabled = event.detail.count === 0;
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
