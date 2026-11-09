@extends('layouts.app')

@section('content')

@php
    $isCompany = (int) $profile->typeperson === 2;
    $value = fn ($text) => filled($text) ? $text : 'Nenhum registrado';
    $passwordErrors = $errors->getBag('password');
@endphp

<div class="container">

    <h4>Perfil</h4>
    <p>Veja suas informações pessoais de perfil.</p>

    <div class="card-panel">

        <div class="row" style="margin-bottom:0;">

            <div class="col s12 m8">
                <h5 style="margin-top:0;">
                    {{ trim($profile->firstname . ' ' . ($isCompany ? '' : $profile->lastname)) }}
                </h5>
                <p class="grey-text" style="margin:0;">{{ $profile->permissionname ?? '-' }}</p>
            </div>

            <div class="col s12 m4 right-align" style="margin-top:10px;">
                <a href="#change-password-modal" class="btn green modal-trigger">
                    <i class="material-icons left">vpn_key</i>
                    Alterar senha
                </a>
            </div>

        </div>

    </div>

    <div class="card-panel">

        <h5>Dados pessoais</h5>

        <div class="row">

            <div class="input-field col s12 m6">
                <input type="text" value="{{ trim($profile->firstname . ' ' . $profile->lastname) }}" readonly>
                <label class="active">Nome</label>
            </div>

            <div class="input-field col s12 m3">
                <input type="text" value="{{ $isCompany ? 'Pessoa jurídica' : 'Pessoa física' }}" readonly>
                <label class="active">Tipo pessoa</label>
            </div>

            <div class="input-field col s12 m3">
                <input type="text" value="{{ $profile->permissionname ?? '-' }}" readonly>
                <label class="active">Permissão</label>
            </div>

        </div>

        <div class="row">

            <div class="input-field col s12 m6">
                <input type="text" value="{{ mb_strtolower((string) $profile->email) }}" readonly>
                <label class="active">E-mail</label>
            </div>

            @if($isCompany)

                <div class="input-field col s12 m3">
                    <input type="text" value="{{ $value($profile->cnpj) }}" readonly>
                    <label class="active">CNPJ</label>
                </div>

                <div class="input-field col s12 m3">
                    <input type="text" value="{{ $value($profile->rs) }}" readonly>
                    <label class="active">Razão social</label>
                </div>

            @else

                <div class="input-field col s12 m3">
                    <input type="text" value="{{ $value($profile->cpf) }}" readonly>
                    <label class="active">CPF</label>
                </div>

                <div class="input-field col s12 m3">
                    <input type="text" value="{{ $value($profile->rg) }}" readonly>
                    <label class="active">RG</label>
                </div>

            @endif

        </div>

        <h5>Endereço</h5>

        <div class="row">

            <div class="input-field col s12 m6">
                <input type="text" value="{{ $value($profile->address) }}" readonly>
                <label class="active">Endereço</label>
            </div>

            <div class="input-field col s12 m2">
                <input type="text" value="{{ $value($profile->number) }}" readonly>
                <label class="active">Número</label>
            </div>

            <div class="input-field col s12 m4">
                <input type="text" value="{{ $value($profile->complement) }}" readonly>
                <label class="active">Complemento</label>
            </div>

        </div>

        <div class="row">

            <div class="input-field col s12 m4">
                <input type="text" value="{{ $value($profile->district) }}" readonly>
                <label class="active">Bairro</label>
            </div>

            <div class="input-field col s12 m4">
                <input type="text" value="{{ $value($profile->cityname) }}" readonly>
                <label class="active">Cidade</label>
            </div>

            <div class="input-field col s12 m4">
                <input type="text" value="{{ $value($profile->statename) }}" readonly>
                <label class="active">Estado</label>
            </div>

        </div>

    </div>

</div>


{{-- MODAL ALTERAR SENHA --}}
<div id="change-password-modal" class="modal">

    <form
        method="POST"
        action="{{ route('profile.password') }}"
        id="change-password-form"
    >
        @csrf
        @method('PUT')

        <div class="modal-content">

            <h5>Alterar senha</h5>

            <div class="row">

                <div class="input-field col s12">
                    <input
                        id="current_password"
                        name="current_password"
                        type="password"
                        autocomplete="current-password"
                        required
                    >
                    <label for="current_password">Senha atual *</label>

                    @if($passwordErrors->has('current_password'))
                        <span class="red-text">{{ $passwordErrors->first('current_password') }}</span>
                    @endif
                </div>

                <div class="input-field col s12">
                    <input
                        id="password"
                        name="password"
                        type="password"
                        minlength="6"
                        autocomplete="new-password"
                        required
                    >
                    <label for="password">Nova senha *</label>

                    @if($passwordErrors->has('password'))
                        <span class="red-text">{{ $passwordErrors->first('password') }}</span>
                    @endif
                </div>

                <div class="input-field col s12">
                    <input
                        id="password_confirmation"
                        name="password_confirmation"
                        type="password"
                        minlength="6"
                        autocomplete="new-password"
                        required
                    >
                    <label for="password_confirmation">Confirmar nova senha *</label>

                    <span id="password-mismatch" class="red-text" style="display:none;">
                        As senhas nova e confirmar não coincidem.
                    </span>
                </div>

            </div>

            <small class="grey-text">
                Após alterar a senha, você será redirecionado para fazer o login novamente.
            </small>

        </div>

        <div class="modal-footer">
            <button type="button" class="modal-close btn-flat">Cancelar</button>

            <button type="submit" class="btn green">
                <i class="material-icons left">check</i>
                Alterar
            </button>
        </div>

    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = M.Modal.init(document.getElementById('change-password-modal'));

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

    document.getElementById('change-password-form').addEventListener('submit', function (event) {
        if (!checkMatch()) {
            event.preventDefault();
        }
    });

    @if($passwordErrors->any())
        modal.open();
    @endif
});
</script>

@endsection

@if(session('error'))
<script>
document.addEventListener('DOMContentLoaded', function () {
    M.toast({ html: @json(session('error')), classes: 'red', displayLength: 4000 });
});
</script>
@endif
