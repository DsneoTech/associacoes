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

    $isAproctec = strtolower(
        (string) config('app.association_name')
    ) === 'aproctec';

    /*
     * Anexos já selecionados:
     * - após erro de validação: os enviados no formulário;
     * - na edição: os anexos ativos do veículo (sistema antigo).
     */
    $annexLookup = collect($availableAnnexVehicles ?? [])
        ->concat(data_get($vehicle ?? [], 'annex', []))
        ->keyBy(fn ($item) => (int) data_get($item, 'idvehicle'));

    $initialAnnex = collect(
        old('annex') !== null
            ? old('annex', [])
            : collect(data_get($vehicle ?? [], 'annex', []))
                ->filter(fn ($item) => (int) data_get($item, 'status', 1) === 1)
                ->all()
    )
    ->map(function ($item) use ($annexLookup) {
        $id = (int) data_get($item, 'idvehicle');
        $info = $annexLookup->get($id);

        return [
            'id' => (string) $id,
            'board' => strtoupper((string) data_get($info, 'board', '')),
            'type' => (string) data_get($info, 'descriptiontypevehicle', ''),
        ];
    })
    ->filter(fn ($item) => $item['id'] !== '0')
    ->values();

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

    $fipe = data_get($vehicle ?? [], 'fipe');

    $fipeCodeValue = old(
        'fipe.fipe_codigo',
        data_get($fipe, 'CodigoFipe', '')
    );

    $fipeYearValue = old(
        'fipe.year_model',
        old(
            'fipe.yearModel',
            data_get($fipe, 'YearModel', '')
        )
    );

    $fipeYearDescription = data_get(
        $fipe,
        'AnoModelo',
        $fipeYearValue
    );

    $fipeAdditionalValue = old(
        'fipe.additional',
        data_get($fipe, 'Adicional', 0)
    );

    /*
     * Sistema antigo: a quota exibida/enviada na FIPE é a do
     * veículo (tb_Veiculo.Quota). tb_Fipe.Quota não era gravada
     * e fica vazia nos registros antigos.
     */
    $fipeQuotaValue = old(
        'result.quota',
        data_get($vehicle ?? [], 'quota')
            ?? data_get($fipe, 'Quota', 0)
    );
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

                {{-- Sistema antigo: editável e obrigatório só para "Sem Motor" (ver updateFuelFields) --}}
                <input
                    id="value"
                    name="value"
                    type="number"
                    step="0.01"
                    min="0"
                    value="{{ $getValue('value') }}"
                >

                <label class="active" for="value">
                    Valor R$ <span id="value-required-mark">*</span>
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
                    min="0"
                    value="{{ $getValue('monthlypayment') }}"
                    required
                >

                <label class="active" for="monthlypayment">
                    Mensalidade R$ *
                </label>

            </div>


            <div
                id="quota-wrapper"
                class="input-field col s12 m4"
                style="display:none;"
            >

                {{-- Calculada pelo sistema a partir do valor (somente leitura) --}}
                <input
                    id="quota"
                    type="number"
                    value="{{ $getValue('quota') }}"
                    readonly
                >

                <label class="active" for="quota">
                    Quota
                </label>

            </div>

        </div>

        @if($isAproctec)

            <div class="row">

                <div class="input-field col s12 m4">

                    <input
                        id="admintax"
                        name="admintax"
                        type="number"
                        step="0.01"
                        min="0"
                        value="{{ $getValue('admintax') }}"
                    >

                    <label class="active" for="admintax">
                        Taxa administrativa R$
                    </label>

                </div>

            </div>

        @endif

    </div>
</div>


<div
    id="fipe-section"
    class="col s12"
    style="display:none;"
