@extends('layouts.app')

@section('content')

<div class="container">

    <h4>Associados desativados</h4>
    <p>Veja todos os associados desativados até o momento.</p>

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
                    href="{{ route('associate.index') }}"
                    class="btn grey"
                >
                    <i class="material-icons left">arrow_back</i>
                    Voltar para ativos
                </a>

            </div>

        </div>

        <div id="disabled-table-container">
            @include('associate.partials.disabled-table')
        </div>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    let timer = null;

    const searchInput = document.getElementById('search');

    searchInput?.addEventListener('keyup', function () {
        clearTimeout(timer);

        const value = this.value;

        timer = setTimeout(function () {
            loadData(
                `{{ route('associate.disabled') }}?search=${encodeURIComponent(value)}`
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
            document.getElementById(
                'disabled-table-container'
            ).innerHTML = html;
        })
        .catch(function () {
            M.toast({
                html: 'Erro ao carregar associados desativados.',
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