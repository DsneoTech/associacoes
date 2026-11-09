<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login</title>

    <!-- Materialize -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">

    <!-- Seu CSS separado -->
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <link rel="stylesheet" href="{{ asset('css/animate.css') }}">
</head>

<body>

<div class="container login-container">
    <div class="row valign">
        
        <div class="col m6 s12 card-panel hide-on-med-and-down">
            <h3 class="cromo-green-text f-wg-300">Sobre</h3>
            <p>
                O LAMP Cromo chegou em sua versão 1.0 trazendo as funcionalidades:
            </p>

            <ul class="about-login">
                <li>- Exportar relatórios em EXCEL;</li>
                <li>- Novo tipo de carroceria - SILO;</li>
            </ul>

            <!-- <p class="p-logo-login">
                Desenvolvido por:
                <a href="https://www.lampti.com.br" target="_blank">
                    <img src="{{ asset('images/lamp.png') }}">
                </a>
            </p> -->
        </div>

        <div class="col m5 offset-m1 s12 card-panel">
            <h3 class="center-align cromo-green-text f-wg-300">Acessar</h3>

            @if ($errors->any())
                <div class="red-text center-align" style="margin-bottom:15px;">
                    {{ $errors->first() }}
                </div>
            @endif

            @if (session('success'))
                <div class="green-text center-align" style="margin-bottom:15px;">
                    {{ session('success') }}
                </div>
            @endif

            <div class="row">
                <form class="col s12" method="POST" action="{{ route('login.authenticate') }}">
                    @csrf

                    <div class="row">
                        <div class="input-field col s12">
                            <input id="login" type="text" name="login" value="{{ old('login') }}" required>
                            <label for="login">Email, CPF ou CNPJ</label>
                        </div>
                    </div>

                    <div class="row">
                        <div class="input-field col s12">
                            <input id="pass" type="password" name="password" required>
                            <label for="pass">Senha</label>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col s12">
                            <p class="right-align">
                                <button class="btn btn-large waves-effect waves-light btn-login" type="submit">
                                    Entrar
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

</body>
</html>