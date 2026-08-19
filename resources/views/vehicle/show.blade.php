@extends('layouts.app')

@section('content')

@php
    $v = function ($field, $default = '') use ($vehicle) {
        return data_get($vehicle, $field, $default);
    };

    $fuelDescriptions = [
        1 => 'Álcool',
        2 => 'Diesel',
        3 => 'Gasolina',
        4 => 'Gás',
        5 => 'Elétrico',
        6 => 'Sem Motor',
    ];

    $categories = [
        1 => 'Aluguel',
        2 => 'Própria',
    ];

    $colors = [
        1 => 'Amarelo',
        2 => 'Azul',
        3 => 'Bege',
        4 => 'Branca',
        5 => 'Bordo',
        6 => 'Cinza',
        7 => 'Dourado',
        8 => 'Laranja',
        9 => 'Marrom',
        10 => 'Prata',
        11 => 'Verde',
        12 => 'Vermelha',
        13 => 'Preta',
        14 => 'Fantasia',
        15 => 'Indefinido',
        16 => 'Grena',
        17 => 'Rosa',
        18 => 'Roxa',
    ];

    $bodyTypes = [
        1 => 'Tampa Baixa',
        2 => 'Sider',
        3 => 'Baú',
        4 => 'Tanque de Ferro',
        5 => 'Tanque Inox',
        6 => 'Tanque Revestido',
        7 => 'Tanque Revestido Inox',
        8 => 'Frigorífico sem Motor',
        9 => 'Frigorífico com Motor',
        10 => 'Basculante',
        11 => 'Roll-on',
        12 => 'Graneleira',
        13 => 'Florestal',
        14 => 'Tanque de Alumínio',
        15 => 'Plataforma',
        16 => 'Tanque de Aço Carbono',
        17 => 'Silo',
        18 => 'Tanque de gás pressurizado',
        19 => 'Porta Container',
    ];

    $exchangeDescriptions = [
        1 => 'Automático',
        2 => 'Semiautomático',
        3 => 'Manual',
    ];

    $fuel = (int) $v('fuel');
@endphp


