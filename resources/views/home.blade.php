@extends('layouts.app')

@section('title', 'Home')

@section('content')

@php
    $number = fn ($value) => number_format((int) $value, 0, ',', '.');
@endphp

<div class="container">

    <x-page-header
        title="Home"
        description="Bem-vindo à página inicial."
    />

    <div class="row home-cards">

        {{-- VEÍCULOS --}}
        <div class="col s12 m6 l4">
            <div class="card home-card">
                <div class="card-content">
                    <i class="material-icons home-icon">local_shipping</i>
                    <p class="home-title">Veículos ativos</p>
                    <p class="home-number">{{ $number($vehicles['total']) }}</p>
                    <p class="home-sub">
                        {{ $number($vehicles['withengine']) }} com motor ·
                        {{ $number($vehicles['noengine']) }} sem motor
                    </p>
                </div>

                <div class="card-action">
                    <a href="#!" class="activator">Mais detalhes</a>
                    <a href="{{ route('vehicle.index') }}" class="right">Ver lista</a>
                </div>

                <div class="card-reveal">
                    <span class="card-title">
                        Veículos ativos
                        <i class="material-icons right">close</i>
                    </span>

                    <ul class="home-details">
                        <li><span>Com motor</span><strong>{{ $number($vehicles['withengine']) }}</strong></li>
                        <li><span>Com motor sem cobertura</span><strong>{{ $number($vehicles['withenginenocover']) }}</strong></li>
                        <li><span>Sem motor</span><strong>{{ $number($vehicles['noengine']) }}</strong></li>
                        @if($isAproctec)
                            <li><span>Sem motor com taxa adm.</span><strong>{{ $number($vehicles['noenginewithtax']) }}</strong></li>
                        @endif
                        <li><span>Sem motor sem cobertura</span><strong>{{ $number($vehicles['noenginenocover']) }}</strong></li>
                        <li><span>Com bloqueador</span><strong>{{ $number($vehicles['withblocker']) }}</strong></li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- ASSOCIADOS --}}
        <div class="col s12 m6 l4">
            <div class="card home-card">
                <div class="card-content">
                    <i class="material-icons home-icon">group</i>
                    <p class="home-title">Associados ativos</p>
                    <p class="home-number">{{ $number($associates['total']) }}</p>
                    <p class="home-sub">Com pelo menos um veículo ativo</p>
                </div>

                <div class="card-action">
                    <a href="#!" class="activator">Mais detalhes</a>
                    <a href="{{ route('associate.index') }}" class="right">Ver lista</a>
                </div>

                <div class="card-reveal">
                    <span class="card-title">
                        Associados ativos
                        <i class="material-icons right">close</i>
                    </span>

                    <ul class="home-details">
                        <li><span>Pessoas físicas</span><strong>{{ $number($associates['pf']) }}</strong></li>
                        <li><span>Pessoas jurídicas</span><strong>{{ $number($associates['pj']) }}</strong></li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- MOTORISTAS --}}
        <div class="col s12 m6 l4">
            <div class="card home-card">
                <div class="card-content">
                    <i class="material-icons home-icon">person</i>
                    <p class="home-title">Motoristas ativos</p>
                    <p class="home-number">{{ $number($totalDrivers) }}</p>
                    <p class="home-sub">&nbsp;</p>
                </div>

                <div class="card-action">
                    <a href="{{ route('motorist.index') }}" class="right">Ver lista</a>
                </div>
            </div>
        </div>

        {{-- SINISTROS --}}
        @if($can['sinisters'])
            <div class="col s12 m6 l4">
                <div class="card home-card">
                    <div class="card-content">
                        <i class="material-icons home-icon">report_problem</i>
                        <p class="home-title">Sinistros em aberto</p>
                        <p class="home-number">{{ $number($openSinisters) }}</p>
                        <p class="home-sub">Ainda não encerrados</p>
                    </div>

                    <div class="card-action">
                        <a href="{{ route('sinister.index') }}" class="right">Ver lista</a>
                    </div>
                </div>
            </div>
        @endif

        {{-- EVENTOS --}}
        @if($can['events'])
            <div class="col s12 m6 l4">
                <div class="card home-card">
                    <div class="card-content">
                        <i class="material-icons home-icon">event</i>
                        <p class="home-title">Eventos em aberto</p>
                        <p class="home-number">{{ $number($openEvents) }}</p>
                        <p class="home-sub">Ainda não encerrados</p>
                    </div>

                    <div class="card-action">
                        <a href="{{ route('event.index') }}" class="right">Ver lista</a>
                    </div>
                </div>
            </div>
        @endif

        {{-- VISTORIAS --}}
        @if($can['inspections'])
            <div class="col s12 m6 l4">
                <div class="card home-card">
                    <div class="card-content">
                        <i class="material-icons home-icon">assignment</i>
                        <p class="home-title">Vistorias no mês</p>
                        <p class="home-number">{{ $number($inspections['month']) }}</p>
                        <p class="home-sub">{{ $number($inspections['pending']) }} pré-cadastro(s) pendente(s)</p>
                    </div>

                    <div class="card-action">
                        <a href="{{ route('overhaul.index') }}" class="right">Ver lista</a>
                    </div>
                </div>
            </div>
        @endif

        {{-- ANIVERSARIANTES --}}
        @if($can['birthdays'])
            <div class="col s12 m6 l4">
                <div class="card home-card">
                    <div class="card-content">
                        <i class="material-icons home-icon">cake</i>
                        <p class="home-title">Aniversariantes do dia</p>
                        <p class="home-number">{{ $number(count($birthdays)) }}</p>
                        <p class="home-sub">{{ now()->format('d/m/Y') }}</p>
                    </div>

                    <div class="card-action">
                        <a href="#birthdays-modal" class="modal-trigger right">Visualizar</a>
                    </div>
                </div>
            </div>
        @endif

        {{-- CONSULTAR VEÍCULO --}}
        @if($can['consult'])
            <div class="col s12 m6 l4">
                <div class="card home-card">
                    <div class="card-content">
                        <i class="material-icons home-icon">search</i>
                        <p class="home-title">Consultar veículo</p>
                        <p class="home-number">&nbsp;</p>
                        <p class="home-sub">Situação do veículo pela placa</p>
                    </div>

                    <div class="card-action">
                        <a href="#consult-modal" class="modal-trigger right">Pesquisar</a>
                    </div>
                </div>
            </div>
        @endif

    </div>

