<table class="striped responsive-table">

    <thead>
        <tr>
            <th>Nº</th>
            <th>Associado</th>
            <th>Placas</th>
            <th>Data do sinistro</th>
            <th>Situação</th>
            <th width="190">Ações</th>
        </tr>
    </thead>

    <tbody>

        @forelse($sinisters as $sinister)

            <tr>

                <td>{{ $sinister->idsinister }}</td>

                <td>
                    {{ $sinister->associate ?: '-' }}

                    @if((int) $sinister->typeperson !== 1 && $sinister->rs)
                        <br>
                        <small>{{ $sinister->rs }}</small>
                    @endif
                </td>

                <td>{{ $sinister->boards ? implode(', ', $sinister->boards) : '-' }}</td>

                <td>
                    {{ $sinister->datesinister ?? '-' }}

                    @if($sinister->finished)
                        <br>
                        <small>
                            Data final: {{ $sinister->datef }}
                        </small>
                    @endif
                </td>

                <td>
                    @if($sinister->finished)
                        <span class="red-text">
                            Encerrado
                        </span>
                    @else
                        <span class="green-text">
                            Em andamento
                        </span>
                    @endif
                </td>

                <td>

                    <div style="display:flex; gap:5px;">

                        @if(Route::has('sinister.show'))
                            <a
                                href="{{ route('sinister.show', $sinister->idsinister) }}"
                                class="btn-small blue"
                                title="Visualizar"
                            >
                                <i class="material-icons">visibility</i>
                            </a>
                        @endif

                        @if(!$sinister->finished)

                            @if(Route::has('sinister.edit'))
                                <a
                                    href="{{ route('sinister.edit', $sinister->idsinister) }}"
                                    class="btn-small orange"
                                    title="Editar"
                                >
                                    <i class="material-icons">edit</i>
                                </a>
                            @endif

                            @if(Route::has('sinister.show') && Route::has('sinister.progress.store'))
                                <a
                                    href="{{ route('sinister.show', $sinister->idsinister) }}#new-progress"
                                    class="btn-small green"
                                    title="Cadastrar andamento"
                                >
                                    <i class="material-icons">assignment</i>
                                </a>
                            @endif

                            <form
                                method="POST"
                                action="{{ route('sinister.destroy', $sinister->idsinister) }}"
                                style="margin:0;"
                            >
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="btn-small red"
                                    title="Desativar"
                                    onclick="return confirm('Deseja desativar este sinistro?')"
                                >
                                    <i class="material-icons">delete</i>
                                </button>

                            </form>

                        @endif

                    </div>

                </td>

            </tr>

        @empty

            <tr>
                <td colspan="6" class="center">
                    Nenhum sinistro encontrado.
                </td>
            </tr>

        @endforelse

    </tbody>

</table>

<div class="center-align" style="margin-top:20px;">
    {{ $sinisters->appends($filters)->links('vendor.pagination.default') }}
</div>
