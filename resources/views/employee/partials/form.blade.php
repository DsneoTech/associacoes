@php
    $selectedProfile = old('permission', $employee->permission ?? '');
    $selectedState = old('state', $employee->state ?? '');
    $selectedCity = old('city', $employee->city ?? '');
    $contactsJson = json_encode($contacts ?? []);
@endphp

<div class="card-panel">

    <h5>Dados</h5>

    <div class="row">

        <div class="input-field col s12 m4">
            <input
                type="text"
                id="firstname"
                name="firstname"
                value="{{ old('firstname', $employee->firstname ?? '') }}"
                required
            >
            <label class="active" for="firstname">Nome *</label>

            @error('firstname')
                <span class="red-text">{{ $message }}</span>
            @enderror
        </div>

        <div class="input-field col s12 m4">
            <input
                type="text"
                id="lastname"
                name="lastname"
                value="{{ old('lastname', $employee->lastname ?? '') }}"
                required
            >
            <label class="active" for="lastname">Sobrenome *</label>

            @error('lastname')
                <span class="red-text">{{ $message }}</span>
            @enderror
        </div>

        <div class="input-field col s12 m4">
            <select id="permission" name="permission" required>
                <option value="" disabled {{ $selectedProfile ? '' : 'selected' }}>
                    Tipo de permissão *
                </option>

                @foreach($profiles as $profile)
                    <option
                        value="{{ $profile->idTipoPermissao }}"
                        {{ (string) $selectedProfile === (string) $profile->idTipoPermissao ? 'selected' : '' }}>
                        {{ $profile->Descricao }}
                    </option>
                @endforeach
            </select>
            <label>Tipo de permissão *</label>

            @error('permission')
                <span class="red-text">{{ $message }}</span>
            @enderror
        </div>

    </div>

    <div class="row">

        <div class="input-field col s12 m4">
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email', $employee->email ?? '') }}"
                required
            >
            <label class="active" for="email">E-mail *</label>

            @error('email')
                <span class="red-text">{{ $message }}</span>
            @enderror
        </div>

        <div class="input-field col s12 m4">
            <input
                type="text"
                id="rg"
                name="rg"
                value="{{ old('rg', $employee->rg ?? '') }}"
            >
            <label class="active" for="rg">RG</label>
        </div>

        <div class="input-field col s12 m4">
            <input
                type="text"
                id="cpf"
                name="cpf"
                value="{{ old('cpf', $employee->cpf ?? '') }}"
                required
            >
            <label class="active" for="cpf">CPF *</label>

            @error('cpf')
                <span class="red-text">{{ $message }}</span>
            @enderror
        </div>

    </div>

    <div class="row">

        <div class="input-field col s12 m6">
            <input
                type="text"
                id="address"
                name="address"
                value="{{ old('address', $employee->address ?? '') }}"
            >
            <label class="active" for="address">Endereço</label>
        </div>

        <div class="input-field col s12 m4">
            <input
                type="text"
                id="complement"
                name="complement"
                value="{{ old('complement', $employee->complement ?? '') }}"
            >
            <label class="active" for="complement">Complemento</label>
        </div>

        <div class="input-field col s12 m2">
            <input
                type="text"
                id="number"
                name="number"
                value="{{ old('number', $employee->number ?? '') }}"
            >
            <label class="active" for="number">Número</label>
        </div>

    </div>

    <div class="row">

        <div class="input-field col s12 m3">
            <select id="state" name="state" required>
                <option value="" disabled {{ $selectedState ? '' : 'selected' }}>
                    Selecione o estado
                </option>

                @foreach($states as $state)
                    <option
                        value="{{ $state->idEstado }}"
                        {{ (string) $selectedState === (string) $state->idEstado ? 'selected' : '' }}>
                        {{ $state->nome }} - {{ $state->uf }}
                    </option>
                @endforeach
            </select>
            <label>Estado *</label>

            @error('state')
                <span class="red-text">{{ $message }}</span>
            @enderror
        </div>

        <div class="input-field col s12 m4">
            <select id="city" name="city" required>
                <option value="" disabled {{ $selectedCity ? '' : 'selected' }}>
                    Selecione a cidade
                </option>

                @foreach($cities as $city)
                    <option
                        value="{{ $city->idCidade }}"
                        {{ (string) $selectedCity === (string) $city->idCidade ? 'selected' : '' }}>
                        {{ $city->nome }}
                    </option>
                @endforeach
            </select>
            <label>Cidade *</label>

            @error('city')
                <span class="red-text">{{ $message }}</span>
            @enderror
        </div>

        <div class="input-field col s12 m5">
            <input
                type="text"
                id="district"
                name="district"
                value="{{ old('district', $employee->district ?? '') }}"
            >
            <label class="active" for="district">Bairro</label>
        </div>

    </div>

