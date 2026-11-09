{{-- MODAL CONTATOS DO MOTORISTA --}}
<div id="motorist-contacts-modal" class="modal">

    <div class="modal-content">

        <h5>
            Contatos do motorista
            <span id="motorist-contacts-name"></span>
        </h5>

        <div id="motorist-contacts-loading" class="progress">
            <div class="indeterminate"></div>
        </div>

        <table class="striped" id="motorist-contacts-table">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Contato</th>
                    <th>Cargo</th>
                    <th>Obs.</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>

        <p class="center grey-text" id="motorist-contacts-empty">
            Nenhum registro encontrado.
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
document.addEventListener('DOMContentLoaded', function () {
    const modalElement = document.getElementById('motorist-contacts-modal');
    const modal = M.Modal.init(modalElement);

    const table = document.getElementById('motorist-contacts-table');
    const tbody = table.querySelector('tbody');
    const loading = document.getElementById('motorist-contacts-loading');
    const empty = document.getElementById('motorist-contacts-empty');

    function show(element, visible) {
        element.style.display = visible ? '' : 'none';
    }

    function cell(text) {
        const td = document.createElement('td');
        td.textContent = text || '-';
        return td;
    }

    /*
    | Delegação: funciona também após recarregar a tabela via AJAX.
    */
    document.addEventListener('click', function (event) {
        const button = event.target.closest('.open-contacts-modal');

        if (!button) {
            return;
        }

        document.getElementById('motorist-contacts-name').textContent =
            button.dataset.name;

        tbody.innerHTML = '';
        show(loading, true);
        show(table, false);
        show(empty, false);

        modal.open();

        fetch(
            `{{ url('/vehicle/motorist') }}/${button.dataset.id}/contacts`,
            {
                headers: {
                    'Accept': 'application/json'
                }
            }
        )
        .then(function (response) {
            if (!response.ok) {
                throw new Error('Erro ao buscar contatos do motorista.');
            }

            return response.json();
        })
        .then(function (data) {
            const contacts = data.contacts || [];

            contacts.forEach(function (contact) {
                // TipoContato: 1 = telefone, 2 = e-mail
                const value = String(contact.typecontact) === '2'
                    ? contact.email
                    : contact.number;

                const row = document.createElement('tr');

                row.appendChild(cell(contact.name));
                row.appendChild(cell(value));
                row.appendChild(cell(contact.office));
                row.appendChild(cell(contact.obs));

                tbody.appendChild(row);
            });

            show(loading, false);
            show(table, contacts.length > 0);
            show(empty, contacts.length === 0);
        })
        .catch(function () {
            show(loading, false);
            show(empty, true);

            M.toast({
                html: 'Erro ao buscar contatos do motorista.',
                classes: 'red'
            });
        });
    });
});
</script>
