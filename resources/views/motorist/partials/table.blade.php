<div class="card-panel">

    <table class="striped responsive-table">

        <thead>
            <tr>
                <th>ID Pessoa</th>
                <th>Nome</th>
                <th>Sobrenome</th>
                <th>CNH</th>
                <th>Veículo</th>
                <th width="170">Ações</th>
            </tr>
        </thead>

        <tbody>

            @forelse($motorists as $motorist)

                <tr>
                    <td>{{ $motorist->id }}</td>

                    <td>{{ $motorist->firstname }}</td>

                    <td>{{ $motorist->lastname }}</td>

                    <td>{{ $motorist->cnh }}</td>

                    <td>{{ $motorist->board }}</td>

                    <td>
                        <div style="display:flex; gap:5px; align-items:center;">

                            <a
                                href="{{ route('motorist.show', $motorist->id) }}"
                                class="btn-small blue">

                                <i class="material-icons">visibility</i>

                            </a>

                            <a
                                href="{{ route('motorist.edit', $motorist->id) }}"
                                class="btn-small orange">

                                <i class="material-icons">edit</i>

                            </a>

                            <form
                                action="{{ route('motorist.destroy', $motorist->id) }}"
                                method="POST"
                                style="margin:0;">

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    onclick="return confirm('Deseja desativar este motorista?')"
                                    class="btn-small red">

                                    <i class="material-icons">delete</i>

                                </button>

                            </form>

                        </div>
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="6" class="center">
                        Nenhum registro encontrado
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

    <div class="center-align" style="margin-top:20px;">

        {{ $motorists->appends($filters)->links('vendor.pagination.default') }}

    </div>

</div>