>
    <div class="card-panel">

        <h5>Cálculo Quota</h5>

        <div class="row">

            {{-- CÓDIGO FIPE --}}
            <div class="input-field col s12 m3">

                <input
                    type="text"
                    id="fipe-code"
                    name="fipe[fipe_codigo]"
                    value="{{ $fipeCodeValue }}"
                    autocomplete="off"
                >

                <label
                    for="fipe-code"
                    class="active"
                >
                    Código FIPE *
                </label>

            </div>


            {{-- ANO MODELO --}}
            <div class="input-field col s12 m3">

                <select
                    id="fipe-year"
                    name="fipe[year_model]"
                    {{ $fipeCodeValue ? '' : 'disabled' }}
                >

                    @if($fipeYearValue)

                        <option
                            value="{{ $fipeYearValue }}"
                            selected
                        >
                            {{ $fipeYearDescription }}
                        </option>

                    @else

                        <option value="">
                            Informe primeiro o código FIPE
                        </option>

                    @endif

                </select>

                <label for="fipe-year">
                    Ano modelo *
                </label>

            </div>


            {{-- VALOR ADICIONAL --}}
            <div class="input-field col s12 m3">

                <input
                    type="number"
                    step="0.01"
                    min="0"
                    id="fipe-additional"
                    name="fipe[additional]"
                    value="{{ $fipeAdditionalValue }}"
                >

                <label
                    for="fipe-additional"
                    class="active"
                >
                    Valor adicional R$
                </label>

            </div>


            <div
                class="col s12 m3"
                style="
                    display:flex;
                    align-items:center;
                    min-height:70px;
                "
            >

                <button
                    type="button"
                    id="btn-calculate-fipe"
                    class="btn waves-effect waves-light orange"
                    {{ $fipeYearValue ? '' : 'disabled' }}
                >
                    Calcular
                </button>

            </div>

        </div>


        {{-- CARREGANDO --}}
        <div
            id="fipe-loading"
            style="display:none;"
        >
            <div class="progress">
                <div class="indeterminate"></div>
            </div>

            <p class="center">
                Consultando FIPE...
            </p>
        </div>


        {{-- ERRO --}}
        <div
            id="fipe-error"
            class="card-panel red lighten-4 red-text text-darken-4"
            style="display:none;"
        ></div>


        {{-- RESULTADO --}}
        <div
            id="fipe-result-wrapper"
            style="{{ $fipe ? '' : 'display:none;' }}"
        >

            <table class="centered responsive-table striped">

                <thead>
                    <tr>
                        <th>Código FIPE</th>
                        <th>Marca</th>
                        <th>Modelo</th>
                        <th>Preço</th>
                        <th>Valor 90%</th>
                        <th>Valor adicional</th>
                        <th>Quota</th>
                        <th>Referência</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>

                        <td id="result-fipe-code">
                            {{ data_get($fipe, 'CodigoFipe', '') }}
                        </td>

                        <td id="result-fipe-brand">
                            {{ data_get($fipe, 'Marca', '') }}
                        </td>

                        <td id="result-fipe-model">
                            {{ data_get($fipe, 'Name', '') }}
                        </td>

                        <td id="result-fipe-price">
                            @if(data_get($fipe, 'Preco') !== null)
                                R$ {{ number_format((float) data_get($fipe, 'Preco'), 2, ',', '.') }}
                            @endif
                        </td>

                        <td id="result-fipe-90">
                            @if(data_get($fipe, 'PrecoNoventa') !== null)
                                R$ {{ number_format((float) data_get($fipe, 'PrecoNoventa'), 2, ',', '.') }}
                            @endif
                        </td>

                        <td id="result-fipe-additional">
                            @if(data_get($fipe, 'Adicional') !== null)
                                R$ {{ number_format((float) data_get($fipe, 'Adicional'), 2, ',', '.') }}
                            @endif
                        </td>

                        <td id="result-fipe-quota">
                            {{ $fipeQuotaValue }}
                        </td>

                        <td id="result-fipe-reference">
                            {{ data_get($fipe, 'Referencia', '') }}
                        </td>

                    </tr>
                </tbody>

            </table>

        </div>


        {{-- CAMPOS OCULTOS DO RESULTADO --}}
        <div id="fipe-hidden-result">

            @if($fipe)

                <input
                    type="hidden"
                    name="result[fipe_codigo]"
                    value="{{ data_get($fipe, 'CodigoFipe', '') }}"
                >

                <input
                    type="hidden"
                    name="result[marca]"
                    value="{{ data_get($fipe, 'Marca', '') }}"
                >

                <input
                    type="hidden"
                    name="result[name]"
                    value="{{ data_get($fipe, 'Name', '') }}"
                >

                <input
                    type="hidden"
                    name="result[preco]"
                    value="{{ data_get($fipe, 'Preco', 0) }}"
                >

                <input
                    type="hidden"
                    name="result[preco_noventa]"
                    value="{{ data_get($fipe, 'PrecoNoventa', 0) }}"
                >

                <input
                    type="hidden"
                    name="result[additional]"
                    value="{{ data_get($fipe, 'Adicional', 0) }}"
                >

                <input
                    type="hidden"
                    name="result[quota]"
                    value="{{ $fipeQuotaValue }}"
                >

                <input
                    type="hidden"
                    name="result[referencia]"
                    value="{{ data_get($fipe, 'Referencia', '') }}"
                >

                <input
                    type="hidden"
                    name="result[ano_modelo]"
                    value="{{ data_get($fipe, 'AnoModelo', '') }}"
                >

            @endif

        </div>

    </div>
