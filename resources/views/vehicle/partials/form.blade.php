@php
    $editing = $editing ?? false;

    $getValue = function ($field, $default = '') use ($vehicle) {
        return old(
            $field,
            data_get($vehicle ?? [], $field, $default)
        );
    };

    $getBool = function ($field, $default = false) use ($vehicle) {
        return (bool) old(
            $field,
            data_get($vehicle ?? [], $field, $default)
        );
    };

    $fuel = (string) $getValue('fuel');

    $selectedAnnex = collect(
        old(
            'annex',
            data_get($vehicle ?? [], 'annex', [])
        )
    )
    ->map(function ($item) {
        return (int) (
            data_get($item, 'idvehicle')
            ?? data_get($item, 'idVeiculo')
            ?? $item
        );
    })
    ->values()
    ->all();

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

    $exchangeTypes = [
        1 => 'Automático',
        2 => 'Semiautomático',
        3 => 'Manual',
    ];
@endphp


{{-- ASSOCIADO --}}
<div class="col s12">
    <div class="card-panel">

        <h5>Associado</h5>

        <div class="row">

            <div class="input-field col s12">

                <select
                    name="idperson"
                    id="idperson"
                    required
                >

                    <option value="" disabled>
                        Selecione o associado
                    </option>

                    @foreach($associates ?? [] as $associate)

                        <option
                            value="{{ $associate->idperson }}"
                            @selected(
                                (string) $getValue('idperson')
                                === (string) $associate->idperson
                            )
                        >
                            {{ $associate->namefull }}
                        </option>

                    @endforeach

                </select>

                <label>Associado *</label>

            </div>

        </div>

    </div>
</div>


