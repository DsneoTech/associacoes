@extends('report.pdf.layout')

@section('title', 'Relatório de mensalidades simplificado')

@section('content')

    <table>

        <thead>
            <tr>
                <th width="60">Código</th>
                <th>Associado</th>
                <th class="right-align" width="110">Mensalidade R$</th>
            </tr>
        </thead>

        <tbody>

            @forelse($associates as $item)
                <tr>
                    <td>{{ $item['id'] }}</td>
                    <td>{{ $item['associate'] ?: '-' }}</td>
                    <td class="right-align">{{ number_format($item['monthly'], 2, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="center">Nenhum associado encontrado.</td>
                </tr>
            @endforelse

            <tr class="total">
                <td></td>
                <td class="right-align">TOTAL</td>
                <td class="right-align">R$ {{ number_format($total, 2, ',', '.') }}</td>
            </tr>

        </tbody>

    </table>

@endsection
