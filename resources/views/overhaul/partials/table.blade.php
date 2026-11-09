<table class="striped responsive-table">

    <thead>
        <tr>
            <th>Nº</th>
            <th>Placa</th>
            <th>Vistoriador</th>
            <th>Tipo da inspeção</th>
            <th>Data</th>
            <th width="80">Ações</th>
        </tr>
    </thead>

    <tbody>

        @forelse($inspections as $inspection)

            <tr>

                <td>{{ $inspection->idinspection }}</td>

                <td>{{ strtoupper($inspection->board ?? '') ?: '-' }}</td>

                <td>{{ $inspection->lecturer ?: 'Vistoriador não informado' }}</td>

                <td>{{ $inspection->descriptioninspection ?: '-' }}</td>

                <td>
                    {{ $inspection->date ? \Carbon\Carbon::parse($inspection->date)->format('d/m/Y') : '-' }}
                </td>

                <td>
                    <a
                        href="{{ route('overhaul.show', $inspection->idinspection) }}"
                        class="btn-small blue"
                        title="Visualizar"
                    >
                        <i class="material-icons">visibility</i>
                    </a>
                </td>

            </tr>

        @empty

            <tr>
                <td colspan="6" class="center">
                    Nenhuma vistoria encontrada.
                </td>
            </tr>

        @endforelse

    </tbody>

</table>

<div class="center-align" style="margin-top:20px;">
    {{ $inspections->appends($filters)->links('vendor.pagination.default') }}
</div>
