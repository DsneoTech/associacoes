@extends('layouts.app')

@section('content')

<div class="container">

    <h4>Editar veículo</h4>
    <p>Aqui você pode editar as informações do veículo.</p>

    @if($errors->any())

        <div class="card-panel red lighten-4 red-text text-darken-4">

            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach

        </div>

    @endif

    <form
        method="POST"
        action="{{ route('vehicle.update', $vehicle->idvehicle) }}"
        id="vehicle-form"
    >
        @csrf
        @method('PUT')

        <div class="row">

            @include('vehicle.partials.form', [
                'editing' => true,
                'vehicle' => $vehicle,
            ])

            <div class="col s12">

                <div class="card-panel">

                    <div class="row" style="margin-bottom:0;">

                        <div class="col s12 m6">
                            <p>* Campos obrigatórios</p>
                        </div>

                        <div class="col s12 m6 right-align">

                            <a
                                href="{{ route('vehicle.show', $vehicle->idvehicle) }}"
                                class="btn grey"
                            >
                                <i class="material-icons left">arrow_back</i>
                                Cancelar
                            </a>

                            <button
                                type="submit"
                                class="btn green"
                            >
                                <i class="material-icons left">done</i>
                                Salvar
                            </button>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </form>

</div>

@endsection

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
