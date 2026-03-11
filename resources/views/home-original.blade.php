@extends('layouts.app')

@section('title', 'Home')

@section('content')

<div class="row">
    {{-- VEÍCULOS --}}
    <div class="col s12 m4">
        <div class="card">
            <div class="card-content center">
                <i class="material-icons large">local_shipping</i>
                <h5>Veículos ativos</h5>
                <h4>{{ $totalVehicle }}</h4>
            </div>

            <div class="card-reveal">
                <span class="card-title">
                    Veículos ativos - {{ $totalVehicle }}
                    <i class="material-icons right">close</i>
                </span>

                <p>Com motor - {{ $detailsVehicles['totalWithEngine'] ?? 0 }}</p>
                <p>Sem motor - {{ $detailsVehicles['totalDontEngine'] ?? 0 }}</p>
            </div>

            <div class="card-action">
                <span class="activator" style="cursor:pointer;">MAIS DETALHES</span>
            </div>
        </div>
    </div>


    {{-- ASSOCIADOS --}}
    <div class="col s12 m4">
        <div class="card">
            <div class="card-content center">
                <i class="material-icons large">person</i>
                <h5>Associados ativos</h5>
                <h4>{{ $totalAssociate }}</h4>
            </div>

            <div class="card-reveal">
                <span class="card-title">
                    Associados ativos - {{ $totalAssociate }}
                    <i class="material-icons right">close</i>
                </span>

                <p>Pessoa Física - {{ $detailsAssociates['pf'] ?? 0 }}</p>
                <p>Pessoa Jurídica - {{ $detailsAssociates['pj'] ?? 0 }}</p>
            </div>

            <div class="card-action">
                <span class="activator" style="cursor:pointer;">MAIS DETALHES</span>
            </div>
        </div>
    </div>


    {{-- MOTORISTAS --}}
    <div class="col s12 m4">
        <div class="card">
            <div class="card-content center">
                <i class="material-icons large">supervisor_account</i>
                <h5>Motoristas ativos</h5>
                <h4>{{ $totalDriver ?? 0 }}</h4>
            </div>
        </div>
    </div>


    {{-- ANIVERSARIANTES --}}
    @if($birth)
    <div class="col s12 m4">
        <div class="card card-panel center">
            <i class="material-icons large">cake</i>
            <h5>Aniversariantes do dia</h5>
            <br>
            <a class="waves-effect waves-light btn modal-trigger"
               href="#modal-birth">
                Visualizar
            </a>
        </div>
    </div>
    @endif


    {{-- EVENTOS --}}
    @if($events)
    <div class="col s12 m4">
        <div class="card card-panel center">
            <i class="material-icons large">event</i>
            <h5>Eventos do mês</h5>
            <h4>{{ $totalEvents ?? 0 }}</h4>
        </div>
    </div>
    @endif


    {{-- CONSULTAR VEÍCULO --}}
    @if($consultVehicle)
    <div class="col s12 m4">
        <div class="card card-panel center">
            <i class="material-icons large">search</i>
            <h5>Consultar veículo</h5>
            <br>
            <a class="waves-effect waves-light btn modal-trigger"
               href="#modal-consult-vehicle">
                Pesquisar
            </a>
        </div>
    </div>
    @endif

</div>


{{-- MODAL ANIVERSARIANTES --}}
@if($birth)
<div id="modal-birth" class="modal bottom-sheet">
    <div class="modal-content">
        <h4>Aniversariantes do dia</h4>

        <ul class="collection">
            @forelse($associatesBirth as $item)
                <li class="collection-item">
                    <strong>{{ $item->firstname ?? 'Nome não informado' }}</strong><br>
                    {{ $item->lastname ?? $item->rs ?? '' }}
                </li>
            @empty
                <li class="collection-item center">
                    Nenhum aniversariante hoje.
                </li>
            @endforelse
        </ul>
    </div>
</div>
@endif


{{-- MODAL CONSULTAR VEÍCULO --}}
@if($consultVehicle)
<div id="modal-consult-vehicle" class="modal">
    <div class="modal-content">
        <h4>Pesquisar situação do veículo</h4>

        <form method="POST" action="{{ route('consult.vehicle') }}">
            @csrf

            <div class="row">
                <div class="input-field col s12 m6">
                    <input type="text" name="board" required>
                    <label>Placa</label>
                </div>

                <div class="input-field col s12 m3">
                    <button class="waves-effect waves-light btn">
                        Pesquisar
                    </button>
                </div>
            </div>
        </form>

        {{-- RESULTADO --}}
        @if(session('resultConsult'))
            @php $vehicle = session('resultConsult'); @endphp
            <div class="row">
                <hr>

                <div class="col s12 m4 center">
                    <b>Situação</b>
                    <p>{{ strtoupper($vehicle->situacao ?? '-') }}</p>
                </div>

                <div class="col s12 m4 center">
                    <b>Modelo</b>
                    <p>{{ $vehicle->modelo ?? '-' }}</p>
                </div>

                <div class="col s12 m4 center">
                    <b>Marca</b>
                    <p>{{ $vehicle->marca ?? '-' }}</p>
                </div>

                <div class="col s12 m4 center">
                    <b>Cor</b>
                    <p>{{ $vehicle->cor ?? '-' }}</p>
                </div>

                <div class="col s12 m4 center">
                    <b>Ano/Ano modelo</b>
                    <p>{{ $vehicle->ano ?? '-' }}/{{ $vehicle->anoModelo ?? '-' }}</p>
                </div>

                <div class="col s12 m4 center">
                    <b>Cidade/Estado</b>
                    <p>{{ $vehicle->municipio ?? '-' }}/{{ $vehicle->uf ?? '-' }}</p>
                </div>
            </div>
        @endif

    </div>
</div>
@endif


@endsection