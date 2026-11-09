@extends('layouts.app')

@section('content')

@php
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

    // Lista de opções: códigos numéricos; valores antigos em texto são exibidos como estão
    $option = function ($options, $value) {
        if ($value === null || $value === '') {
            return '';
        }

        return is_numeric($value)
            ? ($options[(int) $value] ?? $value)
            : $value;
    };

    $money = function ($value) {
        return $value === null || $value === ''
            ? ''
            : 'R$ ' . number_format((float) $value, 2, ',', '.');
    };

    // Sistema antigo: só o valor '1' é considerado marcado
    $flag = function ($value) {
        return (string) $value === '1';
    };

    $isActive = (int) $vehicle->status === 1;
    $isWithoutEngine = (int) $vehicle->fuel === 6;

    $isAproctec = strtolower((string) config('app.association_name')) === 'aproctec';

    $fullname = trim(
        $vehicle->firstname . ' ' . ($vehicle->lastname ?? '')
    );

    $fipe = $vehicle->fipe;

    // Sistema antigo: lista apenas anexos ativos
    $annexes = collect($vehicle->annex ?? [])
        ->filter(fn ($annex) => (int) $annex->status === 1)
        ->values();
@endphp

<div class="container">

    <h4>Visualizar veículo</h4>
    <p>Aqui você pode visualizar as informações do veículo.</p>

    @unless($isActive)
        <div class="card-panel red lighten-4 red-text text-darken-4">
            <i class="material-icons left">block</i>
            Este veículo está desativado.
        </div>
    @endunless


    {{-- ASSOCIADO / VISTORIAS --}}
    <div class="card-panel">

        <h5>Associado</h5>

        <div class="row">

            <div class="input-field col s12">

                <input
                    type="text"
                    value="{{ $fullname }}"
                    readonly
                >

                <label class="active">Associado</label>

            </div>

            @if((int) $vehicle->typeperson !== 1 && $vehicle->rs)
                <div class="input-field col s12">

                    <input
                        type="text"
                        value="{{ $vehicle->rs }}"
                        readonly
                    >

                    <label class="active">Razão Social</label>

                </div>
            @endif

        </div>

        <div class="row">

            <div class="col s12">

                <h6>Vistorias:</h6>

                @forelse($vehicle->overhaul ?? [] as $inspection)

                    <a
                        href="{{ route('overhaul.pdf', $inspection->idinspection) }}"
                        target="_blank"
                        class="chip"
                    >
                        <i class="material-icons tiny">picture_as_pdf</i>
                        Vistoria {{ $inspection->idinspection }}
                    </a>

                @empty

                    <p class="grey-text">
                        Nenhuma vistoria encontrada.
                    </p>

                @endforelse

            </div>

        </div>

        @if($isWithoutEngine)

            <div class="row">

                <div class="col s12">

                    <h6>Anexado na placa principal:</h6>

                    @forelse($vehicle->parents ?? [] as $parent)

                        <a
                            href="{{ route('vehicle.show', $parent->idvehicle) }}"
                            class="chip"
                        >
                            {{ strtoupper($parent->board ?? '') }}
                        </a>

                    @empty

                        <p class="grey-text">
                            Não vinculado a uma placa principal.
                        </p>

                    @endforelse

                </div>

            </div>

        @endif

    </div>


    {{-- DADOS --}}
    <div class="card-panel">

        <h5>Dados</h5>

        <div class="row">

            <div class="input-field col s12 m2">
                <input type="text" value="{{ $vehicle->numberdut }}" readonly>
                <label class="active">Número DUT</label>
            </div>

            <div class="input-field col s12 m2">
                <input type="text" value="{{ $vehicle->renavan }}" readonly>
                <label class="active">Renavam</label>
            </div>

            <div class="input-field col s12 m5">
                <input type="text" value="{{ $vehicle->namedut }}" readonly>
                <label class="active">Nome DUT</label>
            </div>

            <div class="input-field col s12 m3">
                <input type="text" value="{{ $vehicle->cpfcnpjdut }}" readonly>
                <label class="active">CPF/CNPJ DUT</label>
            </div>

        </div>

        <div class="row">

            <div class="input-field col s12 m3">
                <input type="text" value="{{ strtoupper($vehicle->board ?? '') }}" readonly>
                <label class="active">Placa</label>
            </div>

            <div class="input-field col s12 m3">
                <input type="text" value="{{ $vehicle->frame }}" readonly>
                <label class="active">Chassi</label>
            </div>

            <div class="input-field col s12 m3">
                <input type="text" value="{{ $vehicle->descriptionbrandvehicle }}" readonly>
                <label class="active">Marca</label>
            </div>

            <div class="input-field col s12 m3">
                <input type="text" value="{{ $vehicle->descriptionmodelvehicle }}" readonly>
                <label class="active">Modelo</label>
            </div>

        </div>

        <div class="row">

            <div class="input-field col s12 m4">
                <input type="text" value="{{ $option($fuelDescriptions, $vehicle->fuel) }}" readonly>
                <label class="active">Combustível</label>
            </div>

            <div class="input-field col s12 m2">
                <input type="text" value="{{ $vehicle->manufactureyear }}" readonly>
                <label class="active">Ano</label>
            </div>

            <div class="input-field col s12 m2">
                <input type="text" value="{{ $vehicle->modelyear }}" readonly>
                <label class="active">Modelo</label>
            </div>

            <div class="input-field col s12 m4">
                <input type="text" value="{{ $option($categories, $vehicle->categoryboard) }}" readonly>
                <label class="active">Categoria placa</label>
            </div>

        </div>

        <div class="row">

            <div class="input-field col s12 m4">
                <input type="text" value="{{ $option($colors, $vehicle->color) }}" readonly>
                <label class="active">Cor</label>
            </div>

            <div class="input-field col s12 m3">
                <input type="text" value="{{ $vehicle->statename }}" readonly>
                <label class="active">Estado</label>
            </div>

            <div class="input-field col s12 m5">
                <input type="text" value="{{ $vehicle->cityname }}" readonly>
                <label class="active">Cidade</label>
            </div>

        </div>

        <div class="row">

            <div class="input-field col s12 m4">
                <input type="text" value="{{ $money($vehicle->value) }}" readonly>
                <label class="active">Valor</label>
            </div>

            <div class="input-field col s12 m8">
                <input type="text" value="{{ $vehicle->descriptiontypevehicle }}" readonly>
                <label class="active">Tipo veículo</label>
            </div>

        </div>

        <div class="row">

            @unless($isWithoutEngine)
                <div class="input-field col s12 m6">
                    <input type="text" value="{{ $vehicle->numbermotor }}" readonly>
                    <label class="active">Número motor</label>
                </div>
            @endunless

            <div class="input-field col s12 {{ $isWithoutEngine ? 'm12' : 'm6' }}">
                <input type="text" value="{{ $vehicle->brandbody }}" readonly>
                <label class="active">Marca carroceria</label>
            </div>

        </div>

        <div class="row">

            <div class="input-field col s12 m3">
                <input type="text" value="{{ $vehicle->adhesivenumber }}" readonly>
                <label class="active">Número adesivo</label>
            </div>

            <div class="input-field col s12 m3">
                <input type="text" value="{{ $vehicle->numberbody }}" readonly>
                <label class="active">Número carroceria</label>
            </div>

            <div class="input-field col s12 m6">
                <input type="text" value="{{ $option($bodyTypes, $vehicle->typebody) }}" readonly>
                <label class="active">Tipo carroceria</label>
            </div>

        </div>

        @unless($isWithoutEngine)

            <div class="row">

                <div class="input-field col s12 m4">
                    <input type="text" value="{{ $option($exchangeDescriptions, $vehicle->typeexchange) }}" readonly>
                    <label class="active">Tipo de câmbio</label>
                </div>

                <div class="input-field col s12 m4">
                    <input type="text" value="{{ $vehicle->numberexchange }}" readonly>
                    <label class="active">Número câmbio</label>
                </div>

                <div class="input-field col s12 m4">
                    <input type="text" value="{{ $vehicle->qtygear }}" readonly>
                    <label class="active">Quantidade de marchas</label>
                </div>

            </div>

            <div class="row">

                <div class="input-field col s12 m4">
                    <input type="text" value="{{ $vehicle->differentialnumber }}" readonly>
                    <label class="active">Número diferencial</label>
                </div>

                <div class="input-field col s12 m4">
                    <input type="text" value="{{ $vehicle->injectionpump }}" readonly>
                    <label class="active">Número bomba injetora</label>
                </div>

                <div class="input-field col s12 m4">
                    <input type="text" value="{{ $vehicle->cylinders }}" readonly>
                    <label class="active">Cilindros</label>
                </div>

            </div>

        @endunless

        {{-- OPÇÕES --}}
        <div class="row">

            <div class="col s12 m4">
                <p>
                    <label>
                        <input type="checkbox" @checked($flag($vehicle->transformedvehicle)) disabled>
                        <span>Veículo transformado</span>
                    </label>
                </p>
            </div>

            @unless($isWithoutEngine)
                <div class="col s12 m4">
                    <p>
                        <label>
                            <input type="checkbox" @checked($flag($vehicle->markedcabin)) disabled>
                            <span>Veículo com cabine marcada</span>
                        </label>
                    </p>
                </div>
            @endunless

            <div class="col s12 m4">
                <p>
                    <label>
                        <input type="checkbox" @checked($flag($vehicle->tracking)) disabled>
                        <span>Veículo com rastreamento?</span>
                    </label>
                </p>
            </div>

            <div class="col s12 m4">
                <p>
                    <label>
                        <input type="checkbox" @checked($flag($vehicle->cover)) disabled>
                        <span>Veículo com cobertura?</span>
                    </label>
                </p>
            </div>

            @unless($isWithoutEngine)
                <div class="col s12 m4">
                    <p>
                        <label>
                            <input type="checkbox" @checked($flag($vehicle->vehiclewithblocker)) disabled>
                            <span>Veículo com bloqueador?</span>
                        </label>
                    </p>
                </div>
            @endunless

        </div>

        <div class="row">

            <div class="input-field col s12">
                <textarea class="materialize-textarea" readonly>{{ $vehicle->obsvehicle }}</textarea>
                <label class="active">Observações</label>
            </div>

        </div>

        <div class="row">

            <div class="input-field col s12 {{ $isWithoutEngine || $isAproctec ? 'm4' : 'm12' }}">
                <input type="text" value="{{ $money($vehicle->monthlypayment) }}" readonly>
                <label class="active">Mensalidade</label>
            </div>

            @if($isAproctec)
                <div class="input-field col s12 m4">
                    <input type="text" value="{{ $money($vehicle->admintax) }}" readonly>
                    <label class="active">Taxa administrativa</label>
                </div>
            @endif

            @if($isWithoutEngine)
                <div class="input-field col s12 m4">
                    <input type="text" value="{{ $vehicle->quota }}" readonly>
                    <label class="active">Quota</label>
                </div>
            @endif

        </div>

    </div>


    @unless($isWithoutEngine)

        {{-- FIPE --}}
        <div class="card-panel">

            <h5>Cálculo Quota</h5>

            @if($fipe && $fipe->Marca)

                <table class="striped responsive-table">

                    <thead>
                        <tr>
                            <th>Código FIPE</th>
                            <th>Marca</th>
                            <th>Modelo</th>
                            <th>Preço</th>
                            <th>{{ $isAproctec ? 'Valor Total' : 'Valor 90%' }}</th>
                            <th>Valor Adicional</th>
                            <th>Quota</th>
                            <th>Data referência</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>{{ $fipe->CodigoFipe }}</td>
                            <td>{{ $fipe->Marca }}</td>
                            <td>{{ $fipe->Name }}</td>
                            <td>{{ $money($fipe->Preco) }}</td>
                            <td>{{ $money($fipe->PrecoNoventa) }}</td>
                            <td>{{ $money($fipe->Adicional ?? 0) }}</td>
                            {{-- Sistema antigo: quota exibida é a do veículo --}}
                            <td>{{ $vehicle->quota }}</td>
                            <td>{{ $fipe->Referencia }}</td>
                        </tr>
                    </tbody>

                </table>

            @else

                <p class="center grey-text">
                    Nenhum registro encontrado.
                </p>

            @endif

        </div>


        {{-- ANEXOS --}}
        <div class="card-panel">

            <h5>Anexos</h5>

            @if($annexes->isNotEmpty())

                <table class="striped responsive-table">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Tipo veículo</th>
                            <th>Placa</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($annexes as $index => $annex)

                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $annex->descriptiontypevehicle }}</td>
                                <td>
                                    <a href="{{ route('vehicle.show', $annex->idvehicle) }}">
                                        {{ strtoupper($annex->board ?? '') }}
                                    </a>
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

    @endunless


    <div class="card-panel">

        <div class="right-align">

            <a
                href="{{ route($isActive ? 'vehicle.index' : 'vehicle.disabled') }}"
                class="btn grey"
            >
                <i class="material-icons left">arrow_back</i>
                Voltar
            </a>

            @if($isActive)

                <a
                    href="{{ route('vehicle.edit', $vehicle->idvehicle) }}"
                    class="btn orange"
                >
                    <i class="material-icons left">edit</i>
                    Editar
                </a>

            @endif

        </div>

    </div>

</div>

@endsection

@if(session('success'))
<script>
document.addEventListener('DOMContentLoaded', function () {
    M.toast({
        html: @json(session('success')),
        classes: 'green',
        displayLength: 4000
    });
});
</script>
@endif

@if(session('error'))
<script>
document.addEventListener('DOMContentLoaded', function () {
    M.toast({
        html: @json(session('error')),
        classes: 'red',
        displayLength: 4000
    });
});
</script>
@endif
