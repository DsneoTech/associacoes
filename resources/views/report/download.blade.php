{{--
    Tela simples de relatório: descrição e botões de gerar.
    Variáveis: $title, $description, $pdfRoute, $excelRoute (opcional)
--}}
@extends('layouts.app')

@section('content')

<div class="container">

    <h4>{{ $title }}</h4>
    <p>{{ $description }}</p>

    <div class="card-panel">

        <p>Clique abaixo para gerar o relatório. Ele será aberto em uma nova aba.</p>

        <a
            href="{{ $pdfRoute }}"
            target="_blank"
            class="btn blue"
        >
            <i class="material-icons left">picture_as_pdf</i>
            Gerar relatório em PDF
        </a>

        @isset($excelRoute)
            <a
                href="{{ $excelRoute }}"
                class="btn green"
            >
                <i class="material-icons left">grid_on</i>
                Gerar em Excel
            </a>
        @endisset

    </div>

</div>

@endsection