</div>

<div class="card-panel">

    <div class="row">
        <div class="col s12">
            <h5>Contatos</h5>

            <button type="button" class="btn blue modal-trigger" data-target="contact-modal">
                <i class="material-icons left">add</i>
                Adicionar contato
            </button>
        </div>
    </div>

    <table class="striped responsive-table" style="margin-top:15px;">
        <thead>
            <tr>
                <th>Tipo</th>
                <th>Nome</th>
                <th>Cargo</th>
                <th>Contato</th>
                <th width="120">Ações</th>
            </tr>
        </thead>

        <tbody id="contacts-table-body">
            <tr>
                <td colspan="5" class="center">Nenhum contato adicionado</td>
            </tr>
        </tbody>
    </table>

    <div id="contacts-hidden-inputs"></div>

</div>

<div class="card-panel">

    <div class="row">
        <div class="col s12 right-align">

            <a href="{{ route('employee.index') }}" class="btn grey">
                <i class="material-icons left">arrow_back</i>
                Voltar
            </a>

            <button type="submit" class="btn green">
                <i class="material-icons left">check</i>
                Salvar
            </button>

        </div>
    </div>

</div>

{{-- MODAL CONTATO --}}
<div id="contact-modal" class="modal">
    <div class="modal-content">

        <h5>Adicionar contato</h5>

        <input type="hidden" id="contact-index">

        <div class="row">

            <div class="input-field col s12 m4">
                <select id="contact-type">
                    <option value="1">Telefone</option>
                    <option value="2">Email</option>
                </select>
                <label>Tipo de contato</label>
            </div>

            <div class="input-field col s12 m4">
                <input type="text" id="contact-name">
                <label for="contact-name">Nome</label>
            </div>

            <div class="input-field col s12 m4">
                <input type="text" id="contact-office">
                <label for="contact-office">Cargo</label>
            </div>

        </div>

        <div class="row" id="phone-fields">

            <div class="input-field col s12 m4">
                <select id="contact-phone-type">
                    <option value="1">Comercial</option>
                    <option value="2">Celular</option>
                    <option value="3">Residencial</option>
                </select>
                <label>Tipo telefone</label>
            </div>

            <div class="input-field col s12 m4">
                <input type="text" id="contact-number">
                <label for="contact-number">Número</label>
            </div>

            <div class="input-field col s12 m4">
                <input type="text" id="contact-obs">
                <label for="contact-obs">Observação</label>
            </div>

        </div>

        <div class="row" id="email-fields" style="display:none;">

            <div class="input-field col s12">
                <input type="email" id="contact-email">
                <label for="contact-email">Email</label>
            </div>

        </div>

    </div>

    <div class="modal-footer">
        <button type="button" class="modal-close btn-flat">Cancelar</button>

        <button type="button" class="btn green" onclick="saveContact()">
            Salvar contato
        </button>
    </div>
</div>

<script>
let contacts = {!! $contactsJson !!};

document.addEventListener('DOMContentLoaded', function() {
    M.FormSelect.init(document.querySelectorAll('select'));
    M.Modal.init(document.querySelectorAll('.modal'));

    renderContacts();

    document.getElementById('state').addEventListener('change', loadCities);
    document.getElementById('contact-type').addEventListener('change', toggleContactFields);
});

function loadCities() {
    let stateId = document.getElementById('state').value;
    let citySelect = document.getElementById('city');

    citySelect.innerHTML = '<option value="" disabled selected>Carregando...</option>';
    M.FormSelect.init(citySelect);

    fetch(`{{ url('/employee/cities') }}/${stateId}`)
        .then(response => response.json())
        .then(cities => {
            citySelect.innerHTML = '<option value="" disabled selected>Selecione a cidade</option>';

            cities.forEach(city => {
                citySelect.innerHTML += `<option value="${city.idCidade}">${city.nome}</option>`;
            });

            M.FormSelect.init(citySelect);
        });
}

