<table class="striped responsive-table">

    <thead>
        <tr>
            <th>ID</th>
            <th>Marca</th>
            <th>Descrição</th>
            <th width="150">Ações</th>
        </tr>
    </thead>

    <tbody>

        @forelse($modelos as $item)
            <tr>

                <td>{{ $item->idModeloVeiculo }}</td>

                <td>{{ $item->marca->Descricao ?? '-' }}</td>

                <td>{{ $item->Descricao }}</td>

                <td>
                    <div style="display:flex; gap:5px;">

                        <a href="{{ route('modelo.show',$item->idModeloVeiculo) }}" class="btn-small blue">
                            <i class="material-icons">visibility</i>
                        </a>

                        <a href="{{ route('modelo.edit',$item->idModeloVeiculo) }}" class="btn-small orange">
                            <i class="material-icons">edit</i>
                        </a>

                        <form action="{{ route('modelo.delete',$item->idModeloVeiculo) }}" method="GET" style="margin:0;">
                            <button onclick="return confirm('Deseja desativar?')" class="btn-small red">
                                <i class="material-icons">delete</i>
                            </button>
                        </form>

                    </div>
                </td>

            </tr>
        @empty
            <tr>
                <td colspan="4" class="center">
                    Nenhum registro encontrado
                </td>
            </tr>
        @endforelse

    </tbody>

</table>

<div class="center-align" style="margin-top:20px;">
    {{ $modelos->appends($filters)->links('vendor.pagination.default') }}
</div>