@extends('layouts.app')

@section('content')

<div class="container">

    <h4>Motoristas cadastrados</h4>
    <p>Veja todos os motoristas cadastrados até o momento.</p>

    <div class="card-panel">

        <div class="row">

            <div class="input-field col s12 m4">
                <input
                    type="text"
                    id="search"
                    value="{{ $filters['search'] ?? '' }}"
                    placeholder="Pesquisar por nome, sobrenome, CPF ou CNH"
                >
            </div>

            <div class="col s12 m8 right-align" style="margin-top:15px;">
                <a href="{{ route('motorist.create') }}" class="btn green">
                    <i class="material-icons left">add</i>
                    Cadastrar
                </a>
            </div>

        </div>

        <div id="table-container">
            @include('motorist.partials.table')
        </div>

    </div>

</div>

<script>
let timer = null;

document.getElementById('search').addEventListener('keyup', function() {
    clearTimeout(timer);

    let value = this.value;

    timer = setTimeout(() => {
        loadData(`{{ route('motorist.index') }}?search=${encodeURIComponent(value)}`);
    }, 300);
});

document.addEventListener('click', function(e) {
    let link = e.target.closest('.pagination a');

    if (link) {
        e.preventDefault();
        loadData(link.href);
    }
});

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

@if(session('error'))
<script>
document.addEventListener('DOMContentLoaded', function() {
    M.toast({
        html: '{{ session('error') }}',
        classes: 'red',
        displayLength: 4000
    });
});
</script>
@endif