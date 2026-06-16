@extends('layouts.app')

@section('content')

<div class="container">

    <h4>Tipos de Veículos</h4>
    <p>Veja todos os tipos de veículos cadastrados.</p>

    <div class="card-panel">

        <div class="row">

            <div class="input-field col s12 m6">
                <input
                    type="text"
                    id="search"
                    value="{{ $filters['search'] ?? '' }}"
                    placeholder="Pesquisar..."
                >
            </div>

            <div class="col s12 m6 right-align" style="margin-top:20px;">
                <a href="{{ route('typevehicle.create') }}" class="btn green">
                    Novo Tipo de Veículo
                </a>
            </div>

        </div>

        <div id="table-container">
            @include('typevehicle.partials.table')
        </div>

    </div>

</div>

<script>

let timer = null;

// 🔍 BUSCA COM DELAY
document.getElementById('search').addEventListener('keyup', function() {

    clearTimeout(timer);

    let value = this.value;

    timer = setTimeout(() => {
        loadData(`{{ route('typevehicle.index') }}?search=${encodeURIComponent(value)}`);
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

{{-- TOAST --}}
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