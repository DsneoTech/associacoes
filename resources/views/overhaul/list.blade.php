@extends('layouts.app')

@section('content')

<div class="container">

    <h4>Vistorias cadastradas</h4>
    <p>Veja todas as vistorias cadastradas até o momento.</p>

    <div class="card-panel">

        <div class="row">

            <div class="input-field col s12 m5">
                <input
                    id="search"
                    type="search"
                    value="{{ $filters['search'] ?? '' }}"
                    placeholder="Pesquisar por placa ou vistoriador"
                >
            </div>

        </div>

        <div id="overhaul-table-container">
            @include('overhaul.partials.table')
        </div>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    let timer = null;

    const search = document.getElementById('search');
    const container = document.getElementById('overhaul-table-container');

    search.addEventListener('input', function () {
        clearTimeout(timer);

        const value = this.value;

        timer = setTimeout(function () {
            loadInspections(
                `{{ route('overhaul.index') }}?search=${encodeURIComponent(value)}`
            );
        }, 300);
    });

    document.addEventListener('click', function (event) {
        const paginationLink = event.target.closest('.pagination a');

        if (!paginationLink || paginationLink.getAttribute('href') === '#!') {
            return;
        }

        event.preventDefault();
        loadInspections(paginationLink.href);
    });

    function loadInspections(url) {
        fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(function (response) {
            if (!response.ok) {
                throw new Error('Erro ao carregar vistorias.');
            }

            return response.text();
        })
        .then(function (html) {
            container.innerHTML = html;
        })
        .catch(function () {
            M.toast({
                html: 'Erro ao carregar vistorias.',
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
    M.toast({ html: @json(session('success')), classes: 'green', displayLength: 4000 });
});
</script>
@endif

@if(session('error'))
<script>
document.addEventListener('DOMContentLoaded', function () {
    M.toast({ html: @json(session('error')), classes: 'red', displayLength: 4000 });
});
</script>
@endif
