@extends('layouts.app')

@section('content')

<div class="container">

    <h4>Veículos desativados</h4>
    <p>Veja todos os veículos desativados até o momento.</p>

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
                    href="{{ route('vehicle.index') }}"
                    class="btn grey"
                >
                    <i class="material-icons left">arrow_back</i>
                    Voltar para ativos
                </a>

            </div>

        </div>

        <div id="disabled-table-container">
            @include('vehicle.partials.disabled-table')
        </div>

    </div>

</div>


@include('vehicle.partials.motorist-contacts-modal')


{{-- MODAL MOTIVO DA DESATIVAÇÃO --}}
<div id="reason-modal" class="modal">

    <div class="modal-content">

        <h5>Motivo da desativação</h5>

        <p>
            Veículo:
            <strong id="reason-vehicle-board"></strong>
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
document.addEventListener('DOMContentLoaded', function () {
    let timer = null;

    const searchInput = document.getElementById('search');
    const tableContainer = document.getElementById('disabled-table-container');

    const reasonModal = M.Modal.init(
        document.getElementById('reason-modal')
    );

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
                `{{ route('vehicle.disabled') }}?search=${encodeURIComponent(value)}`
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

        const reasonButton = event.target.closest('.open-reason-modal');

        if (reasonButton) {
            openReasonModal(reasonButton.dataset);
        }
    });

    function openReasonModal(data) {
        const date = document.getElementById('reason-date');
        const description = document.getElementById('reason-description');

        document.getElementById('reason-vehicle-board').textContent = data.board;

        date.textContent = 'Carregando...';
        description.textContent = 'Carregando...';

        reasonModal.open();

        fetch(
            `{{ url('/vehicle') }}/${data.id}/disable-reason`,
            {
                headers: {
                    'Accept': 'application/json'
                }
            }
        )
        .then(function (response) {
            if (!response.ok) {
                throw new Error('Motivo não encontrado.');
            }

            return response.json();
        })
        .then(function (reason) {
            date.textContent = reason.date || '-';
            description.textContent = reason.description || '-';
        })
        .catch(function () {
            date.textContent = '-';
            description.textContent = 'Motivo não encontrado.';
        });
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
                html: 'Erro ao carregar veículos desativados.',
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
