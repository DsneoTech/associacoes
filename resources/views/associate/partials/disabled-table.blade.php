<div class="card-panel">

    <table class="striped responsive-table">

        <thead>
            <tr>
                <th>ID</th>
                <th>Tipo</th>
                <th>Nome</th>
                <th>Documento</th>
                <th>Cidade</th>
                <th width="170">Ações</th>
            </tr>
        </thead>

        <tbody>

            @forelse($associates as $associate)

                @php
                    $isPhysical = (int) $associate->typeperson === 1;

                    $name = $isPhysical
                        ? trim($associate->firstname . ' ' . $associate->lastname)
                        : $associate->firstname;

                    $document = $isPhysical
                        ? $associate->cpf
                        : $associate->cnpj;
                @endphp

                <tr>

                    <td>{{ $associate->idperson }}</td>

                    <td>
                        {{ $isPhysical ? 'Pessoa Física' : 'Pessoa Jurídica' }}
                    </td>

                    <td>
                        <strong>{{ $name }}</strong>

                        @if(!$isPhysical && $associate->rs)
                            <br>
                            <small>
                                Razão social: {{ $associate->rs }}
                            </small>
                        @endif
                    </td>

                    <td>{{ $document ?: '-' }}</td>

                    <td>
                        {{ $associate->cityname }}

                        @if($associate->uf)
                            - {{ $associate->uf }}
                        @endif
                    </td>

                    <td>

                        <div style="display:flex; gap:5px;">

                            <a
                                href="{{ route('associate.show', $associate->idperson) }}"
                                class="btn-small blue"
                                title="Visualizar"
                            >
                                <i class="material-icons">visibility</i>
                            </a>

                            <button
                                type="button"
                                class="btn-small grey open-reason-modal"
                                title="Ver motivo"
                                data-id="{{ $associate->idperson }}"
                                data-name="{{ $name }}"
                            >
                                <i class="material-icons">info</i>
                            </button>

                            <form
                                method="POST"
                                action="{{ route('associate.restore', $associate->idperson) }}"
                                style="margin:0;"
                            >
                                @csrf
                                @method('PATCH')

                                <button
                                    type="submit"
                                    class="btn-small green"
                                    title="Reativar"
                                    onclick="return confirm('Deseja reativar este associado?')"
                                >
                                    <i class="material-icons">check</i>
                                </button>
                            </form>

                        </div>

                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="6" class="center">
                        Nenhum registro encontrado.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

    <div class="center-align" style="margin-top:20px;">
        {{ $associates->appends($filters)->links('vendor.pagination.default') }}
    </div>

</div>

<div id="reason-modal" class="modal">

    <div class="modal-content">

        <h5>Motivo da desativação</h5>

        <p>
            Associado:
            <strong id="reason-associate-name"></strong>
        </p>

        <p>
            <strong>Data:</strong>
            <span id="reason-date">-</span>
        </p>

        <p>
            <strong>Motivo:</strong>
            <span id="reason-description">-</span>
        </p>

    </div>

    <div class="modal-footer">
        <button
            type="button"
            class="modal-close btn-flat"
        >
            Fechar
        </button>
    </div>

</div>

<script>
(function () {
    const modalElement = document.getElementById('reason-modal');

    if (!modalElement) {
        return;
    }

    const modal = M.Modal.init(modalElement);

    document
        .querySelectorAll('.open-reason-modal')
        .forEach(function (button) {
            button.addEventListener('click', function () {
                const id = this.dataset.id;
                const name = this.dataset.name;

                document.getElementById(
                    'reason-associate-name'
                ).textContent = name;

                document.getElementById(
                    'reason-date'
                ).textContent = 'Carregando...';

                document.getElementById(
                    'reason-description'
                ).textContent = 'Carregando...';

                modal.open();

                fetch(
                    `{{ url('/associate') }}/${id}/disable-reason`,
                    {
                        headers: {
                            'Accept': 'application/json'
                        }
                    }
                )
                .then(function (response) {
                    if (!response.ok) {
                        throw new Error(
                            'Motivo não encontrado.'
                        );
                    }

                    return response.json();
                })
                .then(function (reason) {
                    document.getElementById(
                        'reason-date'
                    ).textContent = reason.date || '-';

                    document.getElementById(
                        'reason-description'
                    ).textContent = reason.description || '-';
                })
                .catch(function () {
                    document.getElementById(
                        'reason-date'
                    ).textContent = '-';

                    document.getElementById(
                        'reason-description'
                    ).textContent =
                        'Motivo não encontrado.';
                });
            });
        });
})();
</script>