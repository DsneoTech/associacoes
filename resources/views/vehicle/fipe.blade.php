@extends('layouts.app')

@section('content')

<div class="row">

    <div class="col s12">

        <h4>
            Atualizar veículos pela tabela FIPE
        </h4>

        <p class="grey-text">
            Aqui você pode atualizar os veículos cadastrados vinculados à tabela FIPE.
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


    @if(session('error'))

        <div class="col s12">

            <div class="card red lighten-4">

                <div class="card-content red-text text-darken-4">
                    {{ session('error') }}
                </div>

            </div>

        </div>

    @endif


    <div class="col s12">

        <div class="card-panel">

            <div class="row">

                <div class="col s12 m8">

                    <p>
                        A atualização utiliza os códigos FIPE já vinculados aos veículos.
                    </p>

                    <p>
                        O valor atualmente salvo continuará disponível até que cada veículo seja processado.
                    </p>

                    <p>
                        Como a tabela FIPE é mensal, a atualização pode ser distribuída em vários processamentos sem interromper o uso do sistema.
                    </p>

                </div>


                <div class="col s12 m4 right-align">

                    <form
                        method="POST"
                        action="{{ route('vehicle.fipe.update') }}"
                    >

                        @csrf

                        <button
                            type="submit"
                            class="btn btn-large waves-effect waves-light green"
                        >
                            <i class="material-icons left">
                                sync
                            </i>

                            Atualizar FIPE
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>


    {{-- ÚLTIMA ATUALIZAÇÃO --}}
    @if(isset($lastUpdate) && $lastUpdate)

        <div class="col s12">

            <div class="card-panel">

                <h5>Última atualização</h5>

                <div class="row">

                    <div class="col s12 m4">

                        <strong>Data:</strong>

                        {{ data_get($lastUpdate, 'created_at')
                            ? \Carbon\Carbon::parse(
                                data_get($lastUpdate, 'created_at')
                            )->format('d/m/Y H:i')
                            : '-' }}

                    </div>


                    <div class="col s12 m4">

                        <strong>Atualizados:</strong>

                        {{ data_get(
                            $lastUpdate,
                            'successnumber',
                            0
                        ) }}

                    </div>


                    <div class="col s12 m4">

                        <strong>Erros:</strong>

                        {{ data_get(
                            $lastUpdate,
                            'errornumber',
                            0
                        ) }}

                    </div>

                </div>


                @if(
                    count(
                        data_get(
                            $lastUpdate,
                            'errorboards',
                            []
                        )
                    )
                )

                    <h6>
                        Veículos que não puderam ser atualizados
                    </h6>

                    <table class="responsive-table">

                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Placa</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach(
                                data_get(
                                    $lastUpdate,
                                    'errorboards',
                                    []
                                )
                                as $index => $item
                            )

                                <tr>
                                    <td>
                                        {{ $index + 1 }}
                                    </td>

                                    <td>
                                        {{ data_get(
                                            $item,
                                            'board'
                                        ) }}
                                    </td>
                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                @endif

            </div>

        </div>

    @endif

</div>

@endsection