@extends('layouts.app')

@section('content')

<div class="container">

    <h4>Rúbricas cadastradas</h4>
    <p>Veja todas as rúbricas cadastradas.</p>

    {{-- BUSCA --}}
    <div class="card-panel">
        <div class="row">

            <div class="input-field col s12 m6">
                <input 
                    type="text" 
                    id="search"
                    placeholder="Buscar rúbrica..."
                    value="{{ $filters['search'] ?? '' }}"
                >
                <label class="active">Buscar rúbrica</label>
            </div>

            <div class="col s12 m6 right-align" style="margin-top:20px;">
                <a href="{{ route('rubrica.create') }}" class="btn green">
                    Nova Rúbrica
                </a>
            </div>

        </div>
    </div>

    {{-- TABELA --}}
    <div id="table-container">
        @include('rubrica.partials.table')
    </div>

</div>

<script>

let timer = null;

// 🔍 BUSCA COM DELAY
document.getElementById('search').addEventListener('keyup', function() {

    clearTimeout(timer);

    let value = this.value;

    timer = setTimeout(() => {
        loadData(`{{ route('rubrica.list') }}?search=${value}`);
    }, 300);

});

// 📄 PAGINAÇÃO AJAX
document.addEventListener('click', function(e) {

    let link = e.target.closest('.pagination a');

    if (link) {
        e.preventDefault();
        loadData(link.href);
    }

});

// 🔁 LOAD AJAX
function loadData(url) {

    fetch(url, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(res => res.text())
    .then(html => {
        document.getElementById('table-container').innerHTML = html;
    });

}

</script>

@endsection