<table class="striped responsive-table">

    <thead>
        <tr>
            <th>Nº</th>
            <th>Descrição</th>
            <th>Tipo</th>
            <th>Data lançamento</th>
            <th class="right-align">Total R$</th>
            <th class="center">Parcelas quitadas</th>
            <th width="150">Ações</th>
        </tr>
    </thead>

    <tbody>

        @forelse($entries as $entry)

            <tr>

                <td>{{ $entry->idrelease }}</td>

                <td>{{ $entry->generaldescription ?: '-' }}</td>

                <td>
                    @if((int) $entry->typerelease === 1)
                        <span class="green-text">{{ $entryTypes[1] }}</span>
                    @elseif((int) $entry->typerelease === 2)
                        <span class="red-text">{{ $entryTypes[2] }}</span>
                    @else
                        -
                    @endif
                </td>

                <td>{{ $entry->daterelease ?? '-' }}</td>

                <td class="right-align">
                    {{ number_format($entry->totalrelease, 2, ',', '.') }}
                </td>

                <td class="center">
                    <strong>{{ $entry->totalquitparcels }}/{{ $entry->totalparcels }}</strong>

                    @if($entry->quit)
                        <i class="material-icons tiny green-text" title="Todas quitadas">done</i>
                    @else
                        <i class="material-icons tiny blue-text" title="Em aberto">cached</i>
                    @endif
                </td>

                <td>

                    <div style="display:flex; gap:5px;">

                        @if(Route::has('entry.show'))
                            <a
                                href="{{ route('entry.show', $entry->idrelease) }}"
                                class="btn-small blue"
                                title="Visualizar"
                            >
                                <i class="material-icons">visibility</i>
                            </a>
                        @endif

                        @if(Route::has('entry.edit'))
                            <a
                                href="{{ route('entry.edit', $entry->idrelease) }}"
                                class="btn-small orange"
                                title="Editar"
                            >
                                <i class="material-icons">edit</i>
                            </a>
                        @endif

                        <form
                            method="POST"
                            action="{{ route('entry.destroy', $entry->idrelease) }}"
                            style="margin:0;"
                        >
                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="btn-small red"
                                title="Desativar"
                                onclick="return confirm('Deseja desativar este lançamento?')"
                            >
                                <i class="material-icons">delete</i>
                            </button>

                        </form>

                    </div>

                </td>

            </tr>

        @empty

            <tr>
                <td colspan="7" class="center">
                    Nenhum lançamento encontrado.
                </td>
            </tr>

        @endforelse

    </tbody>

</table>

<div class="center-align" style="margin-top:20px;">
    {{ $entries->appends($filters)->links('vendor.pagination.default') }}
</div>
