<table class="striped responsive-table">

    <thead>
        <tr>
            <th>ID</th>
            <th>Descrição</th>
            <th>Status</th>
            <th width="180">Ações</th>
        </tr>
    </thead>

    <tbody>

        @forelse($rubricas as $item)
            <tr>

                <td>{{ $item->idRubrica }}</td>

                <td>{{ $item->Descricao }}</td>

                {{-- STATUS --}}
                <td>
                    @if($item->Status == 1)
                        <span class="green-text">Ativo</span>
                    @else
                        <span class="red-text">Inativo</span>
                    @endif
                </td>

                <td>
                    <div style="display:flex; gap:5px;">

                        {{-- VISUALIZAR --}}
                        <a href="{{ route('rubrica.show', $item->idRubrica) }}" class="btn-small blue">
                            <i class="material-icons">visibility</i>
                        </a>

                        {{-- EDITAR --}}
                        <a href="{{ route('rubrica.edit', $item->idRubrica) }}" class="btn-small orange">
                            <i class="material-icons">edit</i>
                        </a>

                        @if($item->Status == 1)
                            {{-- DESATIVAR --}}
                            <form action="{{ route('rubrica.delete', $item->idRubrica) }}" method="POST">
                                @csrf
                                @method('DELETE')

                                <button onclick="return confirm('Deseja desativar?')" class="btn-small red">
                                    <i class="material-icons">delete</i>
                                </button>
                            </form>
                        @else
                            {{-- ATIVAR --}}
                            <form action="{{ route('rubrica.undo', $item->idRubrica) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <button onclick="return confirm('Deseja ativar?')" class="btn-small green">
                                    <i class="material-icons">check</i>
                                </button>
                            </form>
                        @endif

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
    {{ $rubricas->appends($filters ?? [])->links('vendor.pagination.default') }}
</div>