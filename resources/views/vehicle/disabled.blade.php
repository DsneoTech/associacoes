@extends('layouts.app')

@section('content')

<div class="row">

    <div class="col s12">

        <h4>Veículos desativados</h4>

        <p class="grey-text">
            Veja agora todos veículos desativados até o momento.
        </p>

    </div>


    <div class="col s12">

        <div class="card-panel">

            {{-- PESQUISA --}}
            <div class="row">

                <form
                    method="GET"
                    action="{{ route('vehicle.disabled') }}"
                >

                    <div class="input-field col s12 m5">

                        <i class="material-icons prefix">
                            search
                        </i>

                        <input
                            id="search"
                            name="search"
                            type="text"
                            value="{{ request('search') }}"
                        >

                        <label
                            for="search"
                            class="{{ request('search') ? 'active' : '' }}"
                        >
                            Pesquisar
                        </label>

                    </div>


                    <div class="col s12 m4">

                        <button
                            type="submit"
                            class="btn"
                            style="margin-top:20px;"
                        >
                            Pesquisar
                        </button>


                        @if(request('search'))

                            <a
                                href="{{ route('vehicle.disabled') }}"
                                class="btn-flat"
                                style="margin-top:20px;"
                            >
                                Limpar
                            </a>

                        @endif

                    </div>

                </form>

            </div>


            {{-- LISTA --}}
            @forelse($vehicles as $vehicle)

                @php
                    $id =
                        data_get($vehicle, 'idvehicle')
                        ?? data_get($vehicle, 'idVeiculo');

                    $owner =
                        data_get($vehicle, 'namefull')
                        ?? data_get($vehicle, 'fullname')
                        ?? 'Sem proprietário';

                    $board =
                        data_get($vehicle, 'board')
                        ?? data_get($vehicle, 'Placa');

                    $type =
                        data_get($vehicle, 'descriptiontypevehicle');

                    $motorist =
                        trim(
                            (
                                data_get($vehicle, 'motoristName')
                                ?? ''
                            )
                            . ' '
                            . (
                                data_get($vehicle, 'motoristLastname')
                                ?? ''
                            )
                        );

                    $reason =
                        data_get($vehicle, 'reason')
                        ?? data_get($vehicle, 'reasonDisable');
                @endphp


                <div class="card">

                    <div class="card-content">

                        <div class="row">

                            <div class="col s12 m8">

                                <span class="card-title">
                                    {{ $owner }}
                                </span>

                                <p>
                                    <small>Tipo veículo</small>
                                    {{ $type }}
                                </p>

                                <p>
                                    <small>Placa</small>

                                    <strong>
                                        {{ strtoupper($board ?? '') }}
                                    </strong>
                                </p>

                                <p>
                                    <small>Motorista</small>

                                    {{ $motorist ?: 'Sem motorista' }}
                                </p>


                                @if($reason)

                                    <p class="red-text text-darken-2">
                                        <small>Motivo da desativação</small>
                                        {{ $reason }}
                                    </p>

                                @endif

                            </div>


                            <div class="col s12 m4 right-align">

                                <form
                                    method="POST"
                                    action="{{ route(
                                        'vehicle.restore',
                                        $id
                                    ) }}"
                                    style="display:inline;"
                                >

                                    @csrf
                                    @method('PATCH')


                                    <button
                                        type="submit"
                                        class="btn-floating green"
                                        title="Ativar"
                                        style="border:none;"
                                    >
                                        <i class="material-icons">
                                            done
                                        </i>
                                    </button>

                                </form>


                                <a
                                    href="{{ route(
                                        'vehicle.show',
                                        $id
                                    ) }}"
                                    class="btn-floating amber darken-1"
                                    title="Visualizar"
                                >
                                    <i class="material-icons">
                                        visibility
                                    </i>
                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            @empty

                <p class="center grey-text">
                    Nenhum registro encontrado.
                </p>

            @endforelse


            @if(method_exists($vehicles, 'links'))

                {{-- PAGINAÇÃO --}}
                <div class="center-align" style="margin-top:20px;">
                    {{ $vehicles->appends($filters)->links('vendor.pagination.default') }}
                </div>

            @endif

        </div>

    </div>

</div>

@endsection