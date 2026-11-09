@extends('layouts.app')

@section('content')

@php
    $money = fn ($value) => $value === null || $value === ''
        ? '-'
        : number_format((float) $value, 2, ',', '.');
@endphp

<div class="container">

    <h4>Visualizar lançamento</h4>
    <p>Aqui você pode visualizar as informações do lançamento.</p>

    <div class="card-panel">

        <h5>Dados</h5>

        <div class="row">

            <div class="input-field col s12 m3">
                <input
                    type="text"
                    value="{{ $entryTypes[$entry->typerelease] ?? '-' }}"
                    readonly
                >
                <label class="active">Tipo de lançamento</label>
            </div>

            <div class="input-field col s12 m6">
                <input
                    type="text"
                    value="{{ $entry->generaldescription }}"
                    readonly
                >
                <label class="active">Descrição</label>
            </div>

            <div class="input-field col s12 m3">
                <input
                    type="text"
                    value="{{ $entry->daterelease ?? '-' }}"
                    readonly
                >
                <label class="active">Data lançamento</label>
            </div>

        </div>

        <div class="right-align">

            <a
                href="{{ route('entry.index') }}"
                class="btn grey"
            >
                <i class="material-icons left">arrow_back</i>
                Voltar
            </a>

            <a
                href="{{ route('entry.edit', $entry->idrelease) }}"
                class="btn orange"
            >
                <i class="material-icons left">edit</i>
                Editar
            </a>

        </div>

    </div>

    <div class="card-panel">

        <h5>Itens do lançamento</h5>

        <table class="striped responsive-table">

            <thead>
                <tr>
                    <th>Núm.</th>
                    <th>Rubrica</th>
                    <th>Sub rubrica</th>
                    <th>Movimentação</th>
                    <th>Vencimento</th>
                    <th>Pagamento</th>
                    <th class="right-align">Valor R$</th>
                    <th class="right-align">Multa R$</th>
                    <th class="right-align">Desconto R$</th>
                    <th>Situação</th>
                </tr>
            </thead>

            <tbody>

                @forelse($entry->items as $item)

                    <tr>
                        <td>{{ $item['paynumber'] ?: '-' }}</td>
                        <td>{{ $item['descriptionrubric'] ?: '-' }}</td>
                        <td>
                            {{ $item['descriptionsubrubric'] ?: '-' }}

                            @if($item['obs'])
                                <br>
                                <small class="grey-text">Obs.: {{ $item['obs'] }}</small>
                            @endif
                        </td>
                        <td>{{ $item['descriptionmovement'] ?: '-' }}</td>
                        <td>{{ $item['duedate'] ?? '-' }}</td>
                        <td>{{ $item['paydate'] ?? '-' }}</td>
                        <td class="right-align">{{ $money($item['value']) }}</td>
                        <td class="right-align">{{ $money($item['mulct']) }}</td>
                        <td class="right-align">{{ $money($item['discount']) }}</td>
                        <td>
                            @if($item['itemstatus'] === '2')
                                <span class="green-text">Quitado</span>
                            @else
                                <span class="blue-text">Em aberto</span>
                            @endif
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="10" class="center">
                            Nenhum item encontrado.
                        </td>
                    </tr>

                @endforelse

            </tbody>

            @if(count($entry->items))
                <tfoot>
                    <tr>
                        <th colspan="6" class="right-align">Total</th>
                        <th class="right-align">{{ $money($entry->total) }}</th>
                        <th colspan="3"></th>
                    </tr>
                </tfoot>
            @endif

        </table>

    </div>

</div>

@endsection

@if(session('success'))
<script>
document.addEventListener('DOMContentLoaded', function () {
    M.toast({
        html: @json(session('success')),
        classes: 'green',
        displayLength: 4000
    });
});
</script>
@endif

@if(session('error'))
<script>
document.addEventListener('DOMContentLoaded', function () {
    M.toast({
        html: @json(session('error')),
        classes: 'red',
        displayLength: 4000
    });
});
</script>
@endif
