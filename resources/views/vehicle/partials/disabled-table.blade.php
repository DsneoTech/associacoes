<table class="striped responsive-table">

    <thead>
        <tr>
            <th>Placa</th>
            <th>Proprietário</th>
            <th>Tipo / Modelo</th>
            <th>Motorista</th>
            <th width="210">Ações</th>
        </tr>
    </thead>

    <tbody>

        @forelse($vehicles as $vehicle)

            @php
                $board = strtoupper($vehicle->board ?? '');

                $motorist = trim(
                    ($vehicle->motoristName ?? '')
                    . ' '
                    . ($vehicle->motoristLastname ?? '')
                );
            @endphp

            <tr>

                <td>
                    <strong>{{ $board ?: '-' }}</strong>
                </td>

                <td>
                    {{ $vehicle->namefull ?: 'Sem proprietário' }}

                    @if((int) $vehicle->typeperson !== 1 && $vehicle->rs)
                        <br>
                        <small>
                            Razão social: {{ $vehicle->rs }}
                        </small>
                    @endif
                </td>

                <td>
                    {{ $vehicle->descriptiontypevehicle }}

                    @if($vehicle->modelvehicle)
                        <br>
                        <small>{{ $vehicle->modelvehicle }}</small>
                    @endif
                </td>

                <td>
                    @if($motorist !== '')
                        {{ $motorist }}
                    @else
                        <span class="grey-text">Sem motorista</span>
                    @endif
                </td>

                <td>

                    <div style="display:flex; gap:5px; align-items:center; flex-wrap:wrap;">

                        <a
                            href="{{ route('vehicle.show', $vehicle->idvehicle) }}"
                            class="btn-small blue"
                            title="Visualizar"
                        >
                            <i class="material-icons">visibility</i>
                        </a>

                        @if($vehicle->idPessoaMotorist)
                            <button
                                type="button"
                                class="btn-small light-green darken-3 open-contacts-modal"
                                title="Contatos do motorista"
                                data-id="{{ $vehicle->idPessoaMotorist }}"
                                data-name="{{ $motorist }}"
                            >
                                <i class="material-icons">phone</i>
                            </button>
                        @endif

                        <button
                            type="button"
                            class="btn-small grey open-reason-modal"
                            title="Ver motivo"
                            data-id="{{ $vehicle->idvehicle }}"
                            data-board="{{ $board }}"
                        >
                            <i class="material-icons">info</i>
                        </button>

                        <form
                            method="POST"
                            action="{{ route('vehicle.restore', $vehicle->idvehicle) }}"
                            style="margin:0;"
                        >
                            @csrf
                            @method('PATCH')

                            <button
                                type="submit"
                                class="btn-small green"
                                title="Reativar"
                                onclick="return confirm('Deseja reativar este veículo?')"
                            >
                                <i class="material-icons">check</i>
                            </button>
                        </form>

                    </div>

                </td>

            </tr>

        @empty

            <tr>
                <td colspan="5" class="center">
                    Nenhum registro encontrado.
                </td>
            </tr>

        @endforelse

    </tbody>

</table>

<div class="center-align" style="margin-top:20px;">
    {{ $vehicles->appends($filters)->links('vendor.pagination.default') }}
</div>