function toggleContactFields() {
    let type = document.getElementById('contact-type').value;

    document.getElementById('phone-fields').style.display = type === '1' ? 'block' : 'none';
    document.getElementById('email-fields').style.display = type === '2' ? 'block' : 'none';
}

function resetContactModal() {
    document.getElementById('contact-index').value = '';
    document.getElementById('contact-type').value = '1';
    document.getElementById('contact-name').value = '';
    document.getElementById('contact-office').value = '';
    document.getElementById('contact-phone-type').value = '1';
    document.getElementById('contact-number').value = '';
    document.getElementById('contact-obs').value = '';
    document.getElementById('contact-email').value = '';

    M.updateTextFields();
    M.FormSelect.init(document.querySelectorAll('select'));
    toggleContactFields();
}

document.addEventListener('click', function(e) {
    if (e.target.closest('[data-target="contact-modal"]')) {
        resetContactModal();
    }
});

function saveContact() {
    let index = document.getElementById('contact-index').value;
    let type = document.getElementById('contact-type').value;

    let contact = {
        typecontact: type,
        name: document.getElementById('contact-name').value,
        office: document.getElementById('contact-office').value,
    };

    if (type === '1') {
        contact.typenum = document.getElementById('contact-phone-type').value;
        contact.number = document.getElementById('contact-number').value;
        contact.obs = document.getElementById('contact-obs').value;
        contact.email = '';
    } else {
        contact.typenum = '';
        contact.number = '';
        contact.obs = '';
        contact.email = document.getElementById('contact-email').value;
    }

    if (index !== '') {
        contact.idcontact = contacts[index].idcontact ?? null;
        contacts[index] = contact;
    } else {
        contacts.push(contact);
    }

    renderContacts();

    let modal = M.Modal.getInstance(document.getElementById('contact-modal'));
    modal.close();
}

function editContact(index) {
    let contact = contacts[index];

    document.getElementById('contact-index').value = index;
    document.getElementById('contact-type').value = contact.typecontact;
    document.getElementById('contact-name').value = contact.name ?? '';
    document.getElementById('contact-office').value = contact.office ?? '';
    document.getElementById('contact-phone-type').value = contact.typenum || '1';
    document.getElementById('contact-number').value = contact.number ?? '';
    document.getElementById('contact-obs').value = contact.obs ?? '';
    document.getElementById('contact-email').value = contact.email ?? '';

    M.updateTextFields();
    M.FormSelect.init(document.querySelectorAll('select'));
    toggleContactFields();

    let modal = M.Modal.getInstance(document.getElementById('contact-modal'));
    modal.open();
}

function removeContact(index) {
    if (!confirm('Deseja remover este contato?')) {
        return;
    }

    contacts.splice(index, 1);
    renderContacts();
}

function renderContacts() {
    let tbody = document.getElementById('contacts-table-body');
    let hidden = document.getElementById('contacts-hidden-inputs');

    tbody.innerHTML = '';
    hidden.innerHTML = '';

    if (!contacts.length) {
        tbody.innerHTML = `
            <tr>
                <td colspan="5" class="center">Nenhum contato adicionado</td>
            </tr>
        `;
        return;
    }

    contacts.forEach((contact, index) => {
        let typeText = contact.typecontact == '1' ? 'Telefone' : 'Email';
        let contactText = contact.typecontact == '1' ? contact.number : contact.email;

        tbody.innerHTML += `
            <tr>
                <td>${typeText}</td>
                <td>${contact.name ?? ''}</td>
                <td>${contact.office ?? ''}</td>
                <td>${contactText ?? ''}</td>
                <td>
                    <button type="button" class="btn-small orange" onclick="editContact(${index})">
                        <i class="material-icons">edit</i>
                    </button>

                    <button type="button" class="btn-small red" onclick="removeContact(${index})">
                        <i class="material-icons">delete</i>
                    </button>
                </td>
            </tr>
        `;

        Object.keys(contact).forEach(key => {
            hidden.innerHTML += `
                <input type="hidden" name="contacts[${index}][${key}]" value="${contact[key] ?? ''}">
            `;
        });
    });
}
</script>