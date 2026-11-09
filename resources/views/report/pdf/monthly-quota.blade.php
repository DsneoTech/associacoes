<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Mensalidades e quotas</title>
    <style>
        @page { margin: 25px 30px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 9px; color: #222; }
        h1 { font-size: 15px; margin: 0 0 4px 0; }
        .header { margin-bottom: 12px; border-bottom: 2px solid #444; padding-bottom: 6px; }
        .header p { margin: 1px 0; }
        table.report-table { width: 100%; border-collapse: collapse; margin-bottom: 14px; page-break-inside: avoid; }
        caption.report-caption { text-align: left; font-size: 11px; font-weight: bold; padding: 4px 0; }
        th { background: #eeeeee; text-align: left; }
        th, td { border-bottom: 1px solid #ddd; padding: 3px 4px; }
        .right-align { text-align: right; }
        tr.report-annex td { background: #e6e6e6; }
        tr.report-total td { border-top: 1px solid #888; }
    </style>
</head>
<body>

    @php
        $money = fn ($value) => number_format((float) $value, 2, ',', '.');
    @endphp

    <div class="header">
        <h1>Relatório de mensalidades e quotas por associado</h1>
        <p>{{ config('app.name') }} — gerado em {{ now()->format('d/m/Y H:i') }}</p>
        <p>
            <strong>Total quotas:</strong> {{ number_format($totals['quotas'], 0, ',', '.') }}
            &nbsp;&nbsp;
            @if($isAproctec)
                <strong>Total taxa administrativa:</strong> R$ {{ $money($totals['admintax']) }}
            @else
                <strong>Total mensalidades:</strong> R$ {{ $money($totals['monthly']) }}
            @endif
        </p>
    </div>

    @forelse($associates as $item)
        @include('report.partials.monthly-quota-table', ['item' => $item])
    @empty
        <p>Nenhum registro encontrado.</p>
    @endforelse

</body>
</html>
