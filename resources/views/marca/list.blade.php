@extends('layouts.app')

@section('content')

<div class="container">

    <h4>Marcas cadastradas</h4>
    <p>Veja todas as marcas cadastradas.</p>

    {{-- BUSCA --}}
    <div class="card-panel">
        <div class="row">

            <div class="input-field col s12 m6">
                <input 
                    type="text" 
                    id="search"
                    placeholder="Buscar marca..."
                    value="{{ $filters['search'] ?? '' }}"
                >
                <label class="active">Buscar marca</label>
            </div>

            <div class="col s12 m6 right-align" style="margin-top:20px;">
                <a href="{{ route('marca.create') }}" class="btn green">
                    Nova Marca
                </a>
            </div>

        </div>
    </div>

    {{-- TABELA --}}
    <div id="table-container">
        @include('marca.partials.table')
    </div>

</div>

<script>

let timer = null;

// 🔍 BUSCA COM DELAY
document.getElementById('search').addEventListener('keyup', function() {

    clearTimeout(timer);

    let value = this.value;

    timer = setTimeout(() => {
        loadData(`{{ route('marca.index') }}?search=${value}`);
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

// 🔁 FUNÇÃO PRINCIPAL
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

@if(session('success'))
<script>
document.addEventListener('DOMContentLoaded', function() {
    M.toast({
        html: '{{ session('success') }}',
        classes: 'green',
        displayLength: 4000
    });
});
</script>
@endif