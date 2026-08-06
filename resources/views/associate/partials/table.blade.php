<div class="card-panel">

    <table class="striped responsive-table">

        <thead>
            <tr>
                <th>ID</th>
                <th>Tipo</th>
                <th>Nome</th>
                <th>Documento</th>
                <th>Cidade</th>
                <th width="190">Ações</th>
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
                        @if($isPhysical)
                            <span class="blue-text">Pessoa Física</span>
                        @else
                            <span class="purple-text">Pessoa Jurídica</span>
                        @endif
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

                        <div style="display:flex; gap:5px; align-items:center;">

                            <a
                                href="{{ route('associate.show', $associate->idperson) }}"
                                class="btn-small blue"
                                title="Visualizar"
                            >
                                <i class="material-icons">visibility</i>
                            </a>

                            <a
                                href="{{ route('associate.edit', $associate->idperson) }}"
                                class="btn-small orange"
                                title="Editar"
                            >
                                <i class="material-icons">edit</i>
                            </a>

                            <button
                                type="button"
                                class="btn-small red open-disable-modal"
                                title="Desativar"
                                data-id="{{ $associate->idperson }}"
                                data-name="{{ $name }}"
                            >
                                <i class="material-icons">delete</i>
                            </button>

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

<div id="disable-associate-modal" class="modal">

    <form
        id="disable-associate-form"
        method="POST"
        action=""
    >
        @csrf
        @method('DELETE')

        <div class="modal-content">

            <h5>Desativar associado</h5>

            <p>
                Informe o motivo da desativação de
                <strong id="disable-associate-name"></strong>.
            </p>

            <div class="input-field">
                <textarea
                    id="description"
                    name="description"
                    class="materialize-textarea"
                    maxlength="200"
                    required
                ></textarea>

                <label for="description">
                    Motivo da desativação *
                </label>
            </div>

            <div class="input-field">

                <select name="type" required>
                    <option value="" disabled selected>
                        Selecione o tipo
                    </option>

                    <option value="3">
                        Solicitação do associado
                    </option>

                    <option value="4">
                        Inadimplência
                    </option>
                </select>

                <label>Tipo da desativação *</label>

            </div>

        </div>

        <div class="modal-footer">

            <button
                type="button"
                class="modal-close btn-flat"
            >
                Cancelar
            </button>

            <button
                type="submit"
                class="btn red"
            >
                <i class="material-icons left">person_off</i>
                Desativar
            </button>

        </div>

    </form>

</div>

<script>
(function () {
    const modalElement = document.getElementById('disable-associate-modal');

    if (!modalElement) {
        return;
    }

    const modal = M.Modal.init(modalElement);

    M.FormSelect.init(
        modalElement.querySelectorAll('select')
    );

    document
        .querySelectorAll('.open-disable-modal')
        .forEach(function (button) {
            button.addEventListener('click', function () {
                const id = this.dataset.id;
                const name = this.dataset.name;

                const form =
                    document.getElementById('disable-associate-form');

                form.action = `{{ url('/associate') }}/${id}`;

                document.getElementById(
                    'disable-associate-name'
                ).textContent = name;

                form.reset();

                M.updateTextFields();
                M.FormSelect.init(
                    modalElement.querySelectorAll('select')
                );

                modal.open();
            });
        });
})();
</script>