<div class="row">

    <div class="col s12">

        <h4>Visualizar veículo</h4>

        <p class="grey-text">
            Aqui você pode visualizar as informações do veículo.
        </p>

    </div>


    {{-- ASSOCIADO / VISTORIAS --}}
    <div class="col s12">

        <div class="card-panel">

            <h5>Associado</h5>


            <div class="row">

                <div class="input-field col s12">

                    <input
                        type="text"
                        value="{{ $v('fullname') }}"
                        readonly
                    >

                    <label class="active">
                        Associado
                    </label>

                </div>

            </div>


            <div class="row">

                <div class="col s12">

                    <h6>Vistorias:</h6>

                    @forelse($v('overhaul', []) as $inspection)

                        @php
                            $inspectionId =
                                data_get($inspection, 'idinspection')
                                ?? data_get($inspection, 'idVistoria');
                        @endphp

                        <a
                            href="{{ route(
                                'overhaul.pdf',
                                $inspectionId
                            ) }}"
                            target="_blank"
                            class="chip"
                        >
                            <i class="material-icons tiny">
                                picture_as_pdf
                            </i>

                            Vistoria
                            {{ $inspectionId }}
                        </a>

                    @empty

                        <p class="grey-text">
                            Nenhuma vistoria encontrada.
                        </p>

                    @endforelse

                </div>

            </div>


            @if($fuel === 6)

                <div class="row">

                    <div class="col s12">

                        <h6>Anexado na placa principal:</h6>

                        @forelse($v('boards', []) as $board)

                            <span class="chip">
                                {{ strtoupper(
                                    data_get($board, 'placa')
                                    ?? data_get($board, 'board')
                                    ?? ''
                                ) }}
                            </span>

                        @empty

                            <p class="grey-text">
                                Não vinculado a uma placa principal.
                            </p>

                        @endforelse

                    </div>

                </div>

            @endif

        </div>

    </div>


    {{-- DADOS --}}
    <div class="col s12">

        <div class="card-panel">

            <h5>Dados</h5>


            <div class="row">

                <div class="input-field col s12 m2">

                    <input
                        type="text"
                        value="{{ $v('numberdut') }}"
                        readonly
                    >

                    <label class="active">
                        Número DUT
                    </label>

                </div>


                <div class="input-field col s12 m2">

                    <input
                        type="text"
                        value="{{ $v('renavan') }}"
                        readonly
                    >

                    <label class="active">
                        Renavam
                    </label>

                </div>


                <div class="input-field col s12 m5">

                    <input
                        type="text"
                        value="{{ $v('namedut') }}"
                        readonly
                    >

                    <label class="active">
                        Nome DUT
                    </label>

                </div>


                <div class="input-field col s12 m3">

                    <input
                        type="text"
                        value="{{ $v('cpfcnpjdut') }}"
                        readonly
                    >

                    <label class="active">
                        CPF/CNPJ DUT
                    </label>

                </div>

            </div>


            <div class="row">

                <div class="input-field col s12 m3">
                    <input
                        value="{{ strtoupper($v('board')) }}"
                        readonly
                    >
                    <label class="active">Placa</label>
                </div>

                <div class="input-field col s12 m3">
                    <input
                        value="{{ $v('frame') }}"
                        readonly
                    >
                    <label class="active">Chassi</label>
                </div>

                <div class="input-field col s12 m3">
                    <input
                        value="{{ $v('descriptionbrandvehicle') }}"
                        readonly
                    >
                    <label class="active">Marca</label>
                </div>

                <div class="input-field col s12 m3">
                    <input
                        value="{{ $v('descriptionmodelvehicle') }}"
                        readonly
                    >
                    <label class="active">Modelo</label>
                </div>

            </div>


            <div class="row">

                <div class="input-field col s12 m4">
                    <input
                        value="{{ $fuelDescriptions[$fuel] ?? '' }}"
                        readonly
                    >
                    <label class="active">Combustível</label>
                </div>

                <div class="input-field col s12 m2">
                    <input
                        value="{{ $v('manufactureyear') }}"
                        readonly
                    >
                    <label class="active">Ano</label>
                </div>

                <div class="input-field col s12 m2">
                    <input
                        value="{{ $v('modelyear') }}"
                        readonly
                    >
                    <label class="active">Modelo</label>
                </div>

                <div class="input-field col s12 m4">
                    <input
                        value="{{ $categories[(int) $v('categoryboard')] ?? '' }}"
                        readonly
                    >
                    <label class="active">Categoria placa</label>
                </div>

            </div>


            <div class="row">

                <div class="input-field col s12 m4">

                    <input
                        value="{{ $colors[(int) $v('color')] ?? '' }}"
                        readonly
                    >

                    <label class="active">
                        Cor
                    </label>

                </div>


                <div class="input-field col s12 m3">

                    <input
                        value="{{ $v('descriptionstate') }}"
                        readonly
                    >

                    <label class="active">
                        Estado
                    </label>

                </div>


                <div class="input-field col s12 m5">

                    <input
                        value="{{ $v('descriptioncity') }}"
                        readonly
                    >

                    <label class="active">
                        Cidade
                    </label>

                </div>

            </div>


            <div class="row">

                <div class="input-field col s12 m4">

                    <input
                        value="R$ {{ number_format(
                            (float) $v('value', 0),
                            2,
                            ',',
                            '.'
                        ) }}"
                        readonly
                    >

                    <label class="active">
                        Valor
                    </label>

                </div>


                <div class="input-field col s12 m8">

                    <input
                        value="{{ $v('descriptiontypevehicle') }}"
                        readonly
                    >

                    <label class="active">
                        Tipo veículo
                    </label>

                </div>

            </div>


            <div class="row">

                @if($fuel !== 6)

                    <div class="input-field col s12 m6">

                        <input
                            value="{{ $v('numbermotor') }}"
                            readonly
                        >

                        <label class="active">
                            Número motor
                        </label>

                    </div>

                @endif


                <div
                    class="input-field col s12 {{ $fuel === 6 ? 'm12' : 'm6' }}"
                >

                    <input
                        value="{{ $v('brandbody') }}"
                        readonly
                    >

                    <label class="active">
                        Marca carroceria
                    </label>

                </div>

            </div>


            <div class="row">

                <div class="input-field col s12 m3">

                    <input
                        value="{{ $v('adhesivenumber') }}"
                        readonly
                    >

                    <label class="active">
                        Número adesivo
                    </label>

                </div>


                <div class="input-field col s12 m3">

                    <input
                        value="{{ $v('numberbody') }}"
                        readonly
                    >

                    <label class="active">
                        Número carroceria
                    </label>

                </div>


                <div class="input-field col s12 m6">

                    <input
                        value="{{ $bodyTypes[(int) $v('typebody')] ?? '' }}"
                        readonly
                    >

                    <label class="active">
                        Tipo carroceria
                    </label>

                </div>

            </div>


            @if($fuel !== 6)

                <div class="row">

                    <div class="input-field col s12 m4">

                        <input
                            value="{{ $exchangeDescriptions[(int) $v('typeexchange')] ?? '' }}"
                            readonly
                        >

                        <label class="active">
                            Tipo de câmbio
                        </label>

                    </div>


                    <div class="input-field col s12 m4">

                        <input
                            value="{{ $v('numberexchange') }}"
                            readonly
                        >

                        <label class="active">
                            Número câmbio
                        </label>

                    </div>


                    <div class="input-field col s12 m4">

                        <input
                            value="{{ $v('qtygear') }}"
                            readonly
                        >

                        <label class="active">
                            Quantidade de marchas
                        </label>

                    </div>

                </div>


                <div class="row">

                    <div class="input-field col s12 m4">

                        <input
                            value="{{ $v('differential_number') }}"
                            readonly
                        >

                        <label class="active">
                            Número diferencial
                        </label>

                    </div>


                    <div class="input-field col s12 m4">

                        <input
                            value="{{ $v('injectionpump') }}"
                            readonly
                        >

                        <label class="active">
                            Número bomba injetora
                        </label>

                    </div>


                    <div class="input-field col s12 m4">

                        <input
                            value="{{ $v('cylinders') }}"
                            readonly
                        >

                        <label class="active">
                            Cilindros
                        </label>

                    </div>

                </div>

            @endif


            {{-- FLAGS --}}
            <div class="row">

                <div class="col s12 m4">
                    <p>
                        <label>
                            <input
                                type="checkbox"
                                @checked((bool) $v('transformedvehicle'))
                                disabled
                            >
                            <span>Veículo transformado</span>
                        </label>
                    </p>
                </div>


                @if($fuel !== 6)

                    <div class="col s12 m4">
                        <p>
                            <label>
                                <input
                                    type="checkbox"
                                    @checked((bool) $v('cabmarked'))
                                    disabled
                                >
                                <span>Veículo com cabine marcada</span>
                            </label>
                        </p>
                    </div>

                @endif


                <div class="col s12 m4">
                    <p>
                        <label>
                            <input
                                type="checkbox"
                                @checked((bool) $v('tracking'))
                                disabled
                            >
                            <span>Veículo com rastreamento?</span>
                        </label>
                    </p>
                </div>


                <div class="col s12 m4">
                    <p>
                        <label>
                            <input
                                type="checkbox"
                                @checked((bool) $v('cover'))
                                disabled
                            >
                            <span>Veículo com cobertura?</span>
                        </label>
                    </p>
                </div>


                @if($fuel !== 6)

                    <div class="col s12 m4">
                        <p>
                            <label>
                                <input
                                    type="checkbox"
                                    @checked((bool) $v('vehiclewithblocker'))
                                    disabled
                                >
                                <span>Veículo com bloqueador?</span>
                            </label>
                        </p>
                    </div>

                @endif

            </div>


            <div class="row">

                <div class="input-field col s12">

                    <textarea
                        class="materialize-textarea"
                        readonly
                    >{{ $v('obsvehicle') }}</textarea>

                    <label class="active">
                        Observações
                    </label>

                </div>

            </div>


            <div class="row">

                <div class="input-field col s12 m8">

                    <input
                        value="R$ {{ number_format(
                            (float) $v('monthlypayment', 0),
                            2,
                            ',',
                            '.'
                        ) }}"
                        readonly
                    >

                    <label class="active">
                        Mensalidade
                    </label>

                </div>


                @if($fuel === 6)

                    <div class="input-field col s12 m4">

                        <input
                            value="{{ $v('quota') }}"
                            readonly
                        >

                        <label class="active">
                            Quota
                        </label>

                    </div>

                @endif

            </div>

        </div>

    </div>


    {{-- FIPE --}}
    @if($fuel !== 6)

        <div class="col s12">

            <div class="card-panel">

                <h5>Cálculo Quota</h5>

                @php
                    $fipe = $v('returnfipe');
                @endphp

                @if(!empty($fipe))

                    <table class="centered responsive-table">

                        <thead>
                            <tr>
                                <th>Código FIPE</th>
                                <th>Marca</th>
                                <th>Modelo</th>
                                <th>Preço</th>
                                <th>Valor 90%</th>
                                <th>Valor Adicional</th>
                                <th>Quota</th>
                                <th>Data referência</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <td>
                                    {{ data_get($fipe, 'fipe_codigo')
                                        ?? data_get($fipe, 'CodigoFipe') }}
                                </td>

                                <td>
                                    {{ data_get($fipe, 'marca')
                                        ?? data_get($fipe, 'Marca') }}
                                </td>

                                <td>
                                    {{ data_get($fipe, 'name')
                                        ?? data_get($fipe, 'Name') }}
                                </td>

                                <td>
                                    R$
                                    {{ number_format(
                                        (float) (
                                            data_get($fipe, 'preco')
                                            ?? data_get($fipe, 'Preco')
                                            ?? 0
                                        ),
                                        2,
                                        ',',
                                        '.'
                                    ) }}
                                </td>

                                <td>
                                    R$
                                    {{ number_format(
                                        (float) (
                                            data_get($fipe, 'preco_noventa')
                                            ?? data_get($fipe, 'PrecoNoventa')
                                            ?? 0
                                        ),
                                        2,
                                        ',',
                                        '.'
                                    ) }}
                                </td>

                                <td>
                                    R$
                                    {{ number_format(
                                        (float) (
                                            data_get($fipe, 'additional')
                                            ?? data_get($fipe, 'Adicional')
                                            ?? 0
                                        ),
                                        2,
                                        ',',
                                        '.'
                                    ) }}
                                </td>

                                <td>
                                    {{ data_get($fipe, 'quota')
                                        ?? data_get($fipe, 'Quota') }}
                                </td>

                                <td>
                                    {{ data_get($fipe, 'referencia')
                                        ?? data_get($fipe, 'Referencia') }}
                                </td>
                            </tr>
                        </tbody>

                    </table>

                @else

                    <p class="center grey-text">
                        Nenhum registro encontrado.
                    </p>

                @endif

            </div>

        </div>


        {{-- ANEXOS --}}
        <div class="col s12">

            <div class="card-panel">

                <h5>Anexos</h5>

                @if(count($v('annex', [])))

                    <table class="centered responsive-table">

                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Tipo veículo</th>
                                <th>Placa</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($v('annex', []) as $index => $annex)

                                <tr>
                                    <td>{{ $index + 1 }}</td>

                                    <td>
                                        {{ data_get(
                                            $annex,
                                            'descriptiontypevehicle'
                                        ) }}
                                    </td>

                                    <td>
                                        {{ strtoupper(
                                            data_get($annex, 'board')
                                            ?? ''
                                        ) }}
                                    </td>
                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                @else

                    <p class="center grey-text">
                        Nenhum registro encontrado.
                    </p>

                @endif

            </div>

        </div>

    @endif


    <div class="col s12">

        <div class="card-panel">

            <a
                href="{{ route('vehicle.index') }}"
                class="btn-flat"
            >
                <i class="material-icons left">
                    arrow_back
                </i>

                Voltar
            </a>


            <a
                href="{{ route(
                    'vehicle.edit',
                    $v('idvehicle')
                    ?: $v('idVeiculo')
                ) }}"
                class="btn right"
            >
                <i class="material-icons left">
                    edit
                </i>

                Editar
            </a>

        </div>

    </div>

</div>

@endsection