@extends('layouts.app')

@section('content')

<div class="container">

    <h4>Relatório de balancete financeiro</h4>
    <p>Escolha os filtros e gere o relatório de balancete financeiro.</p>

    @if($errors->any())
        <div class="card-panel red lighten-4 red-text text-darken-4">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form
        method="GET"
        action="{{ route('report.balance.pdf') }}"
        target="_blank"
        id="balance-form"
    >

        <div class="card-panel">

            <div class="row">

                <div class="input-field col s12 m3">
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
                    <label class="active" for="datei">Data inicial (vencimento) *</label>
                </div>

                <div class="input-field col s12 m3">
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
                    <label class="active" for="datef">Data final (vencimento) *</label>
                </div>

                <div class="input-field col s12 m3">
                    <select id="situation" name="situation" class="browser-default" required>
                        <option value="">Selecione</option>
                        @foreach($situations as $value => $name)
                            <option value="{{ $value }}" {{ (string) old('situation') === (string) $value ? 'selected' : '' }}>
                                {{ $name }}
                            </option>
                        @endforeach
                    </select>
                    <label class="active">Situação *</label>
                </div>

                <div class="input-field col s12 m3">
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

            <div class="row">

                <div class="input-field col s12 m6">
                    <select id="rubric" name="rubric" class="browser-default" required>
                        <option value="">Selecione</option>
                        @foreach($rubrics as $rubric)
                            <option value="{{ $rubric->id }}" {{ (string) old('rubric') === (string) $rubric->id ? 'selected' : '' }}>
                                {{ $rubric->description }}
                            </option>
                        @endforeach
                    </select>
                    <label class="active">Rubrica *</label>
                </div>

                <div class="input-field col s12 m6">
                    <select id="subrubric" name="subrubric" class="browser-default" required disabled>
                        <option value="">Selecione a rubrica primeiro</option>
                    </select>
                    <label class="active">Sub rubrica *</label>
                </div>

            </div>

            <p id="balance-error" class="red-text" style="display:none;"></p>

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
    const rubric = document.getElementById('rubric');
    const subrubric = document.getElementById('subrubric');
    const error = document.getElementById('balance-error');
    const oldSubrubric = @json((string) old('subrubric'));
    const url = @json(route('entry.subrubrics', '__ID__'));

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

    function loadSubrubrics(selected) {
        subrubric.innerHTML = '<option value="">Carregando...</option>';
        subrubric.disabled = true;

        if (!rubric.value) {
            subrubric.innerHTML = '<option value="">Selecione a rubrica primeiro</option>';
            return;
        }

        fetch(url.replace('__ID__', rubric.value), { headers: { 'Accept': 'application/json' } })
            .then(function (response) { return response.json(); })
            .then(function (list) {
                subrubric.innerHTML = '';

                const placeholder = document.createElement('option');
                placeholder.value = '';
                placeholder.textContent = list.length ? 'Selecione' : 'Nenhuma sub rubrica encontrada';
                subrubric.appendChild(placeholder);

                list.forEach(function (item) {
                    const option = document.createElement('option');
                    option.value = item.id;
                    option.textContent = item.description;
                    option.selected = String(item.id) === String(selected);
                    subrubric.appendChild(option);
                });

                subrubric.disabled = !list.length;
            })
            .catch(function () {
                M.toast({ html: 'Erro ao buscar sub rubricas.', classes: 'red' });
            });
    }

    rubric.addEventListener('change', function () { loadSubrubrics(''); });

    if (rubric.value) {
        loadSubrubrics(oldSubrubric);
    }

    function toDate(text) {
        const m = /^(\d{2})\/(\d{2})\/(\d{4})$/.exec(text);

        if (!m) {
            return null;
        }

        const date = new Date(+m[3], +m[2] - 1, +m[1]);

        return date.getDate() === +m[1] && date.getMonth() === +m[2] - 1 ? date : null;
    }

    document.getElementById('balance-form').addEventListener('submit', function (event) {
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
