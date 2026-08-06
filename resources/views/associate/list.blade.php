@extends('layouts.app')

@section('content')

<div class="container">

    <h4>Associados cadastrados</h4>
    <p>Veja todos os associados cadastrados até o momento.</p>

    <div class="card-panel">

        <div class="row">

            <div class="input-field col s12 m5">
                <input
                    id="search"
                    type="search"
                    value="{{ $filters['search'] ?? '' }}"
                    placeholder="Pesquisar por nome, CPF, CNPJ ou e-mail"
                >
            </div>

            <div class="col s12 m7 right-align" style="margin-top:15px;">

                <a
                    href="{{ route('associate.disabled') }}"
                    class="btn grey"
                >
                    <i class="material-icons left">person_off</i>
                    Desativados
                </a>

                <a
                    href="{{ route('associate.create') }}"
                    class="btn green"
                >
                    <i class="material-icons left">person_add</i>
                    Cadastrar
                </a>

            </div>

        </div>

        <div id="table-container">
            @include('associate.partials.table')
        </div>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    let timer = null;

    const searchInput = document.getElementById('search');
    const tableContainer = document.getElementById('table-container');

    searchInput?.addEventListener('keyup', function () {
        clearTimeout(timer);

        const value = this.value;

        timer = setTimeout(function () {
            loadData(
                `{{ route('associate.index') }}?search=${encodeURIComponent(value)}`
            );
        }, 300);
    });

    document.addEventListener('click', function (event) {
        const link = event.target.closest('.pagination a');

        if (!link) {
            return;
        }

        event.preventDefault();
        loadData(link.href);
    });

    function loadData(url) {
        fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(function (response) {
            if (!response.ok) {
                throw new Error('Erro ao carregar associados.');
            }

            return response.text();
        })
        .then(function (html) {
            tableContainer.innerHTML = html;
        })
        .catch(function () {
            M.toast({
                html: 'Erro ao carregar associados.',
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