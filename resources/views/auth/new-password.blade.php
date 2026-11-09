<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Criar nova senha</title>

    <!-- Materialize -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">

    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <link rel="stylesheet" href="{{ asset('css/animate.css') }}">
</head>

<body>

<div class="container login-container">
    <div class="row valign">

        <div class="col m6 s12 card-panel hide-on-med-and-down">
            <h3 class="cromo-green-text f-wg-300">Nova senha</h3>
            <p>
                O sistema foi atualizado e, por segurança, é preciso criar uma nova senha
                para continuar.
            </p>

            <ul class="about-login">
                <li>- Use no mínimo 6 caracteres;</li>
                <li>- Não use a senha padrão 123456;</li>
                <li>- Depois de criar, use a nova senha para entrar.</li>
            </ul>
        </div>

        <div class="col m5 offset-m1 s12 card-panel">
            <h3 class="center-align cromo-green-text f-wg-300">Criar nova senha</h3>

            @if ($errors->any())
                <div class="red-text center-align" style="margin-bottom:15px;">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="row">
                <form class="col s12" method="POST" action="{{ route('password.store') }}" id="new-password-form">
                    @csrf

                    <div class="row">
                        <div class="input-field col s12">
                            <input id="password" type="password" name="password" minlength="6" autocomplete="new-password" required>
                            <label for="password">Nova senha</label>
                        </div>
                    </div>

                    <div class="row">
                        <div class="input-field col s12">
                            <input id="password_confirmation" type="password" name="password_confirmation" minlength="6" autocomplete="new-password" required>
                            <label for="password_confirmation">Confirmar nova senha</label>
                            <span id="password-mismatch" class="red-text" style="display:none;">
                                As senhas nova e confirmar não coincidem.
                            </span>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col s12">
                            <p class="right-align">
                                <a href="{{ route('login') }}" class="btn-flat">Cancelar</a>

                                <button class="btn btn-large waves-effect waves-light btn-login" type="submit">
                                    Salvar e entrar
                                </button>
                            </p>
                        </div>
                    </div>

                </form>
            </div>

        </div>

    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const password = document.getElementById('password');
    const confirmation = document.getElementById('password_confirmation');
    const mismatch = document.getElementById('password-mismatch');

    function checkMatch() {
        const different = confirmation.value !== '' && password.value !== confirmation.value;
        mismatch.style.display = different ? '' : 'none';
        return !different;
    }

    password.addEventListener('input', checkMatch);
    confirmation.addEventListener('input', checkMatch);

    document.getElementById('new-password-form').addEventListener('submit', function (event) {
        if (!checkMatch()) {
            event.preventDefault();
        }
    });
});
</script>

</body>
</html>
