@extends('layouts.app')

@section('content')

@php

    $fuels = [
        1 => 'Álcool',
        2 => 'Diesel',
        3 => 'Gasolina',
        4 => 'Gás',
        5 => 'Elétrico',
        6 => 'Sem motor',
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
        1 => 'Aberta',
        2 => 'Fechada',
    ];

    $bodyMaterials = [
        1 => 'Madeira',
        2 => 'Chapa de alumínio',
        3 => 'Chapa de aço',
        4 => 'Fibra',
        5 => 'Outros',
    ];

@endphp


<div class="row">

    <div class="col s12">

        <h4>Visualizar vistoria</h4>

        <p class="grey-text">
            Aqui você pode visualizar as informações da vistoria já realizada.
        </p>

    </div>


    {{-- DADOS --}}
    <div class="col s12">

        <div class="card-panel">

            <h5>Dados</h5>


            <div class="row">

                <div class="input-field col s12 m5">

                    <input
                        type="text"
                        value="{{ $overhaul['fullname'] ?? '' }}"
                        readonly
                    >

                    <label class="active">
                        Proprietário
                    </label>

                </div>


                <div class="input-field col s12 m7">

                    <input
                        type="text"
                        value="{{ $overhaul['cpfcnpj'] ?? '' }}"
                        readonly
                    >

                    <label class="active">
                        CPF/CNPJ
                    </label>

                </div>

            </div>


            <div class="row">

                <div class="input-field col s12 m6">

                    <input
                        type="text"
                        value="{{ $overhaul['descriptionstate'] ?? '' }}"
                        readonly
                    >

                    <label class="active">
                        Estado
                    </label>

                </div>


                <div class="input-field col s12 m6">

                    <input
                        type="text"
                        value="{{ $overhaul['descriptioncity'] ?? '' }}"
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
                        type="text"
                        value="{{ $overhaul['descriptionbrandvehicle'] ?? '' }}"
                        readonly
                    >

                    <label class="active">
                        Marca
                    </label>

                </div>


                <div class="input-field col s12 m4">

                    <input
                        type="text"
                        value="{{ $overhaul['descriptionmodelvehicle'] ?? '' }}"
                        readonly
                    >

                    <label class="active">
                        Modelo
                    </label>

                </div>


                <div class="input-field col s12 m4">

                    <input
                        type="text"
                        value="{{ $overhaul['descriptiontypevehicle'] ?? '' }}"
                        readonly
                    >

                    <label class="active">
                        Tipo veículo
                    </label>

                </div>

            </div>


            <div class="row">

                <div class="input-field col s12 m3">

                    <input
                        type="text"
                        value="{{ $fuels[(int) ($overhaul['fuel'] ?? 0)] ?? '' }}"
                        readonly
                    >

                    <label class="active">
                        Combustível
                    </label>

                </div>


                <div class="input-field col s12 m3">

                    <input
                        type="text"
                        value="{{ $overhaul['yearmodel'] ?? '' }}"
                        readonly
                    >

                    <label class="active">
                        Ano/Modelo
                    </label>

                </div>


                <div class="input-field col s12 m3">

                    <input
                        type="text"
                        value="{{ strtoupper($overhaul['board'] ?? '') }}"
                        readonly
                    >

                    <label class="active">
                        Placa
                    </label>

                </div>


                <div class="input-field col s12 m3">

                    <input
                        type="text"
                        value="{{ $categories[(int) ($overhaul['categoryboard'] ?? 0)] ?? '' }}"
                        readonly
                    >

                    <label class="active">
                        Categoria placa
                    </label>

                </div>

            </div>


            <div class="row">

                <div class="input-field col s12 m3">

                    <input
                        type="text"
                        value="{{ $overhaul['namedut'] ?? '' }}"
                        readonly
                    >

                    <label class="active">
                        Nome DUT
                    </label>

                </div>


                <div class="input-field col s12 m3">

                    <input
                        type="text"
                        value="{{ $overhaul['numberdut'] ?? '' }}"
                        readonly
                    >

                    <label class="active">
                        Número DUT
                    </label>

                </div>


                <div class="input-field col s12 m3">

                    <input
                        type="text"
                        value="{{ $overhaul['cpfcnpjdut'] ?? '' }}"
                        readonly
                    >

                    <label class="active">
                        CPF/CNPJ DUT
                    </label>

                </div>


                <div class="input-field col s12 m3">

                    <input
                        type="text"
                        value="{{ $overhaul['frame'] ?? '' }}"
                        readonly
                    >

                    <label class="active">
                        Chassi
                    </label>

                </div>

            </div>


            <div class="row">

                <div class="input-field col s12 m6">

                    <input
                        type="text"
                        value="{{ $overhaul['renavan'] ?? '' }}"
                        readonly
                    >

                    <label class="active">
                        Renavam
                    </label>

                </div>


                <div class="input-field col s12 m6">

                    <input
                        type="text"
                        value="{{ $colors[(int) ($overhaul['color'] ?? 0)] ?? '' }}"
                        readonly
                    >

                    <label class="active">
                        Cor
                    </label>

                </div>

            </div>


            <div class="row">

                <div class="input-field col s12 m4">

                    <input
                        type="text"
                        value="{{ $overhaul['numbermotor'] ?? '' }}"
                        readonly
                    >

                    <label class="active">
                        Número motor
                    </label>

                </div>


                <div class="input-field col s12 m4">

                    <input
                        type="text"
                        value="{{ $overhaul['brandbody'] ?? '' }}"
                        readonly
                    >

                    <label class="active">
                        Marca carroceria
                    </label>

                </div>


                <div class="input-field col s12 m4">

                    <input
                        type="text"
                        value="{{ $overhaul['numberbody'] ?? '' }}"
                        readonly
                    >

                    <label class="active">
                        Número carroceria
                    </label>

                </div>

            </div>


            <div class="row">

                <div class="input-field col s12 m6">

                    <input
                        type="text"
                        value="{{ $bodyTypes[(int) ($overhaul['typebody'] ?? 0)] ?? '' }}"
                        readonly
                    >

                    <label class="active">
                        Tipo carroceria
                    </label>

                </div>


                <div class="input-field col s12 m6">

                    <input
                        type="text"
                        value="{{ $bodyMaterials[(int) ($overhaul['materialsbody'] ?? 0)] ?? '' }}"
                        readonly
                    >

                    <label class="active">
                        Material carroceria
                    </label>

                </div>

            </div>


            <div class="row">

                <div class="input-field col s12 m3">

                    <input
                        type="text"
                        value="{{ $overhaul['dateinspection'] ?? '' }}"
                        readonly
                    >

                    <label class="active">
                        Data da vistoria
                    </label>

                </div>


                <div class="input-field col s12 m4">

                    <input
                        type="text"
                        value="{{ $overhaul['descriptioninspection'] ?? '' }}"
                        readonly
                    >

                    <label class="active">
                        Tipo vistoria
                    </label>

                </div>


                <div class="input-field col s12 m5">

                    <input
                        type="text"
                        value="{{ $overhaul['inspectionothers'] ?? '' }}"
                        readonly
                    >

                    <label class="active">
                        Outros
                    </label>

                </div>

            </div>

        </div>

    </div>


    {{-- ITENS --}}
    <div class="col s12">

        <div class="card-panel">

            <h5>Itens vistoria</h5>

            <div class="row">

                @foreach(
                    $overhaul['inspectionitems'] ?? []
                    as $item
                )

                    <div class="col s12 m3">

                        <p>

                            <label>

                                <input
                                    type="checkbox"
                                    class="filled-in"
                                    @checked(!empty($item['check']))
                                    disabled
                                >

                                <span>
                                    {{ $item['description'] }}
                                </span>

                            </label>

                        </p>


                        @foreach(
                            $item['multiple'] ?? []
                            as $option
                        )

                            <p>

                                <label>

                                    <input
                                        type="checkbox"
                                        @checked(!empty($option['check']))
                                        disabled
                                    >

                                    <span>
                                        {{ $option['description'] }}
                                    </span>

                                </label>

                            </p>

                        @endforeach


                        @if(
                            !empty($item['check'])
                            && ($item['type'] ?? 'N') !== 'N'
                        )

                            <p>

                                @if($item['type'] === 'D')

                                    <small>Data:</small>

                                @elseif($item['type'] === 'S')

                                    <small>Quantidade:</small>

                                @elseif($item['type'] === 'P')

                                    <small>Porcentagem:</small>

                                @endif

                                <strong>
                                    {{ $item['value'] ?? '' }}
                                </strong>

                            </p>

                        @endif

                    </div>

                @endforeach

            </div>

        </div>

    </div>


    {{-- FOTOS --}}
    <div class="col s12">

        <div class="card-panel">

            <h5>Fotos vistoria</h5>


            <div class="row">

                @forelse(
                    $overhaul['imgs'] ?? []
                    as $photo
                )

                    <div class="col s12 m4 center">

                        <a
                            href="{{ asset(
                                'storage/'
                                . $photo['url']
                            ) }}"
                            target="_blank"
                        >

                            <img
                                src="{{ asset(
                                    'storage/'
                                    . (
                                        $photo['thumb']
                                        ?: $photo['url']
                                    )
                                ) }}"
                                alt="Foto da vistoria"
                                style="
                                    max-width: 200px;
                                    max-height: 120px;
                                    margin: 10px;
                                "
                            >

                        </a>

                    </div>

                @empty

                    <div class="col s12">

                        <p class="center grey-text">
                            Nenhum registro encontrado.
                        </p>

                    </div>

                @endforelse

            </div>

        </div>

    </div>


    {{-- AÇÕES --}}
    <div class="col s12">

        <div class="card-panel">

            <div class="row">

                <div class="col s12">

                    <a
                        href="{{ route('overhaul.index') }}"
                        class="btn-flat"
                    >
                        <i class="material-icons left">
                            arrow_back
                        </i>

                        Voltar
                    </a>


                    <a
                        href="{{ route(
                            'overhaul.pdf',
                            $overhaul['idinspection']
                        ) }}"
                        target="_blank"
                        class="btn waves-effect waves-light right"
                    >
                        <i class="material-icons left">
                            picture_as_pdf
                        </i>

                        Ficha de vistoria
                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection