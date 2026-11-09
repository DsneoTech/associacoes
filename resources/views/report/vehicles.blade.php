@extends('layouts.app')

@section('content')

@php
    $filterOptions = [
        'active' => 'Ativos',
        'inactive' => 'Inativos',
        'withengine' => 'Com motor',
        'withoutengine' => 'Sem motor',
        'cover' => 'Com cobertura',
        'tracker' => 'Com rastreador',
        'blocker' => 'Com bloqueador',
    ];

    $selectedColumns = $input['columns'] ?? array_keys($availableColumns);
    $money = fn ($value) => $value === null ? '-' : number_format((float) $value, 2, ',', '.');
@endphp

<div class="container">

    <h4>Relatório de veículos</h4>
    <p>Escolha os filtros e as colunas, pesquise e gere o relatório em PDF ou Excel.</p>

    <form method="GET" action="{{ route('report.vehicles') }}" id="vehicles-form">

        <div class="card-panel">

            <h6>Filtros</h6>

            <div class="row" style="margin-bottom:0;">

                @foreach($filterOptions as $name => $label)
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

            <small class="grey-text">
                Sem marcar "Ativos" nem "Inativos", aparecem só os ativos.
                Marcando "Com motor" e "Sem motor" juntos, aparecem todos.
            </small>

            <div class="row" style="margin-top:15px;">
                <div class="input-field col s12 m6">
                    <select name="vehicletype" class="browser-default">
                        <option value="">Todos os tipos</option>
                        @foreach($vehicleTypes as $type)
                            <option value="{{ $type->id }}" {{ (string) ($input['vehicletype'] ?? '') === (string) $type->id ? 'selected' : '' }}>
                                {{ $type->description }}
                            </option>
                        @endforeach
                    </select>
                    <label class="active">Tipo de veículo</label>
                </div>
            </div>

            <h6>Colunas</h6>

            <div class="row" style="margin-bottom:0;">
                @foreach($availableColumns as $key => $label)
                    <div class="col s6 m3" style="margin-bottom:10px;">
                        <label>
                            <input
                                type="checkbox"
                                class="filled-in"
                                name="columns[]"
                                value="{{ $key }}"
                                {{ in_array($key, $selectedColumns, true) ? 'checked' : '' }}
                            >
                            <span>{{ $label }}</span>
                        </label>
                    </div>
                @endforeach
            </div>

            <div class="right-align" style="margin-top:10px;">

                <button type="submit" name="search" value="1" class="btn">
                    <i class="material-icons left">search</i>
                    Pesquisar
                </button>

                <button
                    type="submit"
                    formaction="{{ route('report.vehicles.pdf') }}"
                    formtarget="_blank"
                    class="btn blue"
                >
                    <i class="material-icons left">picture_as_pdf</i>
                    PDF
                </button>

                <button
                    type="submit"
                    formaction="{{ route('report.vehicles.excel') }}"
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

            <h6>{{ count($vehicles) }} veículo(s) encontrado(s)</h6>

            <table class="striped responsive-table">

                <thead>
                    <tr>
                        @foreach($columns as $label)
                            <th class="{{ $label === 'Preço R$' ? 'right-align' : '' }}">{{ $label }}</th>
                        @endforeach
                    </tr>
                </thead>

                <tbody>
                    @forelse($vehicles as $vehicle)
                        <tr>
                            @foreach($columns as $key => $label)
                                @if($key === 'price')
                                    <td class="right-align">{{ $money($vehicle[$key]) }}</td>
                                @else
                                    <td>{{ $vehicle[$key] !== '' ? $vehicle[$key] : '-' }}</td>
                                @endif
                            @endforeach
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ count($columns) }}" class="center">Nenhum veículo encontrado.</td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

        </div>

    @endif

</div>

@endsection
