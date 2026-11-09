@extends('report.pdf.layout')

@section('title', 'Relatório de fluxo de caixa')

@section('styles')
    .income { color: #1a4fbf; }
    .expense { color: #c62828; }
@endsection

@section('header')
    <p>
        <strong>Período (quitação):</strong> {{ $filters['period'] }}
        &nbsp;&nbsp;<strong>Movimento:</strong> {{ $filters['movement'] ?? '-' }}
    </p>
@endsection

@section('content')

    @php
        $money = fn ($value) => number_format((float) $value, 2, ',', '.');
    @endphp

    <table>

        <thead>
            <tr>
                <th>Data</th>
                <th>Data quitação</th>
                <th>Sub rubrica</th>
                <th>Descrição</th>
                <th>N. parcela</th>
                <th class="right-align">Valor R$</th>
                <th class="right-align">Multa R$</th>
                <th class="right-align">Desconto R$</th>
                <th class="right-align">Total R$</th>
            </tr>
        </thead>

        <tbody>

            @forelse($items as $item)
                <tr>
                    <td>{{ $item['duedate'] ?? '-' }}</td>
                    <td>{{ $item['paydate'] ?? '-' }}</td>
                    <td>{{ $item['description'] }}</td>
                    <td>{{ $item['generaldescription'] }}</td>
                    <td>{{ $item['paynumber'] ?: '-' }}</td>
                    <td class="right-align">{{ $money($item['value']) }}</td>
                    <td class="right-align">{{ $money($item['mulct']) }}</td>
                    <td class="right-align">{{ $money($item['discount']) }}</td>
                    <td class="right-align {{ $item['income'] ? 'income' : 'expense' }}">
                        {{ $item['income'] ? '' : '- ' }}{{ $money($item['total']) }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="center">Nenhum valor quitado no período para esta movimentação.</td>
                </tr>
            @endforelse

            <tr class="total">
                <td colspan="5">Total geral</td>
                <td class="right-align">{{ $money($totals['value']) }}</td>
                <td class="right-align">{{ $money($totals['mulct']) }}</td>
                <td class="right-align">{{ $money($totals['discount']) }}</td>
                <td class="right-align {{ $totals['full'] >= 0 ? 'income' : 'expense' }}">{{ $money($totals['full']) }}</td>
            </tr>

        </tbody>

    </table>

@endsection
