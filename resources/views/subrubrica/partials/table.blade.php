<table class="striped responsive-table">

    <thead>
        <tr>
            <th>ID</th>
            <th>Rúbrica</th>
            <th>Descrição</th>
            <th width="150">Ações</th>
        </tr>
    </thead>

    <tbody>

        @forelse($subrubricas as $item)
            <tr>

                <td>{{ $item->idSubRubrica }}</td>

                <td>{{ $item->rubrica->Descricao ?? '-' }}</td>

                <td>{{ $item->Descricao }}</td>

                <td>
                    <div style="display:flex; gap:5px;">

                        {{-- VISUALIZAR --}}
                        <a href="{{ route('subrubrica.show', $item->idSubRubrica) }}" class="btn-small blue">
                            <i class="material-icons">visibility</i>
                        </a>

                        {{-- EDITAR --}}
                        <a href="{{ route('subrubrica.edit', $item->idSubRubrica) }}" class="btn-small orange">
                            <i class="material-icons">edit</i>
                        </a>

                        {{-- EXCLUIR --}}
                        <form action="{{ route('subrubrica.destroy', $item->idSubRubrica) }}" method="POST" style="margin:0;">
                            @csrf
                            @method('DELETE')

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
    {{ $subrubricas->appends($filters)->links('vendor.pagination.default') }}
</div>