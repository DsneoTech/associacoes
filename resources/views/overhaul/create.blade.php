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

        <h4>Cadastrar vistoria</h4>

        <p class="grey-text">
            Aqui você pode cadastrar uma nova vistoria.
        </p>

    </div>


    <form
        method="POST"
        action="{{ route(
            'overhaul.store',
            $overhaul['idinspection']
        ) }}"
        enctype="multipart/form-data"
        id="overhaul-form"
    >

        @csrf


        {{-- DADOS --}}
        <div class="col s12">

            <div class="card-panel">

                <h5>Dados</h5>


                {{-- PROPRIETÁRIO --}}
                <div class="row">

                    <div class="input-field col s12 m5">

                        <input
                            type="text"
                            value="{{ $overhaul['fullname'] ?? '' }}"
                            disabled
                        >

                        <label class="active">
                            Proprietário
                        </label>

                    </div>


                    <div class="input-field col s12 m7">

                        <input
                            type="text"
                            value="{{ $overhaul['cpfcnpj'] ?? '' }}"
                            disabled
                        >

                        <label class="active">
                            CPF/CNPJ
                        </label>

                    </div>

                </div>


                {{-- LOCALIZAÇÃO --}}
                <div class="row">

                    <div class="input-field col s12 m3">

                        <input
                            type="text"
                            value="{{ $overhaul['adhesivenumber'] ?? '' }}"
                            disabled
                        >

                        <label class="active">
                            Número adesivo
                        </label>

                    </div>


                    <div class="input-field col s12 m3">

                        <input
                            type="text"
                            value="{{ $overhaul['descriptionstate'] ?? '' }}"
                            disabled
                        >

                        <label class="active">
                            Estado
                        </label>

                    </div>


                    <div class="input-field col s12 m6">

                        <input
                            type="text"
                            value="{{ $overhaul['descriptioncity'] ?? '' }}"
                            disabled
                        >

                        <label class="active">
                            Cidade
                        </label>

                    </div>

                </div>


                {{-- MARCA/MODELO/TIPO --}}
                <div class="row">

                    <div class="input-field col s12 m4">

                        <input
                            type="text"
                            value="{{ $overhaul['descriptionbrandvehicle'] ?? '' }}"
                            disabled
                        >

                        <label class="active">
                            Marca
                        </label>

                    </div>


                    <div class="input-field col s12 m4">

                        <input
                            type="text"
                            value="{{ $overhaul['descriptionmodelvehicle'] ?? '' }}"
                            disabled
                        >

                        <label class="active">
                            Modelo
                        </label>

                    </div>


                    <div class="input-field col s12 m4">

                        <input
                            type="text"
                            value="{{ $overhaul['descriptiontypevehicle'] ?? '' }}"
                            disabled
                        >

                        <label class="active">
                            Tipo veículo
                        </label>

                    </div>

                </div>


                {{-- COMBUSTÍVEL / ANO / PLACA --}}
                <div class="row">

                    <div class="input-field col s12 m3">

                        <input
                            type="text"
                            value="{{ $fuels[(int) ($overhaul['fuel'] ?? 0)] ?? '' }}"
                            disabled
                        >

                        <label class="active">
                            Combustível
                        </label>

                    </div>


                    <div class="input-field col s12 m2">

                        <input
                            type="text"
                            value="{{ $overhaul['yearmodel'] ?? '' }}"
                            disabled
                        >

                        <label class="active">
                            Ano/Modelo
                        </label>

                    </div>


                    <div class="input-field col s12 m2">

                        <input
                            type="text"
                            value="{{ strtoupper($overhaul['board'] ?? '') }}"
                            disabled
                        >

                        <label class="active">
                            Placa
                        </label>

                    </div>


                    <div class="input-field col s12 m5">

                        <input
                            type="text"
                            value="{{ $categories[(int) ($overhaul['categoryboard'] ?? 0)] ?? '' }}"
                            disabled
                        >

                        <label class="active">
                            Categoria placa
                        </label>

                    </div>

                </div>


                {{-- DUT --}}
                <div class="row">

                    <div class="input-field col s12 m3">

                        <input
                            type="text"
                            value="{{ $overhaul['namedut'] ?? '' }}"
                            disabled
                        >

                        <label class="active">
                            Nome DUT
                        </label>

                    </div>


                    <div class="input-field col s12 m3">

                        <input
                            type="text"
                            value="{{ $overhaul['numberdut'] ?? '' }}"
                            disabled
                        >

                        <label class="active">
                            Número DUT
                        </label>

                    </div>


                    <div class="input-field col s12 m3">

                        <input
                            type="text"
                            value="{{ $overhaul['cpfcnpjdut'] ?? '' }}"
                            disabled
                        >

                        <label class="active">
                            CPF/CNPJ DUT
                        </label>

                    </div>


                    <div class="input-field col s12 m3">

                        <input
                            type="text"
                            value="{{ $overhaul['frame'] ?? '' }}"
                            disabled
                        >

                        <label class="active">
                            Chassi
                        </label>

                    </div>

                </div>


                {{-- RENAVAM / COR --}}
                <div class="row">

                    <div class="input-field col s12 m6">

                        <input
                            type="text"
                            value="{{ $overhaul['renavan'] ?? '' }}"
                            disabled
                        >

                        <label class="active">
                            Renavam
                        </label>

                    </div>


                    <div class="input-field col s12 m6">

                        <input
                            type="text"
                            value="{{ $colors[(int) ($overhaul['color'] ?? 0)] ?? '' }}"
                            disabled
                        >

                        <label class="active">
                            Cor
                        </label>

                    </div>

                </div>


                {{-- MOTOR/CARROCERIA --}}
                <div class="row">

                    <div class="input-field col s12 m4">

                        <input
                            type="text"
                            value="{{ $overhaul['numbermotor'] ?? '' }}"
                            disabled
                        >

                        <label class="active">
                            Número motor
                        </label>

                    </div>


                    <div class="input-field col s12 m4">

                        <input
                            type="text"
                            value="{{ $overhaul['brandbody'] ?? '' }}"
                            disabled
                        >

                        <label class="active">
                            Marca carroceria
                        </label>

                    </div>


                    <div class="input-field col s12 m4">

                        <input
                            type="text"
                            value="{{ $overhaul['numberbody'] ?? '' }}"
                            disabled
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
                            disabled
                        >

                        <label class="active">
                            Tipo carroceria
                        </label>

                    </div>


                    <div class="input-field col s12 m6">

                        <input
                            type="text"
                            value="{{ $bodyMaterials[(int) ($overhaul['materialsbody'] ?? 0)] ?? '' }}"
                            disabled
                        >

                        <label class="active">
                            Material carroceria
                        </label>

                    </div>

                </div>


                {{-- VISTORIA --}}
                <div class="row">

                    <div class="input-field col s12 m3">

                        <input
                            type="text"
                            value="{{ $overhaul['dateinspection'] ?? now()->format('d/m/Y') }}"
                            disabled
                        >

                        <label class="active">
                            Data da vistoria
                        </label>

                    </div>


                    <div class="input-field col s12 m4">

                        <select
                            name="idtypeinspection"
                            id="idtypeinspection"
                            required
                        >

                            <option value="" disabled selected>
                                Escolha sua opção
                            </option>

                            @foreach($overhaul['typeinspection'] ?? [] as $type)

                                <option
                                    value="{{ $type['id'] }}"
                                    @selected(
                                        old('idtypeinspection')
                                        == $type['id']
                                    )
                                >
                                    {{ $type['descriptioninspection'] }}
                                </option>

                            @endforeach

                        </select>

                        <label>
                            Tipo vistoria *
                        </label>

                    </div>


                    <div class="input-field col s12 m5">

                        <input
                            id="inspectionothers"
                            name="inspectionothers"
                            type="text"
                            maxlength="50"
                            value="{{ old('inspectionothers') }}"
                            disabled
                        >

                        <label for="inspectionothers">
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
                        as $itemIndex => $item
                    )

                        <div class="col s12 m3">

                            <p>

                                <label>

                                    <input
                                        type="hidden"
                                        name="inspectionitems[{{ $itemIndex }}][id]"
                                        value="{{ $item['id'] }}"
                                    >

                                    <input
                                        type="hidden"
                                        name="inspectionitems[{{ $itemIndex }}][type]"
                                        value="{{ $item['type'] }}"
                                    >

                                    <input
                                        type="hidden"
                                        name="inspectionitems[{{ $itemIndex }}][check]"
                                        value="0"
                                    >

                                    <input
                                        type="checkbox"
                                        class="filled-in inspection-check"
                                        name="inspectionitems[{{ $itemIndex }}][check]"
                                        value="1"
                                        data-index="{{ $itemIndex }}"
                                    >

                                    <span>
                                        {{ $item['description'] }}
                                    </span>

                                </label>

                            </p>


                            @if(!empty($item['multiple']))

                                <div>

                                    @foreach(
                                        $item['multiple']
                                        as $optionIndex => $option
                                    )

                                        <p>

                                            <label>

                                                <input
                                                    type="hidden"
                                                    name="inspectionitems[{{ $itemIndex }}][multiple][{{ $optionIndex }}][idoption]"
                                                    value="{{ $option['idoption'] }}"
                                                >

                                                <input
                                                    type="hidden"
                                                    name="inspectionitems[{{ $itemIndex }}][multiple][{{ $optionIndex }}][check]"
                                                    value="0"
                                                >

                                                <input
                                                    type="checkbox"
                                                    class="inspection-option option-{{ $itemIndex }}"
                                                    name="inspectionitems[{{ $itemIndex }}][multiple][{{ $optionIndex }}][check]"
                                                    value="1"
                                                    data-multiple="{{ !empty($item['m']) ? 1 : 0 }}"
                                                    disabled
                                                >

                                                <span>
                                                    {{ $option['description'] }}
                                                </span>

                                            </label>

                                        </p>

                                    @endforeach

                                </div>

                            @endif


                            @if(
                                ($item['type'] ?? 'N')
                                !== 'N'
                            )

                                @if($item['type'] === 'D')

                                    <input
                                        type="date"
                                        class="inspection-value value-{{ $itemIndex }}"
                                        name="inspectionitems[{{ $itemIndex }}][value]"
                                        disabled
                                    >

                                @elseif($item['type'] === 'S')

                                    <input
                                        type="number"
                                        class="inspection-value value-{{ $itemIndex }}"
                                        name="inspectionitems[{{ $itemIndex }}][value]"
                                        placeholder="Quantidade"
                                        disabled
                                    >

                                @elseif($item['type'] === 'P')

                                    <input
                                        type="number"
                                        class="inspection-value value-{{ $itemIndex }}"
                                        name="inspectionitems[{{ $itemIndex }}][value]"
                                        placeholder="Porcentagem"
                                        min="0"
                                        max="100"
                                        disabled
                                    >

                                @endif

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

                    <div class="file-field input-field col s12">

                        <div class="btn">

                            <span>
                                <i class="material-icons">
                                    photo_camera
                                </i>
                            </span>

                            <input
                                type="file"
                                name="photos[]"
                                id="photos"
                                accept="image/jpeg,image/png,image/gif"
                                multiple
                            >

                        </div>

                        <div class="file-path-wrapper">

                            <input
                                class="file-path validate"
                                type="text"
                                placeholder="Selecionar fotos"
                            >

                        </div>

                    </div>


                    <div
                        id="photo-preview"
                        class="col s12"
                    >
                    </div>

                </div>

            </div>

        </div>


        {{-- BOTÃO --}}
        <div class="col s12">

            <div class="card-panel">

                <div class="row">

                    <div class="col s12 m6">

                        <p>
                            * Campos obrigatórios
                        </p>

                    </div>


                    <div class="col s12 m6">

                        <button
                            type="submit"
                            class="btn waves-effect waves-light btn-large right green"
                        >
                            <i class="material-icons left">
                                done
                            </i>

                            Cadastrar
                        </button>

                    </div>

                </div>

            </div>

        </div>

    </form>

