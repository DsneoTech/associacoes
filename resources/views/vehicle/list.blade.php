@extends('layouts.app')

@section('content')

<div class="row">

    <div class="col s12">

        <h4>Veículos cadastrados</h4>

        <p class="grey-text">
            Veja agora todos veículos cadastrados até o momento.
        </p>

    </div>


    @if(session('success'))

        <div class="col s12">

            <div class="card green lighten-4">

                <div class="card-content green-text text-darken-4">
                    {{ session('success') }}
                </div>

            </div>

        </div>

    @endif


    <div class="col s12">

        <div class="card-panel">

            {{-- PESQUISA --}}
            <div class="row">

                <form
                    method="GET"
                    action="{{ route('vehicle.index') }}"
                >

                    <div class="input-field col s12 m5">

                        <i class="material-icons prefix">
                            search
                        </i>

                        <input
                            id="search"
                            type="text"
                            name="search"
                            value="{{ $filters['search'] ?? request('search') }}"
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
                            class="btn waves-effect waves-light"
                            style="margin-top:20px;"
                        >

                            <i class="material-icons left">
                                search
                            </i>

                            Pesquisar

                        </button>


                        @if(request('search'))

                            <a
                                href="{{ route('vehicle.index') }}"
                                class="btn-flat"
                                style="margin-top:20px;"
                            >
                                Limpar
                            </a>

                        @endif

                    </div>

                </form>

            </div>


            {{-- LISTAGEM --}}
            <div class="row">

                <div class="col s12">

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
                                data_get($vehicle, 'descriptiontypevehicle')
                                ?? '';

                            $motoristName =
                                data_get($vehicle, 'motoristName');

                            $motoristLastname =
                                data_get($vehicle, 'motoristLastname');
                        @endphp


                        <div
                            class="card"
                            style="margin-bottom:10px;"
                        >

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

                                            @if($motoristName)
                                                {{ $motoristName }}
                                                {{ $motoristLastname }}
                                            @else
                                                Sem motorista
                                            @endif
                                        </p>

                                    </div>


                                    <div class="col s12 m4 right-align">

                                        <a
                                            href="{{ route(
                                                'vehicle.edit',
                                                $id
                                            ) }}"
                                            class="btn-floating tooltipped"
                                            title="Editar"
                                        >
                                            <i class="material-icons">
                                                edit
                                            </i>
                                        </a>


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

                                        <button
                                            type="button"
                                            class="btn-floating teal modal-trigger"
                                            data-target="annex-modal-{{ $id }}"
                                            title="Veículos relacionados"
                                            style="border:none;"
                                        >
                                            <i class="material-icons">
                                                link
                                            </i>
                                        </button>


                                        {{-- FICHA VISTORIA --}}
                                        <form
                                            method="POST"
                                            action="{{ route(
                                                'overhaul.pre-registration',
                                                $id
                                            ) }}"
                                            style="display:inline;"
                                            target="_blank"
                                        >

                                            @csrf

                                            <button
                                                type="submit"
                                                class="btn-floating grey"
                                                title="Gerar ficha de vistoria"
                                                style="border:none;"
                                            >
                                                <i class="material-icons">
                                                    assignment
                                                </i>
                                            </button>

                                        </form>


                                        {{-- FICHA CADASTRAL --}}
                                        @if(Route::has('vehicle.registration.pdf'))

                                            <a
                                                href="{{ route(
                                                    'vehicle.registration.pdf',
                                                    $id
                                                ) }}"
                                                target="_blank"
                                                class="btn-floating grey darken-1"
                                                title="Ficha cadastral"
                                            >
                                                <i class="material-icons">
                                                    account_box
                                                </i>
                                            </a>

                                        @endif


                                        {{-- DESATIVAR --}}
                                        <button
                                            type="button"
                                            class="btn-floating red modal-trigger"
                                            data-target="delete-vehicle-{{ $id }}"
                                            title="Desativar"
                                            style="border:none;"
                                        >
                                            <i class="material-icons">
                                                delete
                                            </i>
                                        </button>

                                    </div>

                                </div>

                            </div>

                        </div>


                        {{-- MODAL DESATIVAÇÃO --}}
                        <div
                            id="delete-vehicle-{{ $id }}"
                            class="modal"
                        >

                            <form
                                method="POST"
                                action="{{ route(
                                    'vehicle.destroy',
                                    $id
                                ) }}"
                            >

                                @csrf
                                @method('DELETE')


                                <div class="modal-content">

                                    <h5>
                                        Confirmação de desativação
                                    </h5>

                                    <p>
                                        Você irá desativar o veículo
                                        <strong>
                                            {{ strtoupper($board ?? '') }}
                                        </strong>.
                                    </p>


                                    <div class="input-field">

                                        <textarea
                                            id="reason-{{ $id }}"
                                            name="reason"
                                            class="materialize-textarea"
                                            required
                                        ></textarea>

                                        <label for="reason-{{ $id }}">
                                            Motivo da desativação *
                                        </label>

                                    </div>

                                </div>


                                <div class="modal-footer">

                                    <button
                                        type="button"
                                        class="modal-close btn-flat"
                                    >
                                        Cancelar
                                    </button>

                                    <button
                                        type="submit"
                                        class="btn red"
                                    >
                                        Desativar
                                    </button>

                                </div>

                            </form>

                        </div>

                        {{-- MODAL VEICULOS RELACIONADOS --}}
                        <div
                            id="annex-modal-{{ $id }}"
                            class="modal"
                        >

                            <div class="modal-content">

                                <h5>
                                    Veículos relacionados
                                </h5>

                                <p class="grey-text">
                                    Veículo principal:
                                    <strong>
                                        {{ strtoupper($board ?? '') }}
                                    </strong>
                                </p>

                                @php
                                    $annexes =
                                        $vehicle->annex
                                        ?? [];
                                @endphp


                                @if(count($annexes))

                                    <table class="striped responsive-table">

                                        <thead>
                                            <tr>
                                                <th>Placa</th>
                                                <th>Tipo veículo</th>
                                            </tr>
                                        </thead>

                                        <tbody>

                                            @foreach($annexes as $annex)

                                                <tr>

                                                    <td>
                                                        {{ strtoupper(
                                                            data_get(
                                                                $annex,
                                                                'board',
                                                                ''
                                                            )
                                                        ) }}
                                                    </td>

                                                    <td>
                                                        {{ data_get(
                                                            $annex,
                                                            'descriptiontypevehicle',
                                                            ''
                                                        ) }}
                                                    </td>

                                                </tr>

                                            @endforeach

                                        </tbody>

                                    </table>

                                @else

                                    <p class="center grey-text">
                                        Nenhum veículo relacionado.
                                    </p>

                                @endif

                            </div>


                            <div class="modal-footer">

                                <button
                                    type="button"
                                    class="modal-close btn-flat"
                                >
                                    Fechar
                                </button>

                            </div>

                        </div>

                    @empty

                        <p class="center grey-text">
                            Nenhum registro encontrado.
                        </p>

                    @endforelse

                </div>

            </div>


            @if(method_exists($vehicles, 'links'))

               {{-- PAGINAÇÃO --}}
                <div class="center-align" style="margin-top:20px;">
                    {{ $vehicles->appends($filters)->links('vendor.pagination.default') }}
                </div>

            @endif

        </div>

    </div>

</div>


<script>
document.addEventListener(
    'DOMContentLoaded',
    function () {

        if (window.M) {
            M.Modal.init(
                document.querySelectorAll('.modal')
            );
        }

    }
);
</script>

@endsection