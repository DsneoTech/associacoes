@extends('report.pdf.layout')

@section('title', $title ?? 'Relatório de veículos')

@section('header')
    <p><strong>Total de veículos:</strong> {{ count($vehicles) }}</p>
@endsection

@section('content')

    <table>

        <thead>
            <tr>
                @foreach($columns as $key => $label)
                    <th class="{{ $key === 'price' ? 'right-align' : '' }}">{{ $label }}</th>
                @endforeach
            </tr>
        </thead>

        <tbody>
            @forelse($vehicles as $vehicle)
                <tr>
                    @foreach($columns as $key => $label)
                        @if($key === 'price')
                            <td class="right-align">{{ $vehicle[$key] === null ? '-' : number_format($vehicle[$key], 2, ',', '.') }}</td>
                        @else
                            <td>{{ $vehicle[$key] !== '' ? $vehicle[$key] : '-' }}</td>
                        @endif
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($columns) }}" class="center">Nenhum veículo encontrado.</td>
                </tr>
            @endforelse
        </tbody>

    </table>

@endsection
