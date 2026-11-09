<div class="right-align">

    <form
        method="POST"
        action="{{ route(
            'sinister.progress.destroy',
            [
                $sinister->idsinister,
                $progress['idprogress']
            ]
        ) }}"
    >
        @csrf
        @method('DELETE')

        <button
            type="submit"
            class="btn red"
            onclick="return confirm('Deseja excluir este andamento?')"
        >
            <i class="material-icons left">delete</i>
            Excluir andamento
        </button>

    </form>

</div>
