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

            @forelse($typeVehicles as $typeVehicle)

                <tr>

                    <td>{{ $typeVehicle->idTipoVeiculo }}</td>

                    <td>{{ $typeVehicle->Descricao }}</td>

                    <td>

                        <div style="display:flex; gap:5px;">

                            <a href="{{ route('typevehicle.show', $typeVehicle->idTipoVeiculo) }}"
                               class="btn-small blue">
                                <i class="material-icons">visibility</i>
                            </a>

                            <a href="{{ route('typevehicle.edit', $typeVehicle->idTipoVeiculo) }}"
                               class="btn-small orange">
                                <i class="material-icons">edit</i>
                            </a>

                            <form action="{{ route('typevehicle.destroy', $typeVehicle->idTipoVeiculo) }}"
                                  method="POST">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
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

    <div class="center-align" style="margin-top:20px;">

        {{ $typeVehicles->appends($filters)->links('vendor.pagination.default') }}

    </div>

</div>