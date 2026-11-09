@forelse($associates as $index => $item)

    <div class="card-panel report-block" id="report-block-{{ $index }}">

        <div class="right-align">
            <button
                type="button"
                class="btn-flat btn-print-block"
                data-block="report-block-{{ $index }}"
                title="Imprimir este associado"
            >
                <i class="material-icons">print</i>
            </button>
        </div>

        <div class="report-block-content">
            @include('report.partials.monthly-quota-table', ['item' => $item])
        </div>

    </div>

@empty

    <div class="card-panel">
        <p class="center">Nenhum registro encontrado.</p>
    </div>

@endforelse

<div class="center-align" style="margin-top:20px;">
    {{ $associates->links('vendor.pagination.default') }}
</div>