{{-- DADOS DO VEÍCULO --}}
<div class="col s12">
    <div class="card-panel">

        <h5>Dados Veículo</h5>

        <div class="row">

            <div class="input-field col s12 m2">

                <input
                    id="numberdut"
                    name="numberdut"
                    type="text"
                    value="{{ $getValue('numberdut') }}"
                    required
                >

                <label class="active" for="numberdut">
                    Número DUT *
                </label>

            </div>


            <div class="input-field col s12 m2">

                <input
                    id="renavan"
                    name="renavan"
                    type="text"
                    value="{{ $getValue('renavan') }}"
                    required
                >

                <label class="active" for="renavan">
                    Renavam *
                </label>

            </div>


            <div class="input-field col s12 m5">

                <input
                    id="namedut"
                    name="namedut"
                    type="text"
                    value="{{ $getValue('namedut') }}"
                    required
                >

                <label class="active" for="namedut">
                    Nome DUT *
                </label>

            </div>


            <div class="input-field col s12 m3">

                <input
                    id="cpfcnpjdut"
                    name="cpfcnpjdut"
                    type="text"
                    value="{{ $getValue('cpfcnpjdut') }}"
                >

                <label class="active" for="cpfcnpjdut">
                    CPF/CNPJ DUT
                </label>

            </div>

        </div>


        <div class="row">

            <div class="input-field col s12 m3">

                <input
                    id="board"
                    name="board"
                    type="text"
                    value="{{ $getValue('board') }}"
                    required
                    {{ $editing ? 'readonly' : '' }}
                >

                <label class="active" for="board">
                    Placa *
                </label>

            </div>


            <div class="input-field col s12 m3">

                <input
                    id="frame"
                    name="frame"
                    type="text"
                    value="{{ $getValue('frame') }}"
                    required
                >

                <label class="active" for="frame">
                    Chassi *
                </label>

            </div>


            <div class="input-field col s12 m3">

                <select
                    id="idbrandvehicle"
                    required
                >

                    <option value="" disabled>
                        Selecione a marca
                    </option>

                    @foreach($brands ?? [] as $brand)

                        <option
                            value="{{ $brand->idMarcaVeiculo }}"
                            @selected(
                                (string) (
                                    data_get($vehicle ?? [], 'idbrandvehicle')
                                    ?? data_get($vehicle ?? [], 'idMarcaVeiculo')
                                )
                                === (string) $brand->idMarcaVeiculo
                            )
                        >
                            {{ $brand->Descricao }}
                        </option>

                    @endforeach

                </select>

                <label>Marca *</label>

            </div>


            <div class="input-field col s12 m3">

                <select
                    name="idmodelvehicle"
                    id="idmodelvehicle"
                    required
                >

                    <option value="" disabled>
                        Selecione o modelo
                    </option>

                    @foreach($models ?? [] as $model)

                        <option
                            value="{{ $model->idModeloVeiculo }}"
                            data-brand="{{ $model->idMarcaVeiculo }}"
                            @selected(
                                (string) $getValue('idmodelvehicle')
                                === (string) $model->idModeloVeiculo
                            )
                        >
                            {{ $model->Descricao }}
                        </option>

                    @endforeach

                </select>

                <label>Modelo *</label>

            </div>

        </div>


        <div class="row">

            <div class="input-field col s12 m4">

                <select
                    name="fuel"
                    id="fuel"
                    required
                    {{ $editing && $fuel === '6' ? 'disabled' : '' }}
                >

                    <option value="" disabled>
                        Selecione
                    </option>

                    <option value="1" @selected($fuel === '1')>
                        Álcool
                    </option>

                    <option value="2" @selected($fuel === '2')>
                        Diesel
                    </option>

                    <option value="3" @selected($fuel === '3')>
                        Gasolina
                    </option>

                    <option value="4" @selected($fuel === '4')>
                        Gás
                    </option>

                    <option value="5" @selected($fuel === '5')>
                        Elétrico
                    </option>

                    <option value="6" @selected($fuel === '6')>
                        Sem Motor
                    </option>

                </select>

                @if($editing && $fuel === '6')
                    <input
                        type="hidden"
                        name="fuel"
                        value="6"
                    >
                @endif

                <label>Combustível *</label>

            </div>


            <div class="input-field col s12 m2">

                <input
                    id="manufactureyear"
                    name="manufactureyear"
                    type="number"
                    value="{{ $getValue('manufactureyear') }}"
                    required
                >

                <label class="active" for="manufactureyear">
                    Ano fabricação *
                </label>

            </div>


            <div class="input-field col s12 m2">

                <input
                    id="modelyear"
                    name="modelyear"
                    type="number"
                    value="{{ $getValue('modelyear') }}"
                    required
                >

                <label class="active" for="modelyear">
                    Ano modelo *
                </label>

            </div>


            <div class="input-field col s12 m4">

                <select
                    name="categoryboard"
                    id="categoryboard"
                    required
                >

                    <option value="">
                        Selecione sua opção
                    </option>

                    <option
                        value="1"
                        @selected(
                            (string) $getValue('categoryboard') === '1'
                        )
                    >
                        Aluguel
                    </option>

                    <option
                        value="2"
                        @selected(
                            (string) $getValue('categoryboard') === '2'
                        )
                    >
                        Própria
                    </option>

                </select>

                <label>Categoria placa *</label>

            </div>

        </div>


        <div class="row">

            <div class="input-field col s12 m4">

                <select
                    name="color"
                    id="color"
                    required
                >

                    <option value="">
                        Selecione sua opção
                    </option>

                    @foreach($colors as $id => $description)

                        <option
                            value="{{ $id }}"
                            @selected(
                                (string) $getValue('color')
                                === (string) $id
                            )
                        >
                            {{ $description }}
                        </option>

                    @endforeach

                </select>

                <label>Cor *</label>

            </div>

            <div class="input-field col s12 m3">

                <select
                    id="idstate"
                >

                    <option value="">
                        Selecione o estado
                    </option>

                    @foreach($states ?? [] as $state)

                        <option
                            value="{{ $state->idEstado }}"
                            @selected(
                                (string) (
                                    data_get($vehicle ?? [], 'idstate')
                                    ?? data_get($vehicle ?? [], 'idEstado')
                                )
                                === (string) $state->idEstado
                            )
                        >
                            {{ $state->nome }} - {{ $state->uf }}
                        </option>

                    @endforeach

                </select>

                <label>Estado</label>

            </div>


            <div class="input-field col s12 m5">

                <select
                    name="idcity"
                    id="idcity"
                    required
                >

                    <option value="">
                        Selecione a cidade
                    </option>

                    @foreach($cities ?? [] as $city)

                        <option
                            value="{{ $city->idCidade }}"
                            data-state="{{ $city->idEstado }}"
                            @selected(
                                (string) $getValue('idcity')
                                === (string) $city->idCidade
                            )
                        >
                            {{ $city->nome }}
                        </option>

                    @endforeach

                </select>

                <label>Cidade *</label>

            </div>

        </div>


        <div class="row">

            <div class="input-field col s12 m4">

                <input
                    id="value"
                    name="value"
                    type="number"
                    step="0.01"
                    value="{{ $getValue('value') }}"
                >

                <label class="active" for="value">
                    Valor R$
                </label>

            </div>


            <div class="input-field col s12 m8">

                <select
                    name="idtypevehicle"
                    id="idtypevehicle"
                    required
                >

                    <option value="" disabled>
                        Selecione o tipo de veículo
                    </option>

                    @foreach($vehicleTypes ?? [] as $type)

                        <option
                            value="{{ $type->idTipoVeiculo }}"
                            @selected(
                                (string) $getValue('idtypevehicle')
                                === (string) $type->idTipoVeiculo
                            )
                        >
                            {{ $type->Descricao }}
                        </option>

                    @endforeach

                </select>

                <label>Tipo veículo *</label>

            </div>

        </div>


        <div id="motor-fields">

            <div class="row">

                <div class="input-field col s12 m6">

                    <input
                        id="numbermotor"
                        name="numbermotor"
                        type="text"
                        value="{{ $getValue('numbermotor') }}"
                    >

                    <label class="active" for="numbermotor">
                        Número motor
                    </label>

                </div>


                <div class="input-field col s12 m6">

                    <input
                        id="brandbody"
                        name="brandbody"
                        type="text"
                        value="{{ $getValue('brandbody') }}"
                    >

                    <label class="active" for="brandbody">
                        Marca carroceria
                    </label>

                </div>

            </div>

        </div>


        <div class="row">

            <div class="input-field col s12 m3">

                <input
                    id="adhesivenumber"
                    name="adhesivenumber"
                    type="number"
                    value="{{ $getValue('adhesivenumber') }}"
                >

                <label class="active" for="adhesivenumber">
                    Número adesivo
                </label>

            </div>


            <div class="input-field col s12 m3">

                <input
                    id="numberbody"
                    name="numberbody"
                    type="text"
                    value="{{ $getValue('numberbody') }}"
                >

                <label class="active" for="numberbody">
                    Número carroceria
                </label>

            </div>


            <div class="input-field col s12 m6">

                <select
                    name="typebody"
                    id="typebody"
                >

                    <option value="">
                        Selecione a opção
                    </option>

                    @foreach($bodyTypes as $id => $description)

                        <option
                            value="{{ $id }}"
                            @selected(
                                (string) $getValue('typebody')
                                === (string) $id
                            )
                        >
                            {{ $description }}
                        </option>

                    @endforeach

                </select>

                <label>Tipo carroceria</label>

            </div>

        </div>


        <div id="motor-details">

            <div class="row">

                <div class="input-field col s12 m4">

                    <select
                        name="typeexchange"
                        id="typeexchange"
                    >

                        <option value="">
                            Selecione a opção
                        </option>

                        @foreach($exchangeTypes as $id => $description)

                            <option
                                value="{{ $id }}"
                                @selected(
                                    (string) $getValue('typeexchange')
                                    === (string) $id
                                )
                            >
                                {{ $description }}
                            </option>

                        @endforeach

                    </select>

                    <label>Tipo de câmbio</label>

                </div>


                <div class="input-field col s12 m4">

                    <input
                        id="numberexchange"
                        name="numberexchange"
                        type="text"
                        value="{{ $getValue('numberexchange') }}"
                    >

                    <label class="active" for="numberexchange">
                        Número câmbio
                    </label>

                </div>


                <div class="input-field col s12 m4">

                    <input
                        id="qtygear"
                        name="qtygear"
                        type="number"
                        value="{{ $getValue('qtygear') }}"
                    >

                    <label class="active" for="qtygear">
                        Quantidade de marchas
                    </label>

                </div>

            </div>


            <div class="row">

                <div class="input-field col s12 m4">

                    <input
                        id="differentialnumber"
                        name="differentialnumber"
                        type="text"
                        value="{{ $getValue('differentialnumber') }}"
                    >

                    <label class="active" for="differentialnumber">
                        Número diferencial
                    </label>

                </div>


                <div class="input-field col s12 m4">

                    <input
                        id="injectionpump"
                        name="injectionpump"
                        type="text"
                        value="{{ $getValue('injectionpump') }}"
                    >

                    <label class="active" for="injectionpump">
                        Número bomba injetora
                    </label>

                </div>


                <div class="input-field col s12 m4">

                    <input
                        id="cylinders"
                        name="cylinders"
                        type="number"
                        value="{{ $getValue('cylinders') }}"
                    >

                    <label class="active" for="cylinders">
                        Cilindros
                    </label>

                </div>

            </div>

        </div>


        {{-- FLAGS --}}
        <div class="row">

            <div class="col s12 m4">

                <p>
                    <label>

                        <input
                            type="hidden"
                            name="transformedvehicle"
                            value="0"
                        >

                        <input
                            type="checkbox"
                            class="filled-in"
                            name="transformedvehicle"
                            value="1"
                            @checked(
                                $getBool('transformedvehicle')
                            )
                        >

                        <span>
                            Veículo transformado
                        </span>

                    </label>
                </p>

            </div>


            <div class="col s12 m4 motor-only">

                <p>
                    <label>

                        <input
                            type="hidden"
                            name="markedcabin"
                            value="0"
                        >

                        <input
                            type="checkbox"
                            class="filled-in"
                            name="markedcabin"
                            value="1"
                            @checked(
                                $getBool('markedcabin')
                            )
                        >

                        <span>
                            Veículo com cabine marcada
                        </span>

                    </label>
                </p>

            </div>


            <div class="col s12 m4">

                <p>
                    <label>

                        <input
                            type="hidden"
                            name="tracking"
                            value="0"
                        >

                        <input
                            type="checkbox"
                            class="filled-in"
                            name="tracking"
                            value="1"
                            @checked(
                                $getBool('tracking')
                            )
                        >

                        <span>
                            Veículo com rastreamento?
                        </span>

                    </label>
                </p>

            </div>


            <div class="col s12 m4">

                <p>
                    <label>

                        <input
                            type="hidden"
                            name="cover"
                            value="0"
                        >

                        <input
                            type="checkbox"
                            class="filled-in"
                            name="cover"
                            value="1"
                            @checked(
                                $getBool('cover', true)
                            )
                        >

                        <span>
                            Veículo com cobertura?
                        </span>

                    </label>
                </p>

            </div>


            <div class="col s12 m4 motor-only">

                <p>
                    <label>

                        <input
                            type="hidden"
                            name="vehiclewithblocker"
                            value="0"
                        >

                        <input
                            type="checkbox"
                            class="filled-in"
                            name="vehiclewithblocker"
                            value="1"
                            @checked(
                                $getBool('vehiclewithblocker')
                            )
                        >

                        <span>
                            Veículo com bloqueador?
                        </span>

                    </label>
                </p>

            </div>

        </div>


        <div class="row">

            <div class="input-field col s12">

                <textarea
                    id="obsvehicle"
                    name="obsvehicle"
                    class="materialize-textarea"
                >{{ $getValue('obsvehicle') }}</textarea>

                <label class="active" for="obsvehicle">
                    Observações
                </label>

            </div>

        </div>


        <div class="row">

            <div
                id="monthly-wrapper"
                class="input-field col s12 m12"
            >

                <input
                    id="monthlypayment"
                    name="monthlypayment"
                    type="number"
                    step="0.01"
                    value="{{ $getValue('monthlypayment') }}"
                >

                <label class="active" for="monthlypayment">
                    Mensalidade R$
                </label>

            </div>


            <div
                id="quota-wrapper"
                class="input-field col s12 m4"
                style="display:none;"
            >

                <input
                    id="quota"
                    name="quota"
                    type="number"
                    value="{{ $getValue('quota') }}"
                >

                <label class="active" for="quota">
                    Quota
                </label>

            </div>

        </div>

    </div>
