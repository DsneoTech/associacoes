@extends('layouts.app')

@section('content')

<div class="container">

    <h4>Relatório de veículos com motor</h4>
    <p>Veículos ativos com motor dos associados ativos. Escolha as colunas e gere o relatório.</p>

    <form
        method="GET"
        action="{{ route('report.vehicles-engine.pdf') }}"
        target="_blank"
    >

        <div class="card-panel">

            <h6>Colunas</h6>

            <div class="row" style="margin-bottom:0;">
                @foreach($availableColumns as $key => $label)
                    <div class="col s6 m3" style="margin-bottom:10px;">
                        <label>
                            <input
                                type="checkbox"
                                class="filled-in"
                                name="columns[]"
                                value="{{ $key }}"
                                checked
                            >
                            <span>{{ $label }}</span>
                        </label>
                    </div>
                @endforeach
            </div>

            <div class="right-align" style="margin-top:10px;">
                <button type="submit" class="btn blue">
                    <i class="material-icons left">picture_as_pdf</i>
                    Gerar relatório em PDF
                </button>
            </div>

        </div>

    </form>

</div>

@endsection
