@extends('layouts.app')

@section('content')

<div class="container">

    <h4>Lançamentos cadastrados</h4>
    <p>Veja todos os lançamentos cadastrados até o momento.</p>

    <div class="card-panel">

        <div class="row">

            <div class="input-field col s12 m5">

                <input
                    id="search"
                    type="search"
                    value="{{ $filters['search'] ?? '' }}"
                    placeholder="Pesquisar por nº, descrição ou data (dd/mm/aaaa)"
                >

            </div>

            @if(Route::has('entry.create'))
                <div class="col s12 m7 right-align" style="margin-top:15px;">

                    <a
                        href="{{ route('entry.create') }}"
                        class="btn green"
                    >
                        <i class="material-icons left">add</i>
                        Cadastrar
                    </a>

                </div>
            @endif

        </div>

        <div id="entry-table-container">
            @include('entry.partials.table')
        </div>

    </div>

</div>

{{-- Formulário usado pelo botão "Desfazer" após desativar --}}
@if(session('undo'))
    <form
        id="undo-form"
        method="POST"
        action="{{ route('entry.restore', session('undo')) }}"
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
    const container = document.getElementById('entry-table-container');

    search.addEventListener('input', function () {
        clearTimeout(timer);

        const value = this.value;

        timer = setTimeout(function () {
            loadEntries(
                `{{ route('entry.index') }}?search=${encodeURIComponent(value)}`
            );
        }, 300);
    });

    document.addEventListener('click', function (event) {
        const paginationLink = event.target.closest('.pagination a');

        if (paginationLink) {
            event.preventDefault();
            loadEntries(paginationLink.href);
            return;
        }

        if (event.target.closest('.btn-undo')) {
            event.preventDefault();
            document.getElementById('undo-form')?.submit();
        }
    });

    function loadEntries(url) {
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
                html: 'Erro ao carregar lançamentos.',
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