</div>


{{-- VEÍCULOS ANEXOS --}}
<!-- <div
    id="annex-section"
    class="col s12"
>

    <div class="card-panel">

        <h5>Veículos anexos</h5>

        <div class="row">

            <div class="col s12">

                @forelse(
                    $availableAnnexVehicles ?? []
                    as $annexIndex => $annex
                )

                    @php
                        $checked = in_array(
                            (int) $annex->idvehicle,
                            $selectedAnnex,
                            true
                        );
                    @endphp

                    <p>

                        <label>

                            <input
                                type="checkbox"
                                class="filled-in annex-checkbox"
                                value="{{ $annex->idvehicle }}"
                                @checked($checked)
                            >

                            <span>
                                {{ strtoupper($annex->board ?? '') }}

                                @if($annex->descriptiontypevehicle)
                                    -
                                    {{ $annex->descriptiontypevehicle }}
                                @endif
                            </span>

                        </label>

                    </p>

                @empty

                    <p class="grey-text">
                        Nenhum veículo disponível para vínculo.
                    </p>

                @endforelse

            </div>

        </div>


        {{-- É AQUI QUE O JAVASCRIPT GERA:
             annex[0][idvehicle]
             annex[1][idvehicle]
             ...
        --}}
        <div id="annex-hidden-fields"></div>

    </div>

