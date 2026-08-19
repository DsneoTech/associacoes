<!DOCTYPE html>
<html lang="pt-BR">
<head>

    <meta charset="UTF-8">

    <title>Ficha de Vistoria</title>

    <style>

        @page {
            margin: 13px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 8px;
            color: #000;
            margin: 0;
        }

        .content {
            width: 100%;
        }

        .row {
            width: 100%;
            clear: both;
            overflow: hidden;
        }

        .col2,
        .col3,
        .col4,
        .col5,
        .col6,
        .col10,
        .col12 {
            float: left;
            padding: 2px;
        }

        .col2 {
            width: 16.666%;
        }

        .col3 {
            width: 25%;
        }

        .col4 {
            width: 33.333%;
        }

        .col5 {
            width: 41.666%;
        }

        .col6 {
            width: 50%;
        }

        .col10 {
            width: 83.333%;
        }

        .col12 {
            width: 100%;
        }

        label {
            font-weight: bold;
            display: block;
        }

        .value {
            font-size: 9px;
            font-weight: normal;
            text-transform: uppercase;
        }

        .field {
            border: 1px solid #777;
            min-height: 23px;
            padding: 5px 3px 2px;
            margin-top: 1px;
        }

        .header-field {
            border: 1px solid #777;
            height: 42px;
            padding: 4px;
            text-align: center;
        }

        .header-field .value {
            display: block;
            padding-top: 10px;
            font-size: 13px;
        }

        .logo {
            text-align: center;
            height: 42px;
        }

        .logo img {
            max-height: 42px;
            max-width: 100px;
        }

        .box {
            border: 1px solid #777;
        }

        .section {
            margin-top: 5px;
        }

        .section-title {
            margin: 0;
            padding: 4px;
            font-size: 10px;
            font-weight: bold;
            background: #eee;
            border-bottom: 1px solid #777;
        }

        .checkbox-row {
            padding: 7px 5px;
        }

        .checkbox-item {
            display: inline-block;
            margin-right: 30px;
            white-space: nowrap;
        }

        .check-box {
            display: inline-block;
            width: 10px;
            height: 10px;
            border: 1px solid #000;
            vertical-align: middle;
            margin-left: 3px;
        }

        .inspection-grid {
            width: 100%;
            border-collapse: collapse;
        }

        .inspection-grid td {
            width: 25%;
            vertical-align: top;
            padding: 2px;
        }

        .inspection-item {
            border: 1px solid #777;
            min-height: 24px;
            padding: 5px 3px;
        }

        .inspection-description {
            font-size: 7px;
        }

        .option-letter {
            display: inline-block;
            border-left: 1px solid #777;
            padding-left: 3px;
            margin-left: 3px;
            font-weight: bold;
        }

        .signature {
            margin-top: 5px;
            border: 1px solid #777;
            padding: 18px 5px 7px;
        }

        .signature td {
            width: 33.333%;
            text-align: center;
            padding: 5px;
        }

        .signature-line {
            border-top: 1px solid #000;
            margin-top: 25px;
            padding-top: 3px;
        }

    </style>

</head>

<body>

