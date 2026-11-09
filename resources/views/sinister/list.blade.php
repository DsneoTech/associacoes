@extends('layouts.app')

@section('content')

<div class="container">

    <h4>Sinistros cadastrados</h4>
    <p>Veja todos os sinistros cadastrados até o momento.</p>

    <div class="card-panel">

        <div class="row">

            <div class="input-field col s12 m5">

                <input
                    id="search"
                    type="search"
                    value="{{ $filters['search'] ?? '' }}"
                    placeholder="Pesquisar por nº, associado ou placa"
                >

            </div>

            @if(Route::has('sinister.create'))
                <div class="col s12 m7 right-align" style="margin-top:15px;">

                    <a
                        href="{{ route('sinister.create') }}"
                        class="btn green"
                    >
                        <i class="material-icons left">add</i>
                        Cadastrar
                    </a>

                </div>
            @endif

        </div>

        <div id="sinister-table-container">
            @include('sinister.partials.table')
        </div>

    </div>

</div>

{{-- Formulário usado pelo botão "Desfazer" após desativar --}}
@if(session('undo'))
    <form
        id="undo-form"
        method="POST"
        action="{{ route('sinister.restore', session('undo')) }}"
        style="display:none;"
    >
        @csrf
        @method('PATCH')
    </form>
@endif

<script>
document.addEventListener('DOMContentLoaded', function () {
    let timer = null;

    const search = document.getElementById('search');
    const container = document.getElementById('sinister-table-container');

    search.addEventListener('input', function () {
        clearTimeout(timer);

        const value = this.value;

        timer = setTimeout(function () {
            loadSinisters(
                `{{ route('sinister.index') }}?search=${encodeURIComponent(value)}`
            );
        }, 300);
    });

    document.addEventListener('click', function (event) {
        const paginationLink = event.target.closest('.pagination a');

        if (paginationLink) {
            event.preventDefault();
            loadSinisters(paginationLink.href);
            return;
        }

        if (event.target.closest('.btn-undo')) {
            event.preventDefault();
            document.getElementById('undo-form')?.submit();
        }
    });

    function loadSinisters(url) {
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
        })
        .catch(function () {
            M.toast({
                html: 'Erro ao carregar sinistros.',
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
        html: @json(session('success'))
            @if(session('undo'))
                + '<button class="btn-flat toast-action btn-undo">Desfazer</button>'
            @endif,
        classes: 'green',
        displayLength: {{ session('undo') ? 8000 : 4000 }}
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
