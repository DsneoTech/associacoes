@extends('report.pdf.layout')

@section('title', 'Relatório de balancete financeiro')

@section('styles')
    .income { color: #1a4fbf; }
    .expense { color: #c62828; }
@endsection

@section('header')
    <p>
        <strong>Período (vencimento):</strong> {{ $filters['period'] }}
        &nbsp;&nbsp;<strong>Movimento:</strong> {{ $filters['movement'] ?? '-' }}
        &nbsp;&nbsp;<strong>Situação:</strong> {{ $filters['situation'] }}
    </p>
    <p>
        <strong>Rubrica:</strong> {{ $filters['rubric'] ?? '-' }}
        &nbsp;&nbsp;<strong>Sub rubrica:</strong> {{ $filters['subrubric'] ?? '-' }}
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
                    <td colspan="8" class="center">Nenhum lançamento encontrado para os filtros informados.</td>
                </tr>
            @endforelse

            <tr class="total">
                <td colspan="4">Total geral</td>
                <td class="right-align">{{ $money($totals['value']) }}</td>
                <td class="right-align">{{ $money($totals['mulct']) }}</td>
                <td class="right-align">{{ $money($totals['discount']) }}</td>
                <td class="right-align">{{ $money($totals['full']) }}</td>
            </tr>

        </tbody>

    </table>

@endsection
