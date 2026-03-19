<div class="card-panel">

    <table class="striped responsive-table">

        <thead>
            <tr>
                <th>ID</th>
                <th>Descrição</th>
                <th width="150">Ações</th>
            </tr>
        </thead>

        <tbody>

            @forelse($marcas as $marca)
                <tr>
                    <td>{{ $marca->idMarcaVeiculo }}</td>

                    <td>{{ $marca->Descricao }}</td>

                    <td>
                        <div style="display:flex; gap:5px; align-items:center;">

                            {{-- VISUALIZAR --}}
                            <a href="{{ route('marca.show', $marca->idMarcaVeiculo) }}" class="btn-small blue">
                                <i class="material-icons">visibility</i>
                            </a>

                            {{-- EDITAR --}}
                            <a href="{{ route('marca.edit', $marca->idMarcaVeiculo) }}" class="btn-small orange">
                                <i class="material-icons">edit</i>
                            </a>

                            {{-- DELETAR --}}
                            <form action="{{ route('marca.destroy', $marca->idMarcaVeiculo) }}" method="POST" style="margin:0;">
                                @csrf
                                @method('DELETE')

                                <button 
                                    type="submit" 
                                    onclick="return confirm('Deseja desativar?')" 
                                    class="btn-small red">
                                    <i class="material-icons">delete</i>
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="center">
                        Nenhum registro encontrado
                    </td>
                </tr>
            @endforelse

        </tbody>

    </table>

    {{-- PAGINAÇÃO --}}
    <div class="center-align" style="margin-top:20px;">
        {{ $marcas->appends($filters)->links('vendor.pagination.default') }}
    </div>

</div>