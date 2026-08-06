@extends('layouts.app')

@section('content')

@php
    $isPhysical = (int) $associate->person === 1;
@endphp

<div class="container">

    <h4>Visualizar associado</h4>
    <p>Aqui você pode visualizar as informações do associado.</p>

    <div class="card-panel">

        <h5>Dados</h5>

        <div class="row">

            <div class="input-field col s12 m4">

                <input
                    type="text"
                    value="{{ $isPhysical ? 'Pessoa Física' : 'Pessoa Jurídica' }}"
                    readonly
                >

                <label class="active">Tipo de pessoa</label>

            </div>

            <div class="input-field col s12 m4">

                <input
                    type="text"
                    value="{{ $associate->firstname }}"
                    readonly
                >

                <label class="active">
                    {{ $isPhysical ? 'Nome' : 'Nome fantasia' }}
                </label>

            </div>

            <div class="input-field col s12 m4">

                <input
                    type="text"
                    value="{{ $isPhysical ? $associate->lastname : $associate->rs }}"
                    readonly
                >

                <label class="active">
                    {{ $isPhysical ? 'Sobrenome' : 'Razão Social' }}
                </label>

            </div>

        </div>

        <div class="row">

            <div class="input-field col s12 m3">

                <input
                    type="text"
                    value="{{ $associate->birthday }}"
                    readonly
                >

                <label class="active">
                    Data de aniversário/fundação
                </label>

            </div>

            <div class="input-field col s12 m3">

                <input
                    type="text"
                    value="{{ $associate->email }}"
                    readonly
                >

                <label class="active">E-mail</label>

            </div>

            <div class="input-field col s12 m3">

                <input
                    type="text"
                    value="{{ $isPhysical ? $associate->rg : $associate->ie }}"
                    readonly
                >

                <label class="active">
                    {{ $isPhysical ? 'RG' : 'Inscrição Estadual' }}
                </label>

            </div>

            <div class="input-field col s12 m3">

                <input
                    type="text"
                    value="{{ $isPhysical ? $associate->cpf : $associate->cnpj }}"
                    readonly
                >

                <label class="active">
                    {{ $isPhysical ? 'CPF' : 'CNPJ' }}
                </label>

            </div>

        </div>

        <div class="row">

            <div class="input-field col s12 m5">

                <input
                    type="text"
                    value="{{ $associate->address }}"
                    readonly
                >

                <label class="active">Endereço</label>

            </div>

            <div class="input-field col s12 m3">

                <input
                    type="text"
                    value="{{ $associate->complement }}"
                    readonly
                >

                <label class="active">Complemento</label>

            </div>

            <div class="input-field col s12 m2">

                <input
                    type="text"
                    value="{{ $associate->number }}"
                    readonly
                >

                <label class="active">Número</label>

            </div>

            <div class="input-field col s12 m2">

                <input
                    type="text"
                    value="{{ $associate->cep }}"
                    readonly
                >

                <label class="active">CEP</label>

            </div>

        </div>

        <div class="row">

            <div class="input-field col s12 m3">

                <input
                    type="text"
                    value="{{ $associate->statename }}"
                    readonly
                >

                <label class="active">Estado</label>

            </div>

            <div class="input-field col s12 m4">

                <input
                    type="text"
                    value="{{ $associate->cityname }}"
                    readonly
                >

                <label class="active">Cidade</label>

            </div>

            <div class="input-field col s12 m5">

                <input
                    type="text"
                    value="{{ $associate->district }}"
                    readonly
                >

                <label class="active">Bairro</label>

            </div>

        </div>

        @if($isPhysical)

            <div class="row">

                <div class="input-field col s12 m4">

                    <input
                        type="text"
                        value="{{ $associate->filiation }}"
                        readonly
                    >

                    <label class="active">Filiação</label>

                </div>

                <div class="input-field col s12 m4">

                    <input
                        type="text"
                        value="{{ $associate->marital_status }}"
                        readonly
                    >

                    <label class="active">Estado civil</label>

                </div>

                <div class="input-field col s12 m4">

                    <input
                        type="text"
                        value="{{ $associate->citizenship }}"
                        readonly
                    >

                    <label class="active">Naturalidade</label>

                </div>

            </div>

        @endif

    </div>

    <div class="card-panel">

        <h5>Contatos</h5>

        <table class="striped responsive-table">

            <thead>
                <tr>
                    <th>Tipo</th>
                    <th>Nome</th>
                    <th>Cargo</th>
                    <th>Contato</th>
                    <th>Observação</th>
                </tr>
            </thead>

            <tbody>

                @forelse($associate->contacts as $contact)

                    @php
                        $isPhone =
                            (string) $contact['typecontact'] === '1';

                        $phoneTypes = [
                            '1' => 'Comercial',
                            '2' => 'Celular',
                            '3' => 'Residencial',
                        ];
                    @endphp

                    <tr>

                        <td>
                            {{ $isPhone ? 'Telefone' : 'E-mail' }}
                        </td>

                        <td>{{ $contact['name'] ?: '-' }}</td>

                        <td>{{ $contact['office'] ?: '-' }}</td>

                        <td>
                            @if($isPhone)
                                {{ $phoneTypes[$contact['typenum']] ?? 'Telefone' }}
                                —
                                {{ $contact['number'] ?: '-' }}
                            @else
                                {{ $contact['email'] ?: '-' }}
                            @endif
                        </td>

                        <td>
                            {{ $contact['obs'] ?: '-' }}
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="center">
                            Nenhum contato encontrado.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    @if(!$isPhysical)

        <div class="card-panel">

            <h5>Sócios</h5>

            <table class="striped responsive-table">

                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Sobrenome</th>
                        <th>CPF</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($associate->partners as $partner)

                        <tr>
                            <td>{{ $partner['firstname'] }}</td>
                            <td>{{ $partner['lastname'] }}</td>
                            <td>{{ $partner['cpf'] }}</td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="3" class="center">
                                Nenhum sócio encontrado.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    @endif

    <div class="card-panel">

        <div class="right-align">

            <a
                href="{{ route('associate.index') }}"
                class="btn grey"
            >
                <i class="material-icons left">arrow_back</i>
                Voltar
            </a>

            @if((int) $associate->permission === 2)

                <a
                    href="{{ route('associate.edit', $associate->id) }}"
                    class="btn orange"
                >
                    <i class="material-icons left">edit</i>
                    Editar
                </a>

            @endif

        </div>

    </div>

</div>

@endsection