</div> -->


<script>
document.addEventListener(
    'DOMContentLoaded',
    function () {

        if (window.M) {
            M.FormSelect.init(
                document.querySelectorAll(
                    'select'
                )
            );
        }


        /*
         * COMBUSTÍVEL
         */
        const fuel =
            document.getElementById('fuel');

        const value =
            document.getElementById('value');

        const annexSection =
            document.getElementById(
                'annex-section'
            );

        const motorFields =
            document.getElementById(
                'motor-fields'
            );

        const motorDetails =
            document.getElementById(
                'motor-details'
            );

        const quotaWrapper =
            document.getElementById(
                'quota-wrapper'
            );

        const monthlyWrapper =
            document.getElementById(
                'monthly-wrapper'
            );


        function updateFuelFields() {

            const noMotor =
                fuel?.value === '6';

            if (value) {
                value.readOnly = !noMotor;
            }

            if (annexSection) {
                annexSection.style.display =
                    noMotor
                        ? 'none'
                        : 'block';
            }

            if (motorFields) {
                motorFields.style.display =
                    noMotor
                        ? 'none'
                        : 'block';
            }

            if (motorDetails) {
                motorDetails.style.display =
                    noMotor
                        ? 'none'
                        : 'block';
            }

            document
                .querySelectorAll(
                    '.motor-only'
                )
                .forEach(function (element) {

                    element.style.display =
                        noMotor
                            ? 'none'
                            : 'block';

                });


            if (quotaWrapper) {
                quotaWrapper.style.display =
                    noMotor
                        ? 'block'
                        : 'none';
            }

            if (monthlyWrapper) {

                monthlyWrapper.className =
                    noMotor
                        ? 'input-field col s12 m8'
                        : 'input-field col s12 m12';

            }

        }


        fuel?.addEventListener(
            'change',
            updateFuelFields
        );

        updateFuelFields();


        /*
         * MARCA -> MODELO
         */
        const brand =
            document.getElementById(
                'idbrandvehicle'
            );

        const model =
            document.getElementById(
                'idmodelvehicle'
            );


        function filterModels() {

            if (!brand || !model) {
                return;
            }

            const brandId =
                brand.value;


            Array
                .from(model.options)
                .forEach(function (option) {

                    if (!option.value) {
                        return;
                    }

                    option.hidden =
                        option.dataset.brand
                        && option.dataset.brand
                            !== brandId;

                });


            if (window.M) {
                M.FormSelect.init(model);
            }

        }


        brand?.addEventListener(
            'change',
            function () {

                model.value = '';

                filterModels();

            }
        );

        filterModels();


        /*
         * ESTADO -> CIDADE
         */
        const state =
            document.getElementById(
                'idstate'
            );

        const city =
            document.getElementById(
                'idcity'
            );


        function filterCities() {

            if (!state || !city) {
                return;
            }

            const stateId =
                state.value;


            Array
                .from(city.options)
                .forEach(function (option) {

                    if (!option.value) {
                        return;
                    }

                    option.hidden =
                        option.dataset.state
                        && option.dataset.state
                            !== stateId;

                });


            if (window.M) {
                M.FormSelect.init(city);
            }

        }


        state?.addEventListener(
            'change',
            function () {

                city.value = '';

                filterCities();

            }
        );

        filterCities();


        /*
         * VEÍCULOS ANEXOS
         *
         * Seu Controller espera:
         *
         * annex[0][idvehicle]
         * annex[1][idvehicle]
         */
        const annexContainer =
            document.getElementById(
                'annex-hidden-fields'
            );


        function rebuildAnnexFields() {

            if (!annexContainer) {
                return;
            }

            annexContainer.innerHTML = '';


            const checked =
                document.querySelectorAll(
                    '.annex-checkbox:checked'
                );


            checked.forEach(
                function (checkbox, index) {

                    const input =
                        document.createElement(
                            'input'
                        );

                    input.type =
                        'hidden';

                    input.name =
                        'annex['
                        + index
                        + '][idvehicle]';

                    input.value =
                        checkbox.value;

                    annexContainer
                        .appendChild(input);

                }
            );

        }


        document
            .querySelectorAll(
                '.annex-checkbox'
            )
            .forEach(function (checkbox) {

                checkbox.addEventListener(
                    'change',
                    rebuildAnnexFields
                );

            });


        rebuildAnnexFields();

    }
);
</script>