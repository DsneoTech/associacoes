@extends('layouts.app')

@section('content')

<div class="container">

    <h4>Relatório de fluxo de caixa</h4>
    <p>Veja os valores quitados no período, por movimentação.</p>

    @if($errors->any())
        <div class="card-panel red lighten-4 red-text text-darken-4">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form
        method="GET"
        action="{{ route('report.cash-flow.pdf') }}"
        target="_blank"
        id="cash-flow-form"
    >

        <div class="card-panel">

            <div class="row">

                <div class="input-field col s12 m4">
                    <input
                        id="datei"
                        name="datei"
                        type="text"
                        class="date-mask"
                        value="{{ old('datei') }}"
                        placeholder="dd/mm/aaaa"
                        maxlength="10"
                        autocomplete="off"
                        required
                    >
                    <label class="active" for="datei">Data inicial (quitação) *</label>
                </div>

                <div class="input-field col s12 m4">
                    <input
                        id="datef"
                        name="datef"
                        type="text"
                        class="date-mask"
                        value="{{ old('datef') }}"
                        placeholder="dd/mm/aaaa"
                        maxlength="10"
                        autocomplete="off"
                        required
                    >
                    <label class="active" for="datef">Data final (quitação) *</label>
                </div>

                <div class="input-field col s12 m4">
                    <select id="idmovement" name="idmovement" class="browser-default" required>
                        <option value="">Selecione</option>
                        @foreach($movements as $movement)
                            <option value="{{ $movement->id }}" {{ (string) old('idmovement') === (string) $movement->id ? 'selected' : '' }}>
                                {{ $movement->description }}
                            </option>
                        @endforeach
                    </select>
                    <label class="active">Movimento referente a *</label>
                </div>

            </div>

            <p id="cash-flow-error" class="red-text" style="display:none;"></p>

            <div class="right-align">
                <button type="submit" class="btn blue">
                    <i class="material-icons left">picture_as_pdf</i>
                    Gerar relatório em PDF
                </button>
            </div>

        </div>

    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const error = document.getElementById('cash-flow-error');

    document.querySelectorAll('.date-mask').forEach(function (input) {
        input.addEventListener('input', function () {
            let value = this.value.replace(/\D/g, '').slice(0, 8);

            if (value.length > 4) {
                value = value.slice(0, 2) + '/' + value.slice(2, 4) + '/' + value.slice(4);
            } else if (value.length > 2) {
                value = value.slice(0, 2) + '/' + value.slice(2);
            }

            this.value = value;
        });
    });

    function toDate(text) {
        const m = /^(\d{2})\/(\d{2})\/(\d{4})$/.exec(text);

        if (!m) {
            return null;
        }

        const date = new Date(+m[3], +m[2] - 1, +m[1]);

        return date.getDate() === +m[1] && date.getMonth() === +m[2] - 1 ? date : null;
    }

    document.getElementById('cash-flow-form').addEventListener('submit', function (event) {
        const start = toDate(document.getElementById('datei').value);
        const end = toDate(document.getElementById('datef').value);
        let message = '';

        if (!start || !end) {
            message = 'Informe datas válidas (dd/mm/aaaa).';
        } else if (end < start) {
            message = 'A data final deve ser igual ou posterior à data inicial.';
        }

        error.textContent = message;
        error.style.display = message ? '' : 'none';

        if (message) {
            event.preventDefault();
        }
    });
});
</script>

@endsection
