@extends('layouts.app')

@section('content')

<div class="container">

    <x-page-header
        title="Funcionários cadastrados"
        description="Veja todos os funcionários cadastrados até o momento."
    />

    <!-- <h4>Funcionários cadastrados</h4>
    <p>Veja todos os funcionários cadastrados até o momento.</p> -->

    <div class="card-panel">

        <div class="row">

            <div class="input-field col s12 m4">
                <input
                    type="text"
                    id="search"
                    value="{{ $filters['search'] ?? '' }}"
                    placeholder="Pesquisar por nome, CPF ou e-mail"
                >
            </div>

            <div class="col s12 m8 right-align" style="margin-top:15px;">
                <a href="{{ route('employee.create') }}" class="btn green">
                    <i class="material-icons left">add</i>
                    Cadastrar
                </a>
            </div>

        </div>

        <div id="table-container">
            @include('employee.partials.table')
        </div>

    </div>

</div>

<script>
let timer = null;

document.getElementById('search').addEventListener('keyup', function() {
    clearTimeout(timer);

    let value = this.value;

    timer = setTimeout(() => {
        loadData(`{{ route('employee.index') }}?search=${encodeURIComponent(value)}`);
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