@php

    $fuelDescriptions = [
        1 => 'ÁLCOOL',
        2 => 'DIESEL',
        3 => 'GASOLINA',
        4 => 'GÁS',
        5 => 'ELÉTRICO',
        6 => 'SEM MOTOR',
    ];

    $categoryDescriptions = [
        1 => 'ALUGUEL',
        2 => 'PRÓPRIA',
    ];

    $colorDescriptions = [
        1 => 'AMARELO',
        2 => 'AZUL',
        3 => 'BEGE',
        4 => 'BRANCO',
        5 => 'BORDO',
        6 => 'CINZA',
        7 => 'DOURADO',
        8 => 'LARANJA',
        9 => 'MARROM',
        10 => 'PRATA',
        11 => 'VERDE',
        12 => 'VERMELHA',
        13 => 'PRETA',
        14 => 'FANTASIA',
        15 => 'INDEFINIDO',
        16 => 'GRENA',
        17 => 'ROSA',
    ];

    $bodyDescriptions = [
        1 => 'TAMPA BAIXA',
        2 => 'SIDER',
        3 => 'BAÚ',
        4 => 'TANQUE DE FERRO',
        5 => 'TANQUE INOX',
        6 => 'TANQUE REVESTIDO',
        7 => 'TANQUE REVESTIDO INOX',
        8 => 'FRIGORÍFICO SEM MOTOR',
        9 => 'FRIGORÍFICO COM MOTOR',
        10 => 'BASCULANTE',
        11 => 'ROLL-ON',
        12 => 'GRANELEIRA',
        13 => 'FLORESTAL',
        14 => 'TANQUE DE ALUMÍNIO',
        15 => 'PLATAFORMA',
        16 => 'TANQUE DE AÇO CARBONO',
        17 => 'SILO',
        18 => 'TANQUE DE GÁS PRESSURIZADO',
    ];

    $exchangeDescriptions = [
        1 => 'AUTOMÁTICO',
        2 => 'SEMIAUTOMÁTICO',
        3 => 'MANUAL',
    ];

@endphp

