@extends('layouts.app')

@section('content')

<div class="row">

    <div class="col s12">

        <h4>Vistorias cadastradas</h4>

        <p class="grey-text">
            Veja agora todas vistorias cadastradas até o momento.
        </p>

    </div>


    <div class="col s12">

        <div class="card-panel">

            <div class="row">

                {{-- PESQUISA --}}
                <form
                    method="GET"
                    action="{{ route('overhaul.index') }}"
                >

                    <div class="input-field col s12 m5">

                        <i class="material-icons prefix">
                            search
                        </i>

                        <input
                            id="search"
                            name="search"
                            type="text"
                            value="{{ $filters['search'] ?? '' }}"
                        >

                        <label
                            for="search"
                            class="{{ !empty($filters['search']) ? 'active' : '' }}"
                        >
                            Pesquisar
                        </label>

                    </div>


                    <div class="col s12 m3">

                        <button
                            type="submit"
                            class="btn waves-effect waves-light"
                            style="margin-top: 20px;"
                        >
                            <i class="material-icons left">
                                search
                            </i>

                            Pesquisar
                        </button>

                    </div>


                    @if(!empty($filters['search']))

                        <div class="col s12 m2">

                            <a
                                href="{{ route('overhaul.index') }}"
                                class="btn-flat"
                                style="margin-top: 20px;"
                            >
                                Limpar
                            </a>

                        </div>

                    @endif

                </form>

            </div>


            <div class="row">

                <div class="col s12">

                    @if($inspections->count())

                        <ul class="collection">

                            @foreach($inspections as $inspection)

                                <li class="collection-item avatar">

                                    <i class="material-icons circle grey">
                                        assignment
                                    </i>

                                    <span class="title">

                                        {{ $inspection->lecturer ?: 'Vistoriador não informado' }}

                                    </span>


                                    <p>

                                        <small>Placa</small>

                                        <strong>
                                            {{ strtoupper($inspection->board ?? '') }}
                                        </strong>

                                        <br>

                                        <small>Tipo da inspeção</small>

                                        {{ $inspection->descriptioninspection ?? '' }}

                                        <br>

                                        <small>Data</small>

                                        @if($inspection->date)

                                            {{ \Carbon\Carbon::parse($inspection->date)->format('d/m/Y') }}

                                        @endif

                                    </p>


                                    <span
                                        class="secondary-content"
                                        style="right: 75px;"
                                    >
                                        Vistoria Nº
                                        {{ $inspection->idinspection }}
                                    </span>


                                    <a
                                        href="{{ route(
                                            'overhaul.show',
                                            $inspection->idinspection
                                        ) }}"
                                        class="secondary-content"
                                        title="Visualizar"
                                    >
                                        <i class="material-icons">
                                            visibility
                                        </i>
                                    </a>

                                </li>

                            @endforeach

                        </ul>


                        <div class="center-align">

                            {{ $inspections->withQueryString()->links() }}

                        </div>

                    @else

                        <p class="center grey-text">
                            Nenhum registro encontrado.
                        </p>

                    @endif

                </div>

            </div>

        </div>

    </div>

</div>

@endsection