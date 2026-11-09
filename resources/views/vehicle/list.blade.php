@extends('layouts.app')

@section('content')

<div class="container">

    <h4>Veículos cadastrados</h4>
    <p>Veja todos os veículos cadastrados até o momento.</p>

    <div class="card-panel">

        <div class="row">

            <div class="input-field col s12 m5">
                <input
                    id="search"
                    type="search"
                    value="{{ $filters['search'] ?? '' }}"
                    placeholder="Pesquisar por placa, chassi, renavam, proprietário, modelo ou motorista"
                >
            </div>

            <div class="col s12 m7 right-align" style="margin-top:15px;">

                <a
                    href="{{ route('vehicle.disabled') }}"
                    class="btn grey"
                >
                    <i class="material-icons left">block</i>
                    Desativados
                </a>

                <a
                    href="{{ route('vehicle.create') }}"
                    class="btn green"
                >
                    <i class="material-icons left">add</i>
                    Cadastrar
                </a>

            </div>

        </div>

        <div id="vehicle-table-container">
            @include('vehicle.partials.table')
        </div>

    </div>

</div>


{{-- MODAL DESATIVAÇÃO --}}
<div id="disable-vehicle-modal" class="modal">

    <form
        id="disable-vehicle-form"
        method="POST"
        action=""
    >
        @csrf
        @method('DELETE')

        <div class="modal-content">

            <h5>Desativar veículo</h5>

            <p>
                Informe o motivo da desativação do veículo
                <strong id="disable-vehicle-board"></strong>.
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
                <i class="material-icons left">block</i>
                Desativar
            </button>

        </div>

    </form>

</div>


@include('vehicle.partials.motorist-contacts-modal')


{{-- MODAL VEÍCULOS RELACIONADOS --}}
<div id="annex-vehicle-modal" class="modal">

    <div class="modal-content">

        <h5>Veículos relacionados</h5>

        <p class="grey-text">
            Veículo principal:
            <strong id="annex-vehicle-board"></strong>
        </p>

        <table class="striped" id="annex-vehicle-table">
            <thead>
                <tr>
                    <th>Placa</th>
                    <th>Tipo veículo</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>

        <p class="center grey-text" id="annex-vehicle-empty">
            Nenhum veículo relacionado.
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
    let timer = null;

    const searchInput = document.getElementById('search');
    const tableContainer = document.getElementById('vehicle-table-container');

    const disableModalElement = document.getElementById('disable-vehicle-modal');
    const disableModal = M.Modal.init(disableModalElement);
    const disableForm = document.getElementById('disable-vehicle-form');

    const annexModalElement = document.getElementById('annex-vehicle-modal');
    const annexModal = M.Modal.init(annexModalElement);

    /*
    |--------------------------------------------------------------------------
    | PESQUISA
    |--------------------------------------------------------------------------
    */

    searchInput?.addEventListener('input', function () {
        clearTimeout(timer);

        const value = this.value;

        timer = setTimeout(function () {
            loadData(
                `{{ route('vehicle.index') }}?search=${encodeURIComponent(value)}`
            );
        }, 300);
    });

    /*
    |--------------------------------------------------------------------------
    | AÇÕES DA TABELA (delegação: funciona após recarregar via AJAX)
    |--------------------------------------------------------------------------
    */

    document.addEventListener('click', function (event) {
        const paginationLink = event.target.closest('.pagination a');

        if (paginationLink) {
            event.preventDefault();

            if (paginationLink.getAttribute('href') !== '#!') {
                loadData(paginationLink.href);
            }

            return;
        }

        const disableButton = event.target.closest('.open-disable-modal');

        if (disableButton) {
            openDisableModal(disableButton.dataset);
            return;
        }

        const annexButton = event.target.closest('.open-annex-modal');

        if (annexButton) {
            openAnnexModal(annexButton.dataset);
        }
    });

    function openDisableModal(data) {
        disableForm.reset();
        disableForm.action = `{{ url('/vehicle') }}/${data.id}`;

        document.getElementById('disable-vehicle-board').textContent = data.board;

        M.updateTextFields();
        disableModal.open();
    }

    function openAnnexModal(data) {
        const annexes = JSON.parse(data.annexes || '[]');
        const tbody = document.querySelector('#annex-vehicle-table tbody');

        document.getElementById('annex-vehicle-board').textContent = data.board;

        tbody.innerHTML = '';

        annexes.forEach(function (annex) {
            const row = document.createElement('tr');
            const board = document.createElement('td');
            const type = document.createElement('td');

            board.textContent = annex.board;
            type.textContent = annex.type;

            row.appendChild(board);
            row.appendChild(type);
            tbody.appendChild(row);
        });

        document.getElementById('annex-vehicle-table').style.display =
            annexes.length ? '' : 'none';

        document.getElementById('annex-vehicle-empty').style.display =
            annexes.length ? 'none' : '';

        annexModal.open();
    }

    function loadData(url) {
        fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(function (response) {
            if (!response.ok) {
                throw new Error('Erro ao carregar veículos.');
            }

            return response.text();
        })
        .then(function (html) {
            tableContainer.innerHTML = html;
        })
        .catch(function () {
            M.toast({
                html: 'Erro ao carregar veículos.',
                classes: 'red'
            });
        });
    }
});
</script>

@endsection

@if(session('success'))
<script>
document.addEventListener('DOMContentLoaded', function () {
    M.toast({
        html: @json(session('success')),
        classes: 'green',
        displayLength: 4000
    });
});
</script>
@endif

@if(session('error'))
<script>
document.addEventListener('DOMContentLoaded', function () {
    M.toast({
        html: @json(session('error')),
        classes: 'red',
        displayLength: 4000
    });
});
</script>
@endif

@if($errors->any())
<script>
document.addEventListener('DOMContentLoaded', function () {
    M.toast({
        html: @json($errors->first()),
        classes: 'red',
        displayLength: 4000
    });
});
</script>
@endif
