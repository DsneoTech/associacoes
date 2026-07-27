<div class="card-panel">

    <table class="striped responsive-table">

        <thead>
            <tr>
                <th>ID</th>
                <th>Descrição</th>
                <th>Habilitado</th>
                <th width="230">Ações</th>
            </tr>
        </thead>

        <tbody>

            @forelse($movements as $movement)

                <tr>
                    <td>{{ $movement->idmovement }}</td>

                    <td>{{ $movement->description }}</td>

                    <td>
                        @if((int) $movement->able === 1)
                            <span class="green-text">Sim</span>
                        @else
                            <span class="red-text">Não</span>
                        @endif
                    </td>

                    <td>
                        <div style="display:flex; gap:5px; align-items:center;">

                            <a
                                href="{{ route('movement.show', $movement->idmovement) }}"
                                class="btn-small blue">
                                <i class="material-icons">visibility</i>
                            </a>

                            @if((int) $movement->able === 1)

                                <form
                                    action="{{ route('movement.disable', $movement->idmovement) }}"
                                    method="POST"
                                    style="margin:0;">

                                    @csrf
                                    @method('PATCH')

                                    <button
                                        type="submit"
                                        onclick="return confirm('Deseja desabilitar este movimento?')"
                                        class="btn-small grey">
                                        <i class="material-icons">block</i>
                                    </button>

                                </form>

                            @else

                                <form
                                    action="{{ route('movement.enable', $movement->idmovement) }}"
                                    method="POST"
                                    style="margin:0;">

                                    @csrf
                                    @method('PATCH')

                                    <button
                                        type="submit"
                                        onclick="return confirm('Deseja habilitar este movimento?')"
                                        class="btn-small green">
                                        <i class="material-icons">check_circle</i>
                                    </button>

                                </form>

                            @endif

                            <a href="{{ route('movement.edit',$movement->idmovement) }}"
                            class="btn-small orange">

                                <i class="material-icons">
                                    edit
                                </i>

                            </a>

                            <form
                                action="{{ route('movement.destroy', $movement->idmovement) }}"
                                method="POST"
                                style="margin:0;">

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    onclick="return confirm('Deseja desativar este movimento?')"
                                    class="btn-small red">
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
        {{ $movements->appends($filters)->links('vendor.pagination.default') }}
    </div>

</div>