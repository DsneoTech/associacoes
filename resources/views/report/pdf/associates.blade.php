@extends('report.pdf.layout')

@section('title', 'Relatório de associados')

@section('header')
    <p><strong>Total de associados:</strong> {{ count($associates) }}</p>
@endsection

@section('content')

    <table>

        <thead>
            <tr>
                @foreach($columns as $label)
                    <th>{{ $label }}</th>
                @endforeach
            </tr>
        </thead>

        <tbody>
            @forelse($associates as $associate)
                <tr>
                    @foreach($columns as $key => $label)
                        <td>
                            @php $value = $associate[$key]; @endphp
                            @if(is_array($value))
                                {!! $value ? implode('<br>', array_map('e', $value)) : '-' !!}
                            @else
                                {{ $value !== '' ? $value : '-' }}
                            @endif
                        </td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($columns) }}" class="center">Nenhum associado encontrado.</td>
                </tr>
            @endforelse
        </tbody>

    </table>

@endsection