</div>


<script>

document.addEventListener('DOMContentLoaded', function () {

    const selects = document.querySelectorAll('select');

    if (window.M) {
        M.FormSelect.init(selects);
    }


    const typeInspection =
        document.getElementById('idtypeinspection');

    const others =
        document.getElementById('inspectionothers');


    function checkOther() {

        if (!typeInspection || !others) {
            return;
        }

        const enabled =
            typeInspection.value === '9';

        others.disabled = !enabled;

        if (!enabled) {
            others.value = '';
        }

    }


    typeInspection?.addEventListener(
        'change',
        checkOther
    );

    checkOther();


    document.querySelectorAll(
        '.inspection-check'
    ).forEach(function (checkbox) {

        checkbox.addEventListener(
            'change',
            function () {

                const index =
                    this.dataset.index;

                const enabled =
                    this.checked;

                document.querySelectorAll(
                    '.option-' + index
                ).forEach(function (option) {

                    option.disabled =
                        !enabled;

                    if (!enabled) {
                        option.checked =
                            false;
                    }

                });


                document.querySelectorAll(
                    '.value-' + index
                ).forEach(function (input) {

                    input.disabled =
                        !enabled;

                    if (!enabled) {
                        input.value = '';
                    }

                });

            }
        );

    });


    /*
     * Quando Multiple = false,
     * reproduz o comportamento antigo:
     * somente uma opção pode ficar marcada.
     */
    document.querySelectorAll(
        '.inspection-option'
    ).forEach(function (option) {

        option.addEventListener(
            'change',
            function () {

                if (
                    this.dataset.multiple !== '0'
                    || !this.checked
                ) {
                    return;
                }

                const classes =
                    [...this.classList];

                const groupClass =
                    classes.find(
                        item =>
                            item.startsWith('option-')
                    );

                if (!groupClass) {
                    return;
                }

                document.querySelectorAll(
                    '.' + groupClass
                ).forEach(
                    checkbox => {

                        if (
                            checkbox !== this
                        ) {
                            checkbox.checked =
                                false;
                        }

                    }
                );

            }
        );

    });


    const photos =
        document.getElementById('photos');

    const preview =
        document.getElementById('photo-preview');


    photos?.addEventListener(
        'change',
        function () {

            preview.innerHTML = '';

            [...this.files]
                .forEach(function (file) {

                    if (
                        !file.type.startsWith(
                            'image/'
                        )
                    ) {
                        return;
                    }

                    const reader =
                        new FileReader();

                    reader.onload =
                        function (event) {

                            const div =
                                document.createElement(
                                    'div'
                                );

                            div.className =
                                'col s12 m4 center';

                            const img =
                                document.createElement(
                                    'img'
                                );

                            img.src =
                                event.target.result;

                            img.style.maxWidth =
                                '200px';

                            img.style.maxHeight =
                                '120px';

                            img.style.margin =
                                '10px';

                            div.appendChild(img);

                            preview.appendChild(div);

                        };

                    reader.readAsDataURL(
                        file
                    );

                });

        }
    );

});

</script>

@endsection