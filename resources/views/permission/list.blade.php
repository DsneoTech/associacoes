@extends('layouts.app')

@section('content')

<div class="container">

    <h4>Permissões cadastradas</h4>
    <p>Veja todos os perfis de permissões cadastrados até o momento.</p>

    <div class="card-panel">

        <div class="row">

            <div class="col s12 right-align">
                <a href="{{ route('permission.create') }}" class="btn green">
                    <i class="material-icons left">add</i>
                    Nova permissão
                </a>
            </div>

        </div>

        <ul class="collection with-header">

            <li class="collection-header">
                <h5>Perfis</h5>
            </li>

            @forelse($profiles as $profile)

                <li class="collection-item">
                    <a href="{{ route('permission.edit', $profile->idTipoPermissao) }}">
                        {{ $profile->Descricao }}
                    </a>
                </li>

            @empty

                <li class="collection-item center">
                    Nenhum registro encontrado.
                </li>

            @endforelse

        </ul>

    </div>

</div>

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