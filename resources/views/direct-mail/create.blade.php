@extends('layouts.app')

@section('content')

@php
    $noEmail = session('noemail', []);
@endphp

<div class="container">

    <h4>Mala direta</h4>
    <p>Aqui você pode enviar um e-mail para todos os seus associados.</p>

    <form
        method="POST"
        action="{{ route('direct-mail.send') }}"
        id="direct-mail-form"
    >
        @csrf

        <div class="card-panel">

            <h5>Dados</h5>

            <p class="grey-text">
                Serão enviados e-mails para <strong>{{ $totalEmails }}</strong> associado(s) ativo(s).
                @if($totalNoEmail)
                    {{ $totalNoEmail }} associado(s) não possuem e-mail cadastrado e serão listados após o envio.
                @endif
            </p>

            <div class="row">

                <div class="input-field col s12">

                    <input
                        id="subject"
                        name="subject"
                        type="text"
                        value="{{ old('subject') }}"
                        maxlength="60"
                        placeholder="Digite o assunto aqui"
                        data-length="60"
                        required
                    >

                    <label class="active" for="subject">Assunto *</label>

                    @error('subject')
                        <span class="red-text">{{ $message }}</span>
                    @enderror

                </div>

                <div class="input-field col s12">

                    <textarea
                        id="message"
                        name="message"
                        class="materialize-textarea"
                        placeholder="Digite sua mensagem aqui"
                        maxlength="10000"
                        required
                    >{{ old('message') }}</textarea>

                    <label class="active" for="message">Mensagem *</label>

                    @error('message')
                        <span class="red-text">{{ $message }}</span>
                    @enderror

                </div>

            </div>

        </div>

        <div class="card-panel">

            <div class="row" style="margin-bottom:0;">

                <div class="col s12 m6">
                    <p>* Campos obrigatórios</p>
                </div>

                <div class="col s12 m6 right-align">

                    <button
                        type="submit"
                        id="btn-send"
                        class="btn green"
                        {{ $totalEmails ? '' : 'disabled' }}
                    >
                        <i class="material-icons left">send</i>
                        Enviar
                    </button>

                </div>

            </div>

        </div>

    </form>

    @if(count($noEmail))

        <div class="card-panel">

            <h5>Associados que não receberam e-mail</h5>

            <table class="striped responsive-table">

                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Razão social</th>
                        <th>Contato</th>
                        <th>Telefone</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($noEmail as $item)
                        <tr>
                            <td>
                                @if(Route::has('associate.show'))
                                    <a href="{{ route('associate.show', $item['idperson']) }}">
                                        {{ $item['fullname'] ?: '-' }}
                                    </a>
                                @else
                                    {{ $item['fullname'] ?: '-' }}
                                @endif
                            </td>
                            <td>{{ $item['rs'] ?: '-' }}</td>
                            <td>{{ $item['contactname'] ?: '-' }}</td>
                            <td>{{ $item['contactnumber'] ?: '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>

            </table>

        </div>

    @endif

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    M.CharacterCounter.init(document.getElementById('subject'));

    document.getElementById('direct-mail-form').addEventListener('submit', function (event) {
        if (!confirm('Deseja enviar este e-mail para todos os associados?')) {
            event.preventDefault();
            return;
        }

        const button = document.getElementById('btn-send');
        button.disabled = true;
        button.innerHTML = '<i class="material-icons left">hourglass_empty</i> Enviando...';
    });
});
</script>

@endsection

@if(session('success'))
<script>
document.addEventListener('DOMContentLoaded', function () {
    M.toast({ html: @json(session('success')), classes: 'green', displayLength: 5000 });
});
</script>
@endif

@if(session('error'))
<script>
document.addEventListener('DOMContentLoaded', function () {
    M.toast({ html: @json(session('error')), classes: 'red', displayLength: 6000 });
});
</script>
@endif
