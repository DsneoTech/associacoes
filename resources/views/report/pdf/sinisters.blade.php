@extends('report.pdf.layout')

@section('title', 'Relatório de sinistros')

@section('header')
    <p><strong>Total de sinistros:</strong> {{ count($sinisters) }}</p>
@endsection

@section('content')

    <table>

        <thead>
            <tr>
                <th>Nº</th>
                <th>Nome do associado</th>
                <th>Data do sinistro</th>
                <th>Data inicial</th>
                <th>Data final</th>
            </tr>
        </thead>

        <tbody>

            @forelse($sinisters as $sinister)

                <tr>
                    <td>{{ $sinister['id'] }}</td>
                    <td>{{ $sinister['associate'] ?: '-' }}</td>
                    <td>{{ $sinister['datesinister'] ?? '-' }}</td>
                    <td>{{ $sinister['datei'] ?? '-' }}</td>
                    <td>{{ $sinister['datef'] ?? 'Não finalizado' }}</td>
                </tr>

                @if(count($sinister['boards']))
                    <tr class="sub">
                        <td colspan="3"></td>
                        <td><strong>Placa</strong></td>
                        <td><strong>Chassi</strong></td>
                    </tr>

                    @foreach($sinister['boards'] as $board)
                        <tr class="sub">
                            <td colspan="3"></td>
                            <td>{{ $board['board'] ?: '-' }}</td>
                            <td>{{ $board['frame'] ?: '-' }}</td>
                        </tr>
                    @endforeach
                @endif

            @empty

                <tr>
                    <td colspan="5" class="center">Nenhum sinistro encontrado.</td>
                </tr>

            @endforelse

        </tbody>

    </table>

@endsection
