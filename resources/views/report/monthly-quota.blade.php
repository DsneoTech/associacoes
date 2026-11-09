@extends('layouts.app')

@section('content')

@php
    $money = fn ($value) => number_format((float) $value, 2, ',', '.');
@endphp

<style>
    .report-table caption.report-caption {
        text-align: left;
        font-size: 18px;
        font-weight: bold;
        padding-bottom: 8px;
        border-bottom: 1px solid #ddd;
    }

    .report-table tr.report-annex {
        background-color: #e0e0e0 !important;
    }

    .report-table tr.report-total td {
        border-top: 2px solid #9e9e9e;
    }
</style>

<div class="container">

    <h4>Relatório de mensalidades e quotas por associado</h4>
    <p>Veja todas as informações sobre mensalidades e quotas dos associados.</p>

    <div class="card-panel">

        <div class="row" style="margin-bottom:0;">

            <div class="col s12 m4">
                <h6>Total quotas</h6>
                <h5 style="margin-top:0;">{{ number_format($totals['quotas'], 0, ',', '.') }}</h5>
            </div>

            @if($isAproctec)
                <div class="col s12 m4">
                    <h6>Total taxa administrativa</h6>
                    <h5 style="margin-top:0;">R$ {{ $money($totals['admintax']) }}</h5>
                </div>
            @else
                <div class="col s12 m4">
                    <h6>Total mensalidades</h6>
                    <h5 style="margin-top:0;">R$ {{ $money($totals['monthly']) }}</h5>
                </div>
            @endif

            <div class="col s12 m4 right-align" style="margin-top:15px;">
                <a
                    href="{{ route('report.monthly-quota.pdf') }}"
                    target="_blank"
                    class="btn blue"
                >
                    <i class="material-icons left">picture_as_pdf</i>
                    Gerar PDF
                </a>
            </div>

        </div>

        <div class="row" style="margin-bottom:0;">
            <div class="input-field col s12 m6">
                <input
                    id="search"
                    type="search"
                    value="{{ $search }}"
                    placeholder="Pesquisar por associado, razão social ou placa"
                >
            </div>
        </div>

    </div>

    <div id="report-container">
        @include('report.partials.monthly-quota-list')
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    let timer = null;

    const search = document.getElementById('search');
    const container = document.getElementById('report-container');

    search.addEventListener('input', function () {
        clearTimeout(timer);

        const value = this.value;

        timer = setTimeout(function () {
            loadReport(`{{ route('report.monthly-quota') }}?search=${encodeURIComponent(value)}`);
        }, 300);
    });

    document.addEventListener('click', function (event) {
        const paginationLink = event.target.closest('.pagination a');

        if (paginationLink) {
            event.preventDefault();
            loadReport(paginationLink.href);
            return;
        }

        const printButton = event.target.closest('.btn-print-block');

        if (printButton) {
            printBlock(printButton.dataset.block);
        }
    });

    function loadReport(url) {
        fetch(url, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(function (response) { return response.text(); })
        .then(function (html) {
            container.innerHTML = html;
            window.scrollTo({ top: container.offsetTop - 80, behavior: 'smooth' });
        })
        .catch(function () {
            M.toast({ html: 'Erro ao carregar o relatório.', classes: 'red' });
        });
    }

    /* Impressão de um associado (printDiv do antigo) */
    function printBlock(id) {
        const content = document.querySelector(`#${id} .report-block-content`).innerHTML;
        const win = window.open('', 'Print-Window');

        win.document.open();
        win.document.write(`<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Mensalidade e quota</title>
            <style>
                body { font-family: Arial, sans-serif; font-size: 12px; }
                table { width: 100%; border-collapse: collapse; }
                caption { text-align: left; font-size: 16px; font-weight: bold; padding-bottom: 6px; }
                th, td { border-bottom: 1px solid #ddd; padding: 4px 6px; text-align: left; }
                .right-align { text-align: right; }
                tr.report-annex { background: #e0e0e0; }
            </style></head>
            <body onload="window.print(); window.close();">${content}</body></html>`);
        win.document.close();
    }
});
</script>

@endsection