</div>


{{-- Sistema antigo: anexos no cadastro e na edição (veículos com motor) --}}
    <div
        id="annex-section"
        class="col s12"
        style="display:none;"
    >
        <div class="card-panel">

            <div
                style="
                    display:flex;
                    justify-content:space-between;
                    align-items:center;
                "
            >
                <h5>Anexos veículos</h5>

                <button
                    type="button"
                    class="btn-floating green modal-trigger"
                    data-target="annex-select-modal"
                    title="Adicionar veículo"
                >
                    <i class="material-icons">add</i>
                </button>
            </div>


            {{-- LISTA DOS VEÍCULOS SELECIONADOS --}}
            <div id="selected-annex-list">

                <p
                    id="annex-empty-message"
                    class="center grey-text"
                >
                    Nenhum registro encontrado.
                </p>

            </div>


            {{-- CAMPOS ENVIADOS PARA O BACK --}}
            <div id="annex-hidden-fields"></div>

        </div>
    </div>



    {{-- MODAL DE SELEÇÃO --}}
    <div
        id="annex-select-modal"
        class="modal"
        style="max-height: 80%;"
    >

        <div
            class="modal-content"
            style="
                padding-bottom: 0;
            "
        >

            <div
                style="
                    display:flex;
                    justify-content:space-between;
                    align-items:center;
                    margin-bottom:15px;
                "
            >
                <h4 style="margin:0;">
                    Anexos veículos
                </h4>

                <button
                    type="button"
                    class="modal-close btn-flat"
                    title="Fechar"
                >
                    <i class="material-icons">
                        close
                    </i>
                </button>
            </div>


            <div class="input-field">

                <input
                    id="annex-search"
                    type="text"
                    placeholder="Pesquisar pela placa"
                >

                <label
                    for="annex-search"
                    class="active"
                >
                    Placa
                </label>

            </div>


            <div
                id="annex-search-results"
                style="
                    max-height: 350px;
                    overflow-y: auto;
                    border-top: 1px solid #eee;
                "
            >

                @forelse($availableAnnexVehicles ?? [] as $annex)

                    <div
                        class="annex-result-item"
                        data-id="{{ $annex->idvehicle }}"
                        data-board="{{ strtoupper($annex->board ?? '') }}"
                        data-type="{{ $annex->descriptiontypevehicle ?? '' }}"
                        style="
                            padding:12px;
                            border-bottom:1px solid #eee;
                            cursor:pointer;
                        "
                    >

                        <strong>
                            {{ strtoupper($annex->board ?? '') }}
                        </strong>

                        @if($annex->descriptiontypevehicle)
                            <br>

                            <small>
                                {{ $annex->descriptiontypevehicle }}
                            </small>
                        @endif

                    </div>

                @empty

                    <p class="center grey-text">
                        Nenhum registro encontrado.
                    </p>

                @endforelse

            </div>

        </div>


        <div
            class="modal-footer"
            style="
                position: sticky;
                bottom: 0;
                background: white;
                border-top: 1px solid #eee;
                z-index: 2;
            "
        >
            <button
                type="button"
                class="modal-close btn-flat"
            >
                Fechar
            </button>
        </div>

    </div>

