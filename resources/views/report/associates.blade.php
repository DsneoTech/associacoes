@extends('layouts.app')

@section('content')

@php
    $multiline = fn ($value) => is_array($value) ? $value : [$value];
@endphp

<div class="container">

    <h4>Relatório de associados</h4>
    <p>Escolha os filtros e as informações, pesquise e gere o relatório em PDF ou Excel.</p>

    <form method="GET" action="{{ route('report.associates') }}">

        <div class="card-panel">

            <h6>Informações</h6>

            <div class="row" style="margin-bottom:0;">
                @foreach($options as $name => $label)
                    <div class="col s6 m3" style="margin-bottom:10px;">
                        <label>
                            <input
                                type="checkbox"
                                class="filled-in"
                                name="{{ $name }}"
                                value="1"
                                {{ !empty($input[$name]) ? 'checked' : '' }}
                            >
                            <span>{{ $label }}</span>
                        </label>
                    </div>
                @endforeach
            </div>

            <h6>Filtros</h6>

            <div class="row" style="margin-bottom:0;">
                <div class="col s6 m3">
                    <label>
                        <input type="checkbox" class="filled-in" name="active" value="1" {{ !empty($input['active']) ? 'checked' : '' }}>
                        <span>Ativos</span>
                    </label>
                </div>
                <div class="col s6 m3">
                    <label>
                        <input type="checkbox" class="filled-in" name="inactive" value="1" {{ !empty($input['inactive']) ? 'checked' : '' }}>
                        <span>Desativados</span>
                    </label>
                </div>
            </div>

            <small class="grey-text">Sem marcar nenhum, aparecem só os ativos. Marcando os dois, aparecem todos.</small>

            <div class="row" style="margin-top:15px;">

                <div class="input-field col s12 m6">
                    <select id="idstate" name="idstate" class="browser-default">
                        <option value="">Todos os estados</option>
                        @foreach($states as $state)
                            <option value="{{ $state->id }}" {{ (string) ($input['idstate'] ?? '') === (string) $state->id ? 'selected' : '' }}>
                                {{ $state->name }}
                            </option>
                        @endforeach
                    </select>
                    <label class="active">Estado</label>
                </div>

                <div class="input-field col s12 m6">
                    <select id="idcity" name="idcity" class="browser-default" disabled>
                        <option value="">Todas as cidades</option>
                    </select>
                    <label class="active">Cidade</label>
                </div>

            </div>

            <div class="right-align">

                <button type="submit" name="search" value="1" class="btn">
                    <i class="material-icons left">search</i>
                    Pesquisar
                </button>

                <button
                    type="submit"
                    formaction="{{ route('report.associates.pdf') }}"
                    formtarget="_blank"
                    class="btn blue"
                >
                    <i class="material-icons left">picture_as_pdf</i>
                    PDF
                </button>

                <button
                    type="submit"
                    formaction="{{ route('report.associates.excel') }}"
                    class="btn green"
                >
                    <i class="material-icons left">grid_on</i>
                    Excel
                </button>

            </div>

        </div>

    </form>

    @if($searched)

        <div class="card-panel">

            <h6>{{ count($associates) }} associado(s) encontrado(s)</h6>

            <table class="striped responsive-table">

                <thead>
                    <tr>
                        @foreach($columns as $label)
                            <th>{{ $label }}</th>
                        @endforeach
                    </tr>
                </thead>

                <tbody>
                    @forelse($associates as $associate)
                        <tr>
                            @foreach($columns as $key => $label)
                                <td>
                                    @forelse($multiline($associate[$key]) as $line)
                                        {{ $line }}@if(!$loop->last)<br>@endif
                                    @empty
                                        -
                                    @endforelse
                                </td>
                            @endforeach
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ count($columns) }}" class="center">Nenhum associado encontrado.</td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

        </div>

    @endif

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const state = document.getElementById('idstate');
    const city = document.getElementById('idcity');
    const selectedCity = @json((string) ($input['idcity'] ?? ''));
    const citiesUrl = @json(url('/associate/cities'));

    function loadCities(selected) {
        city.innerHTML = '<option value="">Todas as cidades</option>';
        city.disabled = true;

        if (!state.value) {
            return;
        }

        fetch(`${citiesUrl}/${state.value}`, { headers: { 'Accept': 'application/json' } })
            .then(function (response) { return response.json(); })
            .then(function (cities) {
                cities.forEach(function (item) {
                    const option = document.createElement('option');
                    option.value = item.idCidade;
                    option.textContent = item.nome;
                    option.selected = String(item.idCidade) === String(selected);
                    city.appendChild(option);
                });

                city.disabled = false;
            })
            .catch(function () {
                M.toast({ html: 'Erro ao buscar cidades.', classes: 'red' });
            });
    }

    state.addEventListener('change', function () { loadCities(''); });

    if (state.value) {
        loadCities(selectedCity);
    }
});
</script>

@endsection