</div>


{{-- MODAL ANIVERSARIANTES --}}
@if($can['birthdays'])
    <div id="birthdays-modal" class="modal">
        <div class="modal-content">
            <h5>Aniversariantes do dia</h5>

            @if(count($birthdays))
                <ul class="collection">
                    @foreach($birthdays as $person)
                        <li class="collection-item avatar">
                            <span class="circle {{ $person['partner'] ? 'cromo-green-2' : 'cromo-green' }} white-text center-align home-avatar">
                                {{ mb_strtoupper(mb_substr($person['name'], 0, 1)) }}
                            </span>

                            @if(Route::has('associate.show') && !$person['partner'])
                                <a href="{{ route('associate.show', $person['idperson']) }}" class="title">{{ $person['name'] }}</a>
                            @else
                                <span class="title">{{ $person['name'] }}</span>
                            @endif

                            <p class="grey-text">
                                {{ $person['partner'] ? 'Sócio' : 'Associado' }}
                            </p>

                            <span class="secondary-content grey-text text-darken-2">
                                {{ $person['phone'] ?: 'Não há contato disponível' }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="center">Nenhum aniversariante no dia de hoje.</p>
            @endif
        </div>

        <div class="modal-footer">
            <button type="button" class="modal-close btn-flat">Fechar</button>
        </div>
    </div>
@endif


{{-- MODAL CONSULTAR VEÍCULO --}}
@if($can['consult'])
    <div id="consult-modal" class="modal">
        <div class="modal-content">
            <h5>Consultar veículo</h5>

            <form id="consult-form">
                <div class="row" style="margin-bottom:0;">
                    <div class="input-field col s12 m8">
                        <input id="consult-board" type="text" maxlength="8" autocomplete="off" placeholder="ABC1D23" required>
                        <label for="consult-board" class="active">Placa</label>
                    </div>
                    <div class="input-field col s12 m4">
                        <button type="submit" class="btn" id="btn-consult">
                            <i class="material-icons left">search</i>
                            Pesquisar
                        </button>
                    </div>
                </div>
            </form>

            <div id="consult-loading" class="progress" style="display:none;">
                <div class="indeterminate"></div>
            </div>

            <p id="consult-error" class="red-text" style="display:none;"></p>

            <div id="consult-result" style="display:none;">
                <ul class="home-details">
                    <li><span>Situação</span><strong id="consult-situation"></strong></li>
                    <li><span>Associado</span><strong id="consult-associate"></strong></li>
                    <li><span>Marca / Modelo</span><strong id="consult-model"></strong></li>
                    <li><span>Tipo</span><strong id="consult-type"></strong></li>
                    <li><span>Cor</span><strong id="consult-color"></strong></li>
                    <li><span>Ano / Ano modelo</span><strong id="consult-year"></strong></li>
                    <li><span>Cobertura</span><strong id="consult-cover"></strong></li>
                    <li><span>Cidade / Estado</span><strong id="consult-city"></strong></li>
                </ul>

                <p class="right-align">
                    <a id="consult-link" href="#" class="btn">
                        <i class="material-icons left">visibility</i>
                        Ver veículo
                    </a>
                </p>
            </div>
        </div>

        <div class="modal-footer">
            <button type="button" class="modal-close btn-flat">Fechar</button>
        </div>
    </div>
@endif

<script>
document.addEventListener('DOMContentLoaded', function () {
    M.Modal.init(document.querySelectorAll('.modal'));

    const form = document.getElementById('consult-form');

    if (!form) {
        return;
    }

    const board = document.getElementById('consult-board');
    const loading = document.getElementById('consult-loading');
    const error = document.getElementById('consult-error');
    const result = document.getElementById('consult-result');
    const button = document.getElementById('btn-consult');

    board.addEventListener('input', function () {
        this.value = this.value.toUpperCase().replace(/[^A-Z0-9-]/g, '');
    });

    function set(id, value) {
        document.getElementById(id).textContent = value || '-';
    }

    form.addEventListener('submit', function (event) {
        event.preventDefault();

        loading.style.display = '';
        error.style.display = 'none';
        result.style.display = 'none';
        button.disabled = true;

        fetch(@json(route('consult.vehicle')), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': @json(csrf_token())
            },
            body: JSON.stringify({ board: board.value })
        })
        .then(function (response) {
            return response.json().then(function (data) {
                return { ok: response.ok, data: data };
            });
        })
        .then(function (res) {
            if (!res.ok) {
                error.textContent = res.data.message || 'Veículo não encontrado no sistema.';
                error.style.display = '';
                return;
            }

            const v = res.data;
            const situation = document.getElementById('consult-situation');

            situation.textContent = v.situation;
            situation.className = v.active ? 'green-text' : 'red-text';

            set('consult-associate', v.associate);
            set('consult-model', [v.brand, v.model].filter(Boolean).join(' '));
            set('consult-type', v.type);
            set('consult-color', v.color);
            set('consult-year', v.year);
            set('consult-cover', v.cover);
            set('consult-city', v.city);

            document.getElementById('consult-link').href = v.url;
            result.style.display = '';
        })
        .catch(function () {
            error.textContent = 'Erro ao consultar o veículo.';
            error.style.display = '';
        })
        .finally(function () {
            loading.style.display = 'none';
            button.disabled = false;
        });
    });
});
</script>

@endsection

@if(session('success'))
<script>
document.addEventListener('DOMContentLoaded', function () {
    M.toast({ html: @json(session('success')), classes: 'green', displayLength: 4000 });
});
</script>
@endif
