{{-- Tabela de um associado. Variáveis: $item, $isAproctec --}}
@php
    $money = fn ($value) => number_format((float) $value, 2, ',', '.');
@endphp

<table class="report-table striped">

    <caption class="report-caption">
        {{ $item['associate'] }}
        @if($item['associate'] !== $item['fullname'])
            <br><small>{{ $item['fullname'] }}</small>
        @endif
    </caption>

    <thead>
        <tr>
            <th>Placa</th>
            <th>Marca</th>
            <th>Modelo</th>
            <th>Ano/Modelo</th>
            <th>Cód. Fipe</th>
            @if($isAproctec)
                <th class="right-align">Tx. adm. R$</th>
            @else
                <th class="right-align">Mensalidade R$</th>
            @endif
            <th class="right-align">Quota</th>
        </tr>
    </thead>

    <tbody>

        @foreach($item['vehicles'] as $vehicle)

            @foreach(array_merge([$vehicle], $vehicle['annex']) as $row)

                <tr class="{{ $loop->first ? '' : 'report-annex' }}">
                    <td>{{ $row['board'] }}</td>
                    <td>{{ $row['brandvehicle'] }}</td>
                    <td>{{ $row['modelvehicle'] }}</td>
                    <td>{{ $row['year'] ?: '-' }}</td>
                    <td>{{ $row['codfipe'] ?: 'S/ Cód.' }}</td>
                    @if($isAproctec)
                        <td class="right-align">{{ filled($row['admintax']) ? $money($row['admintax']) : 'S/ Taxa' }}</td>
                    @else
                        <td class="right-align">{{ $money($row['monthly']) }}</td>
                    @endif
                    <td class="right-align">{{ $row['quota'] }}</td>
                </tr>

            @endforeach

        @endforeach

        <tr class="report-total">
            <td colspan="5" class="right-align"><strong>TOTAL</strong></td>
            <td class="right-align">
                <strong>{{ $money($isAproctec ? $item['totaladmintax'] : $item['totalmonthly']) }}</strong>
            </td>
            <td class="right-align"><strong>{{ $item['totalquotas'] }}</strong></td>
        </tr>

    </tbody>

</table>