<script>
document.addEventListener(
    'DOMContentLoaded',
    function () {

        /*
         * MATERIALIZE
         */
        if (window.M) {

            M.FormSelect.init(
                document.querySelectorAll('select')
            );

            M.Modal.init(
                document.querySelectorAll('.modal')
            );
        }


        /*
         * =========================================================
         * FIPE
         * =========================================================
         */

        const calculateFipeButton =
            document.getElementById(
                'btn-calculate-fipe'
            );

        const fipeCode =
            document.getElementById(
                'fipe-code'
            );

        const fipeYear =
            document.getElementById(
                'fipe-year'
            );

        const fipeAdditional =
            document.getElementById(
                'fipe-additional'
            );

        const fipeLoading =
            document.getElementById(
                'fipe-loading'
            );

        const fipeError =
            document.getElementById(
                'fipe-error'
            );

        const fipeResultWrapper =
            document.getElementById(
                'fipe-result-wrapper'
            );

        const fipeHiddenResult =
            document.getElementById(
                'fipe-hidden-result'
            );


        /*
         * MOSTRA ERRO FIPE
         */
        function showFipeError(message) {

            if (!fipeError) {
                return;
            }

            fipeError.textContent =
                message;

            fipeError.style.display =
                'block';
        }


        /*
         * LIMPA ERRO FIPE
         */
        function clearFipeError() {

            if (!fipeError) {
                return;
            }

            fipeError.textContent =
                '';

            fipeError.style.display =
                'none';
        }


        /*
         * REINICIALIZA SELECT MATERIALIZE
         */
        function refreshSelect(select) {

            if (
                !select
                || !window.M
            ) {
                return;
            }

            const instance =
                M.FormSelect.getInstance(
                    select
                );

            if (instance) {
                instance.destroy();
            }

            M.FormSelect.init(
                select
            );
        }


        /*
         * LIMPA ANOS FIPE
         */
        function resetFipeYears() {

            if (!fipeYear) {
                return;
            }

            fipeYear.innerHTML = `
                <option value="">
                    Informe primeiro o código FIPE
                </option>
            `;

            fipeYear.disabled =
                true;

            if (calculateFipeButton) {
                calculateFipeButton.disabled =
                    true;
            }

            refreshSelect(
                fipeYear
            );
        }


        /*
         * CARREGA ANOS DISPONÍVEIS
         */
        async function loadFipeYears() {

            if (
                !fipeCode
                || !fipeYear
            ) {
                return;
            }

            const code =
                fipeCode.value
                    .trim();

            const idTypeVehicle =
                document
                    .getElementById(
                        'idtypevehicle'
                    )
                    ?.value;


            clearFipeError();


            if (!code) {

                resetFipeYears();

                return;
            }


            if (!idTypeVehicle) {

                resetFipeYears();

                showFipeError(
                    'Selecione primeiro o tipo do veículo.'
                );

                return;
            }


            fipeYear.disabled =
                true;

            fipeYear.innerHTML = `
                <option value="">
                    Carregando anos...
                </option>
            `;

            if (calculateFipeButton) {
                calculateFipeButton.disabled =
                    true;
            }

            refreshSelect(
                fipeYear
            );


            try {

                const url =
                    new URL(
                        '{{ route('vehicle.fipe.years') }}',
                        window.location.origin
                    );


                url.searchParams.set(
                    'code',
                    code
                );

                url.searchParams.set(
                    'idtypevehicle',
                    idTypeVehicle
                );


                const response =
                    await fetch(
                        url.toString(),
                        {
                            method: 'GET',

                            headers: {
                                'Accept':
                                    'application/json'
                            }
                        }
                    );


                const data =
                    await response.json();


                if (!response.ok) {

                    throw new Error(
                        data.message
                        || 'Erro ao buscar anos FIPE.'
                    );
                }


                /*
                 * Aceita tanto:
                 *
                 * [
                 *   { code: "2025-1", name: "2025 Gasolina" }
                 * ]
                 *
                 * quanto:
                 *
                 * {
                 *   years: [...]
                 * }
                 */
                const years =
                    Array.isArray(data)
                        ? data
                        : (
                            data.years
                            ?? data.data
                            ?? []
                        );


                fipeYear.innerHTML = `
                    <option value="">
                        Escolher opção
                    </option>
                `;


                if (
                    !Array.isArray(years)
                    || years.length === 0
                ) {

                    fipeYear.innerHTML = `
                        <option value="">
                            Nenhum ano encontrado
                        </option>
                    `;

                    fipeYear.disabled =
                        true;

                    refreshSelect(
                        fipeYear
                    );

                    showFipeError(
                        'Nenhum ano encontrado para este código FIPE.'
                    );

                    return;
                }


                years.forEach(
                    function (year) {

                        const option =
                            document.createElement(
                                'option'
                            );


                        option.value =
                            year.code
                            ?? year.yearId
                            ?? year.id
                            ?? year.value
                            ?? '';


                        option.textContent =
                            year.name
                            ?? year.year
                            ?? year.label
                            ?? option.value;


                        fipeYear.appendChild(
                            option
                        );
                    }
                );


                fipeYear.disabled =
                    false;


                refreshSelect(
                    fipeYear
                );


            } catch (error) {

                fipeYear.innerHTML = `
                    <option value="">
                        Nenhum ano encontrado
                    </option>
                `;

                fipeYear.disabled =
                    true;


                if (calculateFipeButton) {
                    calculateFipeButton.disabled =
                        true;
                }


                refreshSelect(
                    fipeYear
                );


                showFipeError(
                    error.message
                    || 'Erro ao buscar anos FIPE.'
                );
            }
        }


        /*
         * AO SAIR DO CÓDIGO FIPE
         */
        fipeCode?.addEventListener(
            'blur',
            loadFipeYears
        );


        /*
         * SE ALTERAR O CÓDIGO,
         * LIMPA O ANO ANTERIOR
         */
        fipeCode?.addEventListener(
            'input',
            function () {

                resetFipeYears();

                clearFipeError();

                if (fipeResultWrapper) {
                    fipeResultWrapper.style.display =
                        'none';
                }

                if (fipeHiddenResult) {
                    fipeHiddenResult.innerHTML =
                        '';
                }
            }
        );


        /*
         * LIBERA BOTÃO APÓS ESCOLHER ANO
         */
        fipeYear?.addEventListener(
            'change',
            function () {

                if (!calculateFipeButton) {
                    return;
                }

                calculateFipeButton.disabled =
                    !this.value;
            }
        );


        /*
         * CALCULA FIPE
         */
        calculateFipeButton?.addEventListener(
            'click',
            async function () {

                if (
                    !fipeCode?.value.trim()
                    || !fipeYear?.value.trim()
                ) {

                    showFipeError(
                        'Informe o código FIPE e o ano modelo.'
                    );

                    return;
                }


                const idTypeVehicle =
                    document
                        .getElementById(
                            'idtypevehicle'
                        )
                        ?.value;


                if (!idTypeVehicle) {

                    showFipeError(
                        'Selecione o tipo do veículo.'
                    );

                    return;
                }


                clearFipeError();


                if (fipeResultWrapper) {
                    fipeResultWrapper.style.display =
                        'none';
                }


                if (fipeLoading) {
                    fipeLoading.style.display =
                        'block';
                }


                calculateFipeButton.disabled =
                    true;


                try {

                    const response =
                        await fetch(
                            '{{ route('vehicle.fipe.calculate') }}',
                            {
                                method: 'POST',

                                headers: {

                                    'Content-Type':
                                        'application/json',

                                    'Accept':
                                        'application/json',

                                    'X-CSRF-TOKEN':
                                        '{{ csrf_token() }}'
                                },

                                body: JSON.stringify({

                                    code:
                                        fipeCode.value
                                            .trim(),

                                    year:
                                        fipeYear.value,

                                    idtypevehicle:
                                        idTypeVehicle,

                                    additional:
                                        fipeAdditional?.value
                                        || 0
                                })
                            }
                        );


                    const data =
                        await response.json();


                    if (!response.ok) {

                        throw new Error(
                            data.message
                            || 'Erro ao consultar FIPE.'
                        );
                    }


                    const resultCode =
                        document.getElementById(
                            'result-fipe-code'
                        );

                    const resultBrand =
                        document.getElementById(
                            'result-fipe-brand'
                        );

                    const resultModel =
                        document.getElementById(
                            'result-fipe-model'
                        );

                    const resultPrice =
                        document.getElementById(
                            'result-fipe-price'
                        );

                    const result90 =
                        document.getElementById(
                            'result-fipe-90'
                        );

                    const resultAdditional =
                        document.getElementById(
                            'result-fipe-additional'
                        );

                    const resultQuota =
                        document.getElementById(
                            'result-fipe-quota'
                        );

                    const resultReference =
                        document.getElementById(
                            'result-fipe-reference'
                        );


                    if (resultCode) {
                        resultCode.textContent =
                            data.fipe_codigo
                            ?? '';
                    }


                    if (resultBrand) {
                        resultBrand.textContent =
                            data.marca
                            ?? '';
                    }


                    if (resultModel) {
                        resultModel.textContent =
                            data.name
                            ?? '';
                    }


                    if (resultPrice) {
                        resultPrice.textContent =
                            formatMoney(
                                data.preco
                            );
                    }


                    if (result90) {
                        result90.textContent =
                            formatMoney(
                                data.preco_noventa
                            );
                    }


                    if (resultAdditional) {
                        resultAdditional.textContent =
                            formatMoney(
                                data.additional
                            );
                    }


                    if (resultQuota) {
                        resultQuota.textContent =
                            data.quota
                            ?? '';
                    }


                    if (resultReference) {
                        resultReference.textContent =
                            data.referencia
                            ?? '';
                    }


                    /*
                     * CAMPOS QUE SERÃO ENVIADOS
                     * JUNTO COM O CADASTRO
                     */
                    if (fipeHiddenResult) {

                        fipeHiddenResult.innerHTML = `

                            <input
                                type="hidden"
                                name="result[fipe_codigo]"
                                value="${escapeHtml(
                                    data.fipe_codigo
                                    ?? ''
                                )}"
                            >

                            <input
                                type="hidden"
                                name="result[marca]"
                                value="${escapeHtml(
                                    data.marca
                                    ?? ''
                                )}"
                            >

                            <input
                                type="hidden"
                                name="result[name]"
                                value="${escapeHtml(
                                    data.name
                                    ?? ''
                                )}"
                            >

                            <input
                                type="hidden"
                                name="result[preco]"
                                value="${data.preco ?? 0}"
                            >

                            <input
                                type="hidden"
                                name="result[preco_noventa]"
                                value="${data.preco_noventa ?? 0}"
                            >

                            <input
                                type="hidden"
                                name="result[additional]"
                                value="${data.additional ?? 0}"
                            >

                            <input
                                type="hidden"
                                name="result[quota]"
                                value="${data.quota ?? 0}"
                            >

                            <input
                                type="hidden"
                                name="result[referencia]"
                                value="${escapeHtml(
                                    data.referencia
                                    ?? ''
                                )}"
                            >

                            <input
                                type="hidden"
                                name="result[ano_modelo]"
                                value="${escapeHtml(
                                    data.ano_modelo
                                    ?? ''
                                )}"
                            >
                        `;
                    }


                    if (fipeResultWrapper) {

                        fipeResultWrapper.style.display =
                            'block';
                    }


                } catch (error) {

                    showFipeError(
                        error.message
                        || 'Erro ao consultar FIPE.'
                    );

                } finally {

                    if (fipeLoading) {

                        fipeLoading.style.display =
                            'none';
                    }


                    /*
                     * Só habilita novamente se
                     * ainda existir um ano selecionado.
                     */
                    calculateFipeButton.disabled =
                        !fipeYear?.value;
                }
            }
        );


        /*
         * FORMATA DINHEIRO
         */
        function formatMoney(value) {

            return Number(
                value || 0
            ).toLocaleString(
                'pt-BR',
                {
                    style:
                        'currency',

                    currency:
                        'BRL'
                }
            );
        }


        /*
         * ESCAPA TEXTO PARA INPUT HIDDEN
         */
        function escapeHtml(value) {

            const div =
                document.createElement(
                    'div'
                );

            div.textContent =
                String(value);

            return div.innerHTML;
        }


        /*
         * =========================================================
         * COMBUSTÍVEL
         * =========================================================
         */

        const fuel =
            document.getElementById(
                'fuel'
            );

        const value =
            document.getElementById(
                'value'
            );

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

        const fipeSection =
            document.getElementById(
                'fipe-section'
            );


        function updateFuelFields() {

            const noMotor =
                fuel?.value === '6';


            /*
             * Sem motor:
             * permite informar valor manualmente.
             */
            if (value) {

                value.readOnly =
                    !noMotor;

                // Sistema antigo: valor obrigatório só para "Sem Motor"
                value.required =
                    noMotor;
            }

            const valueRequiredMark =
                document.getElementById(
                    'value-required-mark'
                );

            if (valueRequiredMark) {

                valueRequiredMark.style.display =
                    noMotor
                        ? 'inline'
                        : 'none';
            }


            /*
             * Anexos
             */
            if (annexSection) {

                annexSection.style.display =
                    noMotor
                        ? 'none'
                        : 'block';
            }


            /*
             * FIPE
             */
            if (fipeSection) {

                fipeSection.style.display =
                    noMotor
                        ? 'none'
                        : 'block';
            }


            /*
             * Campos do motor
             */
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
                .forEach(
                    function (element) {

                        element.style.display =
                            noMotor
                                ? 'none'
                                : 'block';
                    }
                );


            /*
             * QUOTA
             */
            if (quotaWrapper) {

                quotaWrapper.style.display =
                    noMotor
                        ? 'block'
                        : 'none';
            }


            /*
             * MENSALIDADE
             */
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
         * =========================================================
         * MARCA -> MODELO
         * =========================================================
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

            if (
                !brand
                || !model
            ) {
                return;
            }


            const brandId =
                brand.value;


            Array
                .from(
                    model.options
                )
                .forEach(
                    function (option) {

                        if (!option.value) {
                            return;
                        }


                        option.hidden =
                            option.dataset.brand
                            && option.dataset.brand
                                !== brandId;
                    }
                );


            refreshSelect(
                model
            );
        }


        brand?.addEventListener(
            'change',
            function () {

                model.value =
                    '';

                filterModels();
            }
        );


        filterModels();


        /*
         * =========================================================
         * ESTADO -> CIDADE
         * =========================================================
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

            if (
                !state
                || !city
            ) {
                return;
            }


            const stateId =
                state.value;


            Array
                .from(
                    city.options
                )
                .forEach(
                    function (option) {

                        if (!option.value) {
                            return;
                        }


                        option.hidden =
                            option.dataset.state
                            && option.dataset.state
                                !== stateId;
                    }
                );


            refreshSelect(
                city
            );
        }


        state?.addEventListener(
            'change',
            function () {

                city.value =
                    '';

                filterCities();
            }
        );


        filterCities();


        /*
         * =========================================================
         * VEÍCULOS ANEXOS
         * =========================================================
         */

        const selectedVehicles =
            new Map();

        const searchInput =
            document.getElementById(
                'annex-search'
            );

        const resultItems =
            document.querySelectorAll(
                '.annex-result-item'
            );

        const selectedList =
            document.getElementById(
                'selected-annex-list'
            );

        const hiddenContainer =
            document.getElementById(
                'annex-hidden-fields'
            );


        /*
         * PESQUISA POR PLACA
         */
        searchInput?.addEventListener(
            'input',
            function () {

                const search =
                    this.value
                        .toUpperCase()
                        .trim();


                resultItems.forEach(
                    function (item) {

                        const board =
                            (
                                item.dataset.board
                                ?? ''
                            ).toUpperCase();


                        item.style.display =
                            board.includes(
                                search
                            )
                                ? 'block'
                                : 'none';
                    }
                );
            }
        );


        /*
         * SELECIONAR VEÍCULO
         */
        resultItems.forEach(
            function (item) {

                item.addEventListener(
                    'click',
                    function () {

                        const id =
                            this.dataset.id;

                        const board =
                            this.dataset.board;

                        const type =
                            this.dataset.type;


                        if (!id) {
                            return;
                        }


                        if (
                            selectedVehicles.has(
                                id
                            )
                        ) {
                            return;
                        }


                        selectedVehicles.set(
                            id,
                            {
                                id:
                                    id,

                                board:
                                    board,

                                type:
                                    type
                            }
                        );


                        rebuildSelectedVehicles();


                        /*
                         * FECHA MODAL
                         */
                        if (window.M) {

                            const modalElement =
                                document.getElementById(
                                    'annex-select-modal'
                                );


                            if (modalElement) {

                                const modal =
                                    M.Modal.getInstance(
                                        modalElement
                                    );


                                modal?.close();
                            }
                        }
                    }
                );
            }
        );


        /*
         * RECRIA LISTA + INPUTS
         */
        function rebuildSelectedVehicles() {

            if (
                !selectedList
                || !hiddenContainer
            ) {
                return;
            }


            selectedList.innerHTML =
                '';

            hiddenContainer.innerHTML =
                '';


            if (
                selectedVehicles.size === 0
            ) {

                selectedList.innerHTML = `
                    <p class="center grey-text">
                        Nenhum registro encontrado.
                    </p>
                `;

                return;
            }


            let index =
                0;


            selectedVehicles.forEach(
                function (vehicle) {

                    const row =
                        document.createElement(
                            'div'
                        );


                    row.style.cssText = `
                        display:flex;
                        justify-content:space-between;
                        align-items:center;
                        padding:12px 5px;
                        border-bottom:1px solid #eee;
                    `;


                    row.innerHTML = `

                        <div>

                            <strong>
                                ${escapeHtml(
                                    vehicle.board
                                    ?? ''
                                )}
                            </strong>

                            ${
                                vehicle.type

                                    ? `
                                        <br>

                                        <small>
                                            ${escapeHtml(
                                                vehicle.type
                                            )}
                                        </small>
                                    `

                                    : ''
                            }

                        </div>


                        <button
                            type="button"
                            class="btn-flat red-text"
                            data-remove-annex="${escapeHtml(
                                vehicle.id
                            )}"
                            title="Remover"
                        >

                            <i class="material-icons">
                                delete
                            </i>

                        </button>
                    `;


                    selectedList.appendChild(
                        row
                    );


                    /*
                     * INPUT QUE O LARAVEL RECEBE:
                     *
                     * annex[0][idvehicle]
                     */
                    const hidden =
                        document.createElement(
                            'input'
                        );


                    hidden.type =
                        'hidden';


                    hidden.name =
                        `annex[${index}][idvehicle]`;


                    hidden.value =
                        vehicle.id;


                    hiddenContainer.appendChild(
                        hidden
                    );


                    index++;
                }
            );


            /*
             * REMOVER ANEXO
             */
            document
                .querySelectorAll(
                    '[data-remove-annex]'
                )
                .forEach(
                    function (button) {

                        button.addEventListener(
                            'click',
                            function () {

                                const id =
                                    this.dataset
                                        .removeAnnex;


                                selectedVehicles.delete(
                                    id
                                );


                                rebuildSelectedVehicles();
                            }
                        );
                    }
                );
        }

        /*
         * ANEXOS INICIAIS
         * (edição ou retorno com erro de validação)
         */
        const initialAnnex =
            @json($initialAnnex);

        initialAnnex.forEach(
            function (vehicle) {

                selectedVehicles.set(
                    vehicle.id,
                    vehicle
                );
            }
        );

        rebuildSelectedVehicles();


        /*
         * ESTADO INICIAL DA FIPE
         */
        if (
            fipeYear
            && !fipeYear.value
        ) {

            resetFipeYears();
        }

    }
);
</script>