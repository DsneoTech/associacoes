@extends('layouts.app')

@section('content')

<div class="container">

    <h4>Eventos cadastrados</h4>
    <p>Veja todos os eventos cadastrados até o momento.</p>

    <div class="card-panel">

        <div class="row">

            <div class="input-field col s12 m5">

                <input
                    id="search"
                    type="search"
                    value="{{ $filters['search'] ?? '' }}"
                    placeholder="Pesquisar por título, responsável ou associado"
                >

            </div>

            <div class="col s12 m7 right-align" style="margin-top:15px;">

                <a
                    href="{{ route('event.create') }}"
                    class="btn green"
                >
                    <i class="material-icons left">add</i>
                    Cadastrar
                </a>

            </div>

        </div>

        <div id="event-table-container">
            @include('event.partials.table')
        </div>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    let timer = null;

    const search = document.getElementById('search');
    const container = document.getElementById('event-table-container');

    search.addEventListener('input', function () {
        clearTimeout(timer);

        const value = this.value;

        timer = setTimeout(function () {
            loadEvents(
                `{{ route('event.index') }}?search=${encodeURIComponent(value)}`
            );
        }, 300);
    });

    document.addEventListener('click', function (event) {
        const paginationLink = event.target.closest('.pagination a');

        if (!paginationLink) {
            return;
        }

        event.preventDefault();
        loadEvents(paginationLink.href);
    });

    function loadEvents(url) {
        fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(function (response) {
            return response.text();
        })
        .then(function (html) {
            container.innerHTML = html;
        });
    }
});
</script>

@endsection