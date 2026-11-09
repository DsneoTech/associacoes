<table class="striped responsive-table">

    <thead>
        <tr>
            <th>Placa</th>
            <th>Proprietário</th>
            <th>Tipo / Modelo</th>
            <th>Motorista</th>
            <th width="250">Ações</th>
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

                $annexes = collect($vehicle->annex ?? [])
                    ->map(function ($annex) {
                        return [
                            'board' => strtoupper($annex->board ?? ''),
                            'type' => $annex->descriptiontypevehicle ?? '',
                        ];
                    })
                    ->values();
            @endphp

            <tr>

                <td>
                    <strong>{{ $board ?: '-' }}</strong>

                    @if($annexes->isNotEmpty())
                        <br>
                        <small class="grey-text">
                            {{ $annexes->count() }}
                            {{ $annexes->count() === 1 ? 'veículo relacionado' : 'veículos relacionados' }}
                        </small>
                    @endif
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

                        <a
                            href="{{ route('vehicle.edit', $vehicle->idvehicle) }}"
                            class="btn-small orange"
                            title="Editar"
                        >
                            <i class="material-icons">edit</i>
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
                            class="btn-small teal open-annex-modal"
                            title="Veículos relacionados"
                            data-board="{{ $board }}"
                            data-annexes="{{ $annexes->toJson() }}"
                        >
                            <i class="material-icons">link</i>
                        </button>

                        {{-- FICHA VISTORIA --}}
                        <form
                            method="POST"
                            action="{{ route('overhaul.pre-registration', $vehicle->idvehicle) }}"
                            target="_blank"
                            style="display:inline;"
                        >
                            @csrf

                            <button
                                type="submit"
                                class="btn-small grey"
                                title="Gerar ficha de vistoria"
                            >
                                <i class="material-icons">assignment</i>
                            </button>
                        </form>

                        {{-- FICHA CADASTRAL (rota ainda não implementada) --}}
                        @if(Route::has('vehicle.registration.pdf'))
                            <a
                                href="{{ route('vehicle.registration.pdf', $vehicle->idvehicle) }}"
                                target="_blank"
                                class="btn-small grey darken-1"
                                title="Ficha cadastral"
                            >
                                <i class="material-icons">account_box</i>
                            </a>
                        @endif

                        <button
                            type="button"
                            class="btn-small red open-disable-modal"
                            title="Desativar"
                            data-id="{{ $vehicle->idvehicle }}"
                            data-board="{{ $board }}"
                        >
                            <i class="material-icons">delete</i>
                        </button>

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
