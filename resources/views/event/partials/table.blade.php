<table class="striped responsive-table">

    <thead>
        <tr>
            <th>Título</th>
            <th>Associado</th>
            <th>Data</th>
            <th>Situação</th>
            <th width="190">Ações</th>
        </tr>
    </thead>

    <tbody>

        @forelse($events as $event)

            <tr>

                <td>
                    <strong>{{ $event->title }}</strong>

                    @if($event->responsible)
                        <br>
                        <small>
                            Responsável: {{ $event->responsible }}
                        </small>
                    @endif
                </td>

                <td>{{ $event->associate }}</td>

                <td>
                    {{ $event->dateevent }}

                    @if($event->finished)
                        <br>
                        <small>
                            Finalizado em {{ $event->datef }}
                        </small>
                    @endif
                </td>

                <td>
                    @if($event->finished)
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

                        <a
                            href="{{ route('event.show', $event->idevent) }}"
                            class="btn-small blue"
                            title="Visualizar"
                        >
                            <i class="material-icons">visibility</i>
                        </a>

                        @if(!$event->finished)

                            <a
                                href="{{ route('event.edit', $event->idevent) }}"
                                class="btn-small orange"
                                title="Editar"
                            >
                                <i class="material-icons">edit</i>
                            </a>

                            <a
                                href="{{ route('event.show', $event->idevent) }}#new-progress"
                                class="btn-small green"
                                title="Cadastrar andamento"
                            >
                                <i class="material-icons">assignment</i>
                            </a>

                            <form
                                method="POST"
                                action="{{ route('event.destroy', $event->idevent) }}"
                                style="margin:0;"
                            >
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="btn-small red"
                                    title="Desativar"
                                    onclick="return confirm('Deseja desativar este evento?')"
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
                <td colspan="5" class="center">
                    Nenhum evento encontrado.
                </td>
            </tr>

        @endforelse

    </tbody>

</table>

<div class="center-align" style="margin-top:20px;">
    {{ $events->appends($filters)->links('vendor.pagination.default') }}
</div>