<div class="content">

    {{-- CABEÇALHO --}}
    <div class="row">

        <div class="col3">
            <div class="header-field">

                <label>N. Vistoria</label>

                <span class="value">
                    {{ $idinspection ?? '' }}
                </span>

            </div>
        </div>

        <div class="col3">
            <div class="header-field">

                <label>Data</label>

                <span class="value">
                    {{ $dateinspection ?? '' }}
                </span>

            </div>
        </div>

        <div class="col6">
            <div class="logo">

                @if(file_exists(public_path('images/ascars.jpg')))

                    <img
                        src="{{ public_path('images/ascars.jpg') }}"
                        alt="Logo"
                    >

                @endif

            </div>
        </div>

    </div>

    {{-- ASSOCIADO --}}
    <div class="row">

        <div class="col6">
            <div class="field">

                <label>
                    Nome

                    <span class="value">
                        {{ mb_strtoupper($fullname ?? '') }}
                    </span>

                </label>

            </div>
        </div>

        <div class="col6">
            <div class="field">

                <label>
                    Endereço

                    <span class="value">
                        {{ mb_strtoupper($address ?? '') }}
                    </span>

                </label>

            </div>
        </div>

    </div>

    <div class="row">

        <div class="col6">
            <div class="field">

                <label>
                    Bairro

                    <span class="value">
                        {{ mb_strtoupper($district ?? '') }}
                    </span>

                </label>

            </div>
        </div>

        <div class="col4">
            <div class="field">

                <label>
                    Cidade

                    <span class="value">
                        {{ mb_strtoupper($persondescriptioncity ?? '') }}
                    </span>

                </label>

            </div>
        </div>

        <div class="col2">
            <div class="field">

                <label>
                    UF

                    <span class="value">
                        {{ mb_strtoupper($personuf ?? '') }}
                    </span>

                </label>

            </div>
        </div>

    </div>

    <div class="row">

        <div class="col5">
            <div class="field">
                <label>
                    CPF/CNPJ

                    <span class="value">
                        {{ $cpfcnpj ?? '' }}
                    </span>
                </label>
            </div>
        </div>

        <div class="col3">
            <div class="field">
                <label>
                    CEP

                    <span class="value">
                        {{ $cep ?? '' }}
                    </span>
                </label>
            </div>
        </div>

        <div class="col4">
            <div class="field">
                <label>
                    Telefone

                    <span class="value">
                        {{ $phone ?? '' }}
                    </span>
                </label>
            </div>
        </div>

    </div>

    {{-- DUT --}}
    <div class="row">

        <div class="col5">
            <div class="field">
                <label>
                    CPF/CNPJ (DUT)

                    <span class="value">
                        {{ $cpfcnpjdut ?? '' }}
                    </span>
                </label>
            </div>
        </div>

        <div class="col3">
            <div class="field">
                <label>
                    Renavam

                    <span class="value">
                        {{ $renavan ?? '' }}
                    </span>
                </label>
            </div>
        </div>

        <div class="col4">
            <div class="field">
                <label>
                    DUT em nome de

                    <span class="value">
                        {{ mb_strtoupper($namedut ?? '') }}
                    </span>
                </label>
            </div>
        </div>

    </div>

    {{-- VEÍCULO --}}
    <div class="row">

        <div class="col3">
            <div class="field">
                <label>
                    Placa
                    <span class="value">
                        {{ mb_strtoupper($board ?? '') }}
                    </span>
                </label>
            </div>
        </div>

        <div class="col3">
            <div class="field">
                <label>
                    Chassi
                    <span class="value">
                        {{ mb_strtoupper($frame ?? '') }}
                    </span>
                </label>
            </div>
        </div>

        <div class="col3">
            <div class="field">
                <label>
                    Fabricante
                    <span class="value">
                        {{ mb_strtoupper($descriptionbrandvehicle ?? '') }}
                    </span>
                </label>
            </div>
        </div>

        <div class="col3">
            <div class="field">
                <label>
                    Modelo
                    <span class="value">
                        {{ mb_strtoupper($descriptionmodelvehicle ?? '') }}
                    </span>
                </label>
            </div>
        </div>

    </div>

    <div class="row">

        <div class="col3">
            <div class="field">
                <label>
                    Combustível

                    <span class="value">
                        {{ $fuelDescriptions[(int) ($fuel ?? 0)] ?? '' }}
                    </span>
                </label>
            </div>
        </div>

        <div class="col3">
            <div class="field">
                <label>
                    Ano/Mod.

                    <span class="value">
                        {{ $yearmodel ?? '' }}
                    </span>
                </label>
            </div>
        </div>

        <div class="col3">
            <div class="field">
                <label>
                    Categoria placa

                    <span class="value">
                        {{ $categoryDescriptions[(int) ($categoryboard ?? 0)] ?? '' }}
                    </span>
                </label>
            </div>
        </div>

        <div class="col3">
            <div class="field">
                <label>
                    Cor

                    <span class="value">
                        {{ $colorDescriptions[(int) ($color ?? 0)] ?? '' }}
                    </span>
                </label>
            </div>
        </div>

    </div>

    <div class="row">

        <div class="col2">
            <div class="field">
                <label>
                    Estado

                    <span class="value">
                        {{ mb_strtoupper($uf ?? '') }}
                    </span>
                </label>
            </div>
        </div>

        <div class="col4">
            <div class="field">
                <label>
                    Cidade

                    <span class="value">
                        {{ mb_strtoupper($descriptioncity ?? '') }}
                    </span>
                </label>
            </div>
        </div>

        <div class="col4">
            <div class="field">
                <label>
                    Tipo veículo

                    <span class="value">
                        {{ mb_strtoupper($descriptiontypevehicle ?? '') }}
                    </span>
                </label>
            </div>
        </div>

        <div class="col2">
            <div class="field">
                <label>
                    Num. Motor

                    <span class="value">
                        {{ $numbermotor ?? '' }}
                    </span>
                </label>
            </div>
        </div>

    </div>

    <div class="row">

        <div class="col3">
            <div class="field">
                <label>
                    Marca carroceria

                    <span class="value">
                        {{ mb_strtoupper($brandbody ?? '') }}
                    </span>
                </label>
            </div>
        </div>

        <div class="col3">
            <div class="field">
                <label>
                    Tipo carroceria

                    <span class="value">
                        {{ $bodyDescriptions[(int) ($typebody ?? 0)] ?? '' }}
                    </span>
                </label>
            </div>
        </div>

        <div class="col3">
            <div class="field">
                <label>
                    Tipo câmbio

                    <span class="value">
                        {{ $exchangeDescriptions[(int) ($typeexchange ?? 0)] ?? '' }}
                    </span>
                </label>
            </div>
        </div>

        <div class="col3">
            <div class="field">
                <label>
                    Número câmbio

                    <span class="value">
                        {{ $numberexchange ?? '' }}
                    </span>
                </label>
            </div>
        </div>

    </div>

    <div class="row">

        <div class="col2">
            <div class="field">
                <label>
                    Núm. Diferencial

                    <span class="value">
                        {{ $differentialnumber ?? '' }}
                    </span>
                </label>
            </div>
        </div>

        <div class="col10">
            <div class="field">
                <label>
                    Observações

                    <span class="value">
                        {{ mb_strtoupper($obsvehicle ?? '') }}
                    </span>
                </label>
            </div>
        </div>

    </div>

    {{-- FIPE / VALOR --}}
    @if(!empty($returnfipe))

        <div class="row">

            <div class="col4">
                <div class="field">

                    <label>
                        Valor estimado

                        <span class="value">
                            R$
                            {{ number_format(
                                (float) ($returnfipe['preco'] ?? 0),
                                2,
                                ',',
                                '.'
                            ) }}
                        </span>

                    </label>

                </div>
            </div>

            <div class="col4">
                <div class="field">

                    <label>
                        Valor adicional

                        <span class="value">
                            R$
                            {{ number_format(
                                (float) ($returnfipe['additional'] ?? 0),
                                2,
                                ',',
                                '.'
                            ) }}
                        </span>

                    </label>

                </div>
            </div>

            <div class="col4">
                <div class="field">

                    <label>
                        Quotas

                        <span class="value">
                            {{ $returnfipe['quota'] ?? '' }}
                        </span>

                    </label>

                </div>
            </div>

        </div>

    @else

        <div class="row">

            <div class="col6">
                <div class="field">

                    <label>
                        Valor estimado

                        <span class="value">
                            R$
                            {{ number_format(
                                (float) ($value ?? 0),
                                2,
                                ',',
                                '.'
                            ) }}
                        </span>

                    </label>

                </div>
            </div>

            <div class="col6">
                <div class="field">

                    <label>
                        Quotas

                        <span class="value">
                            {{ $quota ?? '' }}
                        </span>

                    </label>

                </div>
            </div>

        </div>

    @endif

    {{-- TIPO DE VISTORIA --}}
    <div class="section box">

        <p class="section-title">
            Tipo vistoria
        </p>

        <div class="checkbox-row">

            <span class="checkbox-item">
                Novo
                <span class="check-box"></span>
            </span>

            <span class="checkbox-item">
                Inc. Sinistro
                <span class="check-box"></span>
            </span>

            <span class="checkbox-item">
                Substituição
                <span class="check-box"></span>
            </span>

            <span class="checkbox-item">
                Renovação
                <span class="check-box"></span>
            </span>

        </div>

    </div>

    {{-- ITENS --}}
    <div class="section box">

        <p class="section-title">
            Itens vistoria
        </p>

        <table class="inspection-grid">

            @foreach(collect($inspectionitems ?? [])->chunk(4) as $row)

                <tr>

                    @foreach($row as $item)

                        <td>

                            <div class="inspection-item">

                                <span class="inspection-description">
                                    {{ $item['description'] ?? '' }}
                                </span>

                                @if(!empty($item['multiple']))

                                    @foreach($item['multiple'] as $option)

                                        <span class="option-letter">
                                            {{ $option['firstletter'] ?? '' }}
                                        </span>

                                    @endforeach

                                @endif

                            </div>

                        </td>

                    @endforeach

                    @for(
                        $i = $row->count();
                        $i < 4;
                        $i++
                    )
                        <td></td>
                    @endfor

                </tr>

            @endforeach

        </table>

    </div>

    {{-- ASSINATURAS --}}
    <div class="signature">

        <table style="width:100%;">

            <tr>

                <td>
                    <div class="signature-line">
                        RG/CPF
                    </div>
                </td>

                <td>
                    <div class="signature-line">
                        Nome legível
                    </div>
                </td>

                <td>
                    <div class="signature-line">
                        Assinatura
                    </div>
                </td>

            </tr>

        </table>

    </div>

</div>

</body>
</html>