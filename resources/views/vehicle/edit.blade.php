@extends('layouts.app')

@section('content')

<div class="row">

    <div class="col s12">

        <h4>Editar veículo</h4>

        <p class="grey-text">
            Aqui você pode editar as informações do veículo.
        </p>

    </div>


    @if($errors->any())

        <div class="col s12">

            <div class="card red lighten-4">

                <div class="card-content red-text text-darken-4">

                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach

                </div>

            </div>

        </div>

    @endif


    <form
        method="POST"
        action="{{ route(
            'vehicle.update',
            data_get($vehicle, 'idvehicle')
            ?? data_get($vehicle, 'idVeiculo')
        ) }}"
    >

        @csrf
        @method('PUT')


        @include(
            'vehicle.partials.form',
            [
                'editing' => true,
                'vehicle' => $vehicle,
            ]
        )


        <div class="col s12">

            <div class="card-panel">

                <div class="row">

                    <div class="col s12 m6">
                        <p>* Campos obrigatórios</p>
                    </div>


                    <div class="col s12 m6">

                        <button
                            type="submit"
                            class="btn waves-effect waves-light btn-large green right"
                        >

                            <i class="material-icons left">
                                done
                            </i>

                            Salvar

                        </button>

                    </div>

                </div>

            </div>

        </div>

    </form>

</div>

@endsection