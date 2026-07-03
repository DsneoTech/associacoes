@extends('layouts.app')

@section('content')

<div class="container">

    <h4>Visualizar funcionário</h4>
    <p>Aqui você pode visualizar as informações do funcionário.</p>

    <div class="card-panel">

        <h5>Dados</h5>

        <div class="row">

            <div class="input-field col s12 m4">
                <input type="text" value="{{ $employee->firstname }}" readonly>
                <label class="active">Nome</label>
            </div>

            <div class="input-field col s12 m4">
                <input type="text" value="{{ $employee->lastname }}" readonly>
                <label class="active">Sobrenome</label>
            </div>

            <div class="input-field col s12 m4">
                <input type="text" value="{{ $employee->permission_name ?? '' }}" readonly>
                <label class="active">Permissão</label>
            </div>

            <div class="input-field col s12 m4">
                <input type="text" value="{{ $employee->email }}" readonly>
                <label class="active">E-mail</label>
            </div>

            <div class="input-field col s12 m4">
                <input type="text" value="{{ $employee->rg }}" readonly>
                <label class="active">RG</label>
            </div>

            <div class="input-field col s12 m4">
                <input type="text" value="{{ $employee->cpf }}" readonly>
                <label class="active">CPF</label>
            </div>

            <div class="input-field col s12 m6">
                <input type="text" value="{{ $employee->address }}" readonly>
                <label class="active">Endereço</label>
            </div>

            <div class="input-field col s12 m4">
                <input type="text" value="{{ $employee->complement }}" readonly>
                <label class="active">Complemento</label>
            </div>

            <div class="input-field col s12 m2">
                <input type="text" value="{{ $employee->number }}" readonly>
                <label class="active">Número</label>
            </div>

            <div class="input-field col s12 m2">
                <input type="text" value="{{ $employee->state_name }}" readonly>
                <label class="active">Estado</label>
            </div>

            <div class="input-field col s12 m5">
                <input type="text" value="{{ $employee->city_name }}" readonly>
                <label class="active">Cidade</label>
            </div>

            <div class="input-field col s12 m5">
                <input type="text" value="{{ $employee->district }}" readonly>
                <label class="active">Bairro</label>
            </div>

        </div>

    </div>

    <div class="card-panel">

        <h5>Contatos</h5>

        @if(!empty($employee->contacts))

            <table class="centered responsive-table striped">

                <thead>
                    <tr>
                        <th>Tipo contato</th>
                        <th>Nome</th>
                        <th>Cargo</th>
                        <th>Ver</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($employee->contacts as $index => $contact)

                        <tr>
                            <td>
                                @if((string) $contact['typecontact'] === '1')
                                    Telefone
                                @else
                                    Email
                                @endif
                            </td>

                            <td>{{ $contact['name'] }}</td>

                            <td>{{ \Illuminate\Support\Str::limit($contact['office'], 20) }}</td>

                            <td>
                                <a href="#contact-modal-{{ $index }}" class="modal-trigger">
                                    <i class="material-icons blue-text">visibility</i>
                                </a>
                            </td>
                        </tr>

                    @endforeach

                </tbody>

            </table>

            @foreach($employee->contacts as $index => $contact)

                <div id="contact-modal-{{ $index }}" class="modal">

                    <div class="modal-content">

                        <h5>
                            @if((string) $contact['typecontact'] === '1')
                                Telefone
                            @else
                                Email
                            @endif
                        </h5>

                        <div class="row">

                            <div class="input-field col s12 m4">
                                <p>
                                    @if((string) $contact['typecontact'] === '1')
                                        Telefone
                                    @else
                                        Email
                                    @endif
                                </p>
                                <label class="active">Tipo de contato</label>
                            </div>

                            <div class="input-field col s12 m4">
                                <p>{{ $contact['name'] }}</p>
                                <label class="active">Nome</label>
                            </div>

                            <div class="input-field col s12 m4">
                                <p>{{ $contact['office'] }}</p>
                                <label class="active">Cargo</label>
                            </div>

                        </div>

                        @if((string) $contact['typecontact'] === '2')

                            <div class="row">
                                <div class="input-field col s12">
                                    <p>{{ $contact['email'] }}</p>
                                    <label class="active">Email</label>
                                </div>
                            </div>

                        @endif

                        @if((string) $contact['typecontact'] === '1')

                            <div class="row">

                                <div class="input-field col s12 m6">
                                    <p>
                                        @if((string) $contact['typenum'] === '1')
                                            Comercial
                                        @elseif((string) $contact['typenum'] === '2')
                                            Celular
                                        @elseif((string) $contact['typenum'] === '3')
                                            Residencial
                                        @else
                                            -
                                        @endif
                                    </p>
                                    <label class="active">Tipo telefone</label>
                                </div>

                                <div class="input-field col s12 m6">
                                    <p>{{ $contact['number'] }}</p>
                                    <label class="active">Número</label>
                                </div>

                                <div class="input-field col s12">
                                    <p>{{ $contact['obs'] }}</p>
                                    <label class="active">Observações</label>
                                </div>

                            </div>

                        @endif

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="modal-close waves-effect btn-flat">
                            Fechar
                        </button>
                    </div>

                </div>

            @endforeach

        @else

            <p class="center">Nenhum registro encontrado.</p>

        @endif

    </div>

    <div class="card-panel">

        <div class="row">
            <div class="col s12 right-align">

                <a href="{{ route('employee.index') }}" class="btn grey">
                    <i class="material-icons left">arrow_back</i>
                    Voltar
                </a>

                <a href="{{ route('employee.edit', $employee->id) }}" class="btn orange">
                    <i class="material-icons left">edit</i>
                    Editar
                </a>

            </div>
        </div>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    M.Modal.init(document.querySelectorAll('.modal'));
});
</script>

@endsection