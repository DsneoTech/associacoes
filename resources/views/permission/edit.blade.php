@extends('layouts.app')

@section('content')

<div class="container">

    <h4>Editar permissão</h4>
    <p>Agora você pode editar sua permissão conforme desejar.</p>

    <form method="POST" action="{{ route('permission.update', $permission['id']) }}">
        @csrf
        @method('PUT')

        @include('permission.partials.form', [
            'permission' => $permission,
            'buttonText' => 'Salvar'
        ])

    </form>

    <div class="card-panel">

        <h5>Excluir permissão</h5>

        <p>
            Para excluir esta permissão, digite o nome dela abaixo e confirme.
        </p>

        <form method="POST" action="{{ route('permission.destroy', $permission['id']) }}">
            @csrf
            @method('DELETE')

            <div class="row">

                <div class="input-field col s12 m8">
                    <input
                        type="text"
                        id="confirm_permission"
                        onkeyup="toggleDeleteButton()"
                    >
                    <label for="confirm_permission">Digite: {{ $permission['name'] }}</label>
                </div>

                <div class="col s12 m4 right-align" style="margin-top:20px;">
                    <button
                        id="delete_permission_button"
                        type="submit"
                        class="btn red"
                        disabled>
                        <i class="material-icons left">delete</i>
                        Excluir
                    </button>
                </div>

            </div>

        </form>

    </div>

</div>

<script>
function toggleDeleteButton() {
    let value = document.getElementById('confirm_permission').value;
    let button = document.getElementById('delete_permission_button');

    button.disabled = value !== @json($permission['name']);
}
</script>

@endsection