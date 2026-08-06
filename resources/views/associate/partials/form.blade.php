@php
    $personType = (string) old(
        'person',
        isset($associate) ? $associate->person : '1'
    );

    $currentContacts = old(
        'contacts',
        isset($associate) ? $associate->contacts : []
    );

    $currentPartners = old(
        'partners',
        isset($associate) ? $associate->partners : []
    );
@endphp

<div class="card-panel">

    <h5>Dados</h5>

    {{-- TIPO DE PESSOA --}}
    <div class="row">

        <div class="col s12 m3 offset-m3">
            <label>
                <input
                    type="radio"
                    name="person"
                    value="1"
                    class="with-gap person-type"
                    {{ $personType === '1' ? 'checked' : '' }}
                    {{ $isEditing ? 'disabled' : '' }}
                >
                <span>Pessoa Física</span>
            </label>
        </div>

        <div class="col s12 m3">
            <label>
                <input
                    type="radio"
                    name="person"
                    value="2"
                    class="with-gap person-type"
                    {{ $personType === '2' ? 'checked' : '' }}
                    {{ $isEditing ? 'disabled' : '' }}
                >
                <span>Pessoa Jurídica</span>
            </label>
        </div>

        @if($isEditing)
            <input
                type="hidden"
                name="person"
                value="{{ $personType }}"
            >
        @endif

        @error('person')
            <div class="col s12">
                <span class="red-text">{{ $message }}</span>
            </div>
        @enderror

    </div>

    {{-- NOME / SOBRENOME / RAZÃO SOCIAL --}}
    <div class="row">

        <div class="input-field col s12 m6">
            <input
                id="firstname"
                name="firstname"
                type="text"
                value="{{ old('firstname', $associate->firstname ?? '') }}"
                maxlength="100"
                required
            >

            <label class="active" for="firstname">
                <span id="firstname-label">
                    {{ $personType === '2' ? 'Nome fantasia' : 'Nome' }}
                </span>
                *
            </label>

            @error('firstname')
                <span class="red-text">{{ $message }}</span>
            @enderror
        </div>

        <div
            id="physical-name-fields"
            class="physical-fields"
        >
            <div class="input-field col s12 m6">
                <input
                    id="lastname"
                    name="lastname"
                    type="text"
                    value="{{ old('lastname', $associate->lastname ?? '') }}"
                    maxlength="200"
                >

                <label class="active" for="lastname">
                    Sobrenome *
                </label>

                @error('lastname')
                    <span class="red-text">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div
            id="legal-name-fields"
            class="legal-fields"
        >
            <div class="input-field col s12 m6">
                <input
                    id="rs"
                    name="rs"
                    type="text"
                    value="{{ old('rs', $associate->rs ?? '') }}"
                    maxlength="255"
                >

                <label class="active" for="rs">
                    Razão Social *
                </label>

                @error('rs')
                    <span class="red-text">{{ $message }}</span>
                @enderror
            </div>
        </div>

    </div>

    {{-- DATA / EMAIL / DOCUMENTOS --}}
    <div class="row">

        <div class="input-field col s12 m3">
            <input
                id="birthday"
                name="birthday"
                type="text"
                value="{{ old('birthday', $associate->birthday ?? '') }}"
                placeholder="dd/mm/aaaa"
            >

            <label class="active" for="birthday">
                Data de aniversário/fundação
            </label>

            @error('birthday')
                <span class="red-text">{{ $message }}</span>
            @enderror
        </div>

        <div class="input-field col s12 m3">
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email', $associate->email ?? '') }}"
                maxlength="300"
            >

            <label class="active" for="email">E-mail</label>

            @error('email')
                <span class="red-text">{{ $message }}</span>
            @enderror
        </div>

        <div class="physical-fields">

            <div class="input-field col s12 m3">
                <input
                    id="rg"
                    name="rg"
                    type="text"
                    value="{{ old('rg', $associate->rg ?? '') }}"
                    maxlength="45"
                >

                <label class="active" for="rg">RG</label>

                @error('rg')
                    <span class="red-text">{{ $message }}</span>
                @enderror
            </div>

            <div class="input-field col s12 m3">
                <input
                    id="cpf"
                    name="cpf"
                    type="text"
                    value="{{ old('cpf', $associate->cpf ?? '') }}"
                    maxlength="14"
                >

                <label class="active" for="cpf">CPF *</label>

                @error('cpf')
                    <span class="red-text">{{ $message }}</span>
                @enderror
            </div>

        </div>

        <div class="legal-fields">

            <div class="input-field col s12 m3">
                <input
                    id="ie"
                    name="ie"
                    type="text"
                    value="{{ old('ie', $associate->ie ?? '') }}"
                    maxlength="45"
                >

                <label class="active" for="ie">
                    Inscrição Estadual
                </label>

                @error('ie')
                    <span class="red-text">{{ $message }}</span>
                @enderror
            </div>

            <div class="input-field col s12 m3">
                <input
                    id="cnpj"
                    name="cnpj"
                    type="text"
                    value="{{ old('cnpj', $associate->cnpj ?? '') }}"
                    maxlength="18"
                >

                <label class="active" for="cnpj">CNPJ *</label>

                @error('cnpj')
                    <span class="red-text">{{ $message }}</span>
                @enderror
            </div>

        </div>

    </div>

    {{-- ENDEREÇO --}}
    <div class="row">

        <div class="input-field col s12 m5">
            <input
                id="address"
                name="address"
                type="text"
                value="{{ old('address', $associate->address ?? '') }}"
                maxlength="300"
            >

            <label class="active" for="address">Endereço</label>
        </div>

        <div class="input-field col s12 m3">
            <input
                id="complement"
                name="complement"
                type="text"
                value="{{ old('complement', $associate->complement ?? '') }}"
                maxlength="45"
            >

            <label class="active" for="complement">
                Complemento
            </label>
        </div>

        <div class="input-field col s12 m2">
            <input
                id="number"
                name="number"
                type="text"
                value="{{ old('number', $associate->number ?? '') }}"
                maxlength="45"
            >

            <label class="active" for="number">Número</label>
        </div>

        <div class="input-field col s12 m2">
            <input
                id="cep"
                name="cep"
                type="text"
                value="{{ old('cep', $associate->cep ?? '') }}"
                maxlength="9"
            >

            <label class="active" for="cep">CEP</label>
        </div>

    </div>

    {{-- ESTADO / CIDADE / BAIRRO --}}
    <div class="row">

        <div class="input-field col s12 m3">
            <select id="state" name="state" required>

                <option value="" disabled>
                    Selecione o estado
                </option>

                @foreach($states as $state)
                    <option
                        value="{{ $state->idEstado }}"
                        {{ (string) old(
                            'state',
                            $associate->state ?? ''
                        ) === (string) $state->idEstado ? 'selected' : '' }}
                    >
                        {{ $state->nome }}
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

                <option value="" disabled selected>
                    Selecione a cidade
                </option>

                @isset($cities)
                    @foreach($cities as $city)
                        <option
                            value="{{ $city->idCidade }}"
                            {{ (string) old(
                                'city',
                                $associate->city ?? ''
                            ) === (string) $city->idCidade ? 'selected' : '' }}
                        >
                            {{ $city->nome }}
                        </option>
                    @endforeach
                @endisset

            </select>

            <label>Cidade *</label>

            @error('city')
                <span class="red-text">{{ $message }}</span>
            @enderror
        </div>

        <div class="input-field col s12 m5">
            <input
                id="district"
                name="district"
                type="text"
                value="{{ old('district', $associate->district ?? '') }}"
                maxlength="45"
            >

            <label class="active" for="district">Bairro</label>
        </div>

    </div>

    {{-- CAMPOS EXCLUSIVOS PF --}}
    <div class="row physical-fields">

        <div class="input-field col s12 m4">
            <input
                id="filiation"
                name="filiation"
                type="text"
                value="{{ old('filiation', $associate->filiation ?? '') }}"
                maxlength="255"
            >

            <label class="active" for="filiation">Filiação</label>
        </div>

        <div class="input-field col s12 m4">
            <input
                id="marital_status"
                name="marital_status"
                type="text"
                value="{{ old(
                    'marital_status',
                    $associate->marital_status ?? ''
                ) }}"
                maxlength="100"
            >

            <label class="active" for="marital_status">
                Estado civil
            </label>
        </div>

        <div class="input-field col s12 m4">
            <input
                id="citizenship"
                name="citizenship"
                type="text"
                value="{{ old(
                    'citizenship',
                    $associate->citizenship ?? ''
                ) }}"
                maxlength="100"
            >

            <label class="active" for="citizenship">
                Naturalidade
            </label>
        </div>

    </div>

</div>

{{-- CONTATOS --}}
<div class="card-panel">

    <div class="row">
        <div class="col s12">
            <h5>Contatos</h5>
        </div>
    </div>

    <div id="contacts-container">

        @foreach($currentContacts as $index => $contact)

            @php
                $contact = is_array($contact)
                    ? $contact
                    : (array) $contact;
            @endphp

            <div class="contact-item row">

                @if(!empty($contact['idcontact']))
                    <input
                        type="hidden"
                        name="contacts[{{ $index }}][idcontact]"
                        value="{{ $contact['idcontact'] }}"
                    >
                @endif

                <div class="input-field col s12 m2">
                    <select
                        name="contacts[{{ $index }}][typecontact]"
                        class="contact-type browser-default"
                    >
                        <option
                            value="1"
                            {{ ($contact['typecontact'] ?? '') == '1'
                                ? 'selected'
                                : '' }}
                        >
                            Telefone
                        </option>

                        <option
                            value="2"
                            {{ ($contact['typecontact'] ?? '') == '2'
                                ? 'selected'
                                : '' }}
                        >
                            E-mail
                        </option>
                    </select>
                </div>

                <div class="input-field col s12 m2">
                    <input
                        name="contacts[{{ $index }}][name]"
                        type="text"
                        value="{{ $contact['name'] ?? '' }}"
                        placeholder="Nome"
                    >
                </div>

                <div class="input-field col s12 m2">
                    <input
                        name="contacts[{{ $index }}][office]"
                        type="text"
                        value="{{ $contact['office'] ?? '' }}"
                        placeholder="Cargo"
                    >
                </div>

                <div class="input-field col s12 m2 phone-contact">
                    <select
                        name="contacts[{{ $index }}][typenum]"
                        class="browser-default"
                    >
                        <option value="">Tipo de telefone</option>

                        <option
                            value="1"
                            {{ ($contact['typenum'] ?? '') == '1'
                                ? 'selected'
                                : '' }}
                        >
                            Comercial
                        </option>

                        <option
                            value="2"
                            {{ ($contact['typenum'] ?? '') == '2'
                                ? 'selected'
                                : '' }}
                        >
                            Celular
                        </option>

                        <option
                            value="3"
                            {{ ($contact['typenum'] ?? '') == '3'
                                ? 'selected'
                                : '' }}
                        >
                            Residencial
                        </option>
                    </select>
                </div>

                <div class="input-field col s12 m2 phone-contact">
                    <input
                        name="contacts[{{ $index }}][number]"
                        type="text"
                        value="{{ $contact['number'] ?? '' }}"
                        placeholder="Número"
                    >
                </div>

                <div class="input-field col s12 m2 email-contact">
                    <input
                        name="contacts[{{ $index }}][email]"
                        type="email"
                        value="{{ $contact['email'] ?? '' }}"
                        placeholder="E-mail"
                    >
                </div>

                <input
                    type="hidden"
                    name="contacts[{{ $index }}][obs]"
                    value="{{ $contact['obs'] ?? '' }}"
                >

                <div class="col s12 m1">
                    <button
                        type="button"
                        class="btn-small red remove-contact"
                    >
                        <i class="material-icons">delete</i>
                    </button>
                </div>

            </div>

        @endforeach

    </div>

    <div class="row">
        <div class="col s12">
            <button
                type="button"
                id="add-contact"
                class="btn blue"
            >
                <i class="material-icons left">add</i>
                Adicionar contato
            </button>
        </div>
    </div>

</div>

{{-- SÓCIOS --}}
<div
    id="partners-panel"
    class="card-panel legal-fields"
>

    <div class="row">

        <div class="col s12">
            <h5>Sócios *</h5>
        </div>

        <div class="input-field col s12 m9">

            <select
                id="partner-select"
                class="browser-default"
            >
                <option value="">
                    Selecione um sócio
                </option>

                @foreach($availablePartners as $partner)
                    <option
                        value="{{ $partner->idperson }}"
                        data-name="{{ $partner->firstname }} {{ $partner->lastname }}"
                        data-cpf="{{ $partner->cpf }}"
                    >
                        {{ $partner->firstname }}
                        {{ $partner->lastname }}
                        — {{ $partner->cpf }}
                    </option>
                @endforeach

            </select>

        </div>

        <div class="col s12 m3" style="margin-top:10px;">
            <button
                type="button"
                id="add-partner"
                class="btn blue"
            >
                <i class="material-icons left">person_add</i>
                Adicionar
            </button>
        </div>

    </div>

    <table class="striped responsive-table">

        <thead>
            <tr>
                <th>Nome</th>
                <th>CPF</th>
                <th width="80">Ação</th>
            </tr>
        </thead>

        <tbody id="partners-container">

            @foreach($currentPartners as $index => $partner)

                @php
                    $partner = is_array($partner)
                        ? $partner
                        : (array) $partner;
                @endphp

                <tr class="partner-item">

                    <td>
                        {{ $partner['firstname'] ?? '' }}
                        {{ $partner['lastname'] ?? '' }}
                    </td>

                    <td>{{ $partner['cpf'] ?? '' }}</td>

                    <td>
                        @if(!empty($partner['idpartner']))
                            <input
                                type="hidden"
                                name="partners[{{ $index }}][idpartner]"
                                value="{{ $partner['idpartner'] }}"
                            >
                        @endif

                        <input
                            type="hidden"
                            name="partners[{{ $index }}][idperson]"
                            value="{{ $partner['idperson'] ?? '' }}"
                        >

                        <button
                            type="button"
                            class="btn-small red remove-partner"
                        >
                            <i class="material-icons">delete</i>
                        </button>
                    </td>

                </tr>

            @endforeach

        </tbody>

    </table>

    @error('partners')
        <span class="red-text">{{ $message }}</span>
    @enderror

</div>

{{-- BOTÕES --}}
<div class="card-panel">

    <div class="row">

        <div class="col s12 m4">
            <p>* Campos obrigatórios</p>
        </div>

        <div class="col s12 m8 right-align">

            <a
                href="{{ route('associate.index') }}"
                class="btn grey"
            >
                <i class="material-icons left">arrow_back</i>
                Voltar
            </a>

            <button type="submit" class="btn green">
                <i class="material-icons left">check</i>
                {{ $buttonText }}
            </button>

        </div>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const personInputs = document.querySelectorAll('.person-type');
    const physicalFields = document.querySelectorAll('.physical-fields');
    const legalFields = document.querySelectorAll('.legal-fields');

    const firstnameLabel = document.getElementById('firstname-label');
    const cpf = document.getElementById('cpf');
    const lastname = document.getElementById('lastname');
    const cnpj = document.getElementById('cnpj');
    const rs = document.getElementById('rs');

    function getPersonType() {
        const checked = document.querySelector(
            'input[name="person"]:checked'
        );

        const hidden = document.querySelector(
            'input[name="person"][type="hidden"]'
        );

        return checked?.value || hidden?.value || '1';
    }

    function updatePersonFields() {
        const type = getPersonType();
        const isPhysical = type === '1';

        physicalFields.forEach(function (element) {
            element.style.display = isPhysical ? '' : 'none';
        });

        legalFields.forEach(function (element) {
            element.style.display = isPhysical ? 'none' : '';
        });

        firstnameLabel.textContent = isPhysical
            ? 'Nome'
            : 'Nome fantasia';

        if (lastname) {
            lastname.required = isPhysical;
        }

        if (cpf) {
            cpf.required = isPhysical;
        }

        if (rs) {
            rs.required = !isPhysical;
        }

        if (cnpj) {
            cnpj.required = !isPhysical;
        }
    }

    personInputs.forEach(function (input) {
        input.addEventListener('change', updatePersonFields);
    });

    updatePersonFields();

    /*
     * Estado e cidade
     */
    const stateSelect = document.getElementById('state');
    const citySelect = document.getElementById('city');

    stateSelect?.addEventListener('change', function () {
        const stateId = this.value;

        citySelect.innerHTML =
            '<option value="" disabled selected>Carregando...</option>';

        fetch(`{{ url('/associate/cities') }}/${stateId}`)
            .then(function (response) {
                if (!response.ok) {
                    throw new Error('Erro ao buscar cidades.');
                }

                return response.json();
            })
            .then(function (cities) {
                citySelect.innerHTML =
                    '<option value="" disabled selected>Selecione a cidade</option>';

                cities.forEach(function (city) {
                    const option = document.createElement('option');

                    option.value = city.idCidade;
                    option.textContent = city.nome;

                    citySelect.appendChild(option);
                });

                M.FormSelect.init(citySelect);
            })
            .catch(function () {
                citySelect.innerHTML =
                    '<option value="" disabled selected>Erro ao carregar</option>';

                M.FormSelect.init(citySelect);
            });
    });

    M.FormSelect.init(document.querySelectorAll('select:not(.browser-default)'));

    /*
     * Contatos
     */
    let contactIndex = {{ count($currentContacts) }};

    const contactsContainer =
        document.getElementById('contacts-container');

    document
        .getElementById('add-contact')
        ?.addEventListener('click', function () {
            const template = `
                <div class="contact-item row">

                    <div class="input-field col s12 m2">
                        <select
                            name="contacts[${contactIndex}][typecontact]"
                            class="contact-type browser-default"
                        >
                            <option value="1">Telefone</option>
                            <option value="2">E-mail</option>
                        </select>
                    </div>

                    <div class="input-field col s12 m2">
                        <input
                            name="contacts[${contactIndex}][name]"
                            type="text"
                            placeholder="Nome"
                        >
                    </div>

                    <div class="input-field col s12 m2">
                        <input
                            name="contacts[${contactIndex}][office]"
                            type="text"
                            placeholder="Cargo"
                        >
                    </div>

                    <div class="input-field col s12 m2 phone-contact">
                        <select
                            name="contacts[${contactIndex}][typenum]"
                            class="browser-default"
                        >
                            <option value="">Tipo de telefone</option>
                            <option value="1">Comercial</option>
                            <option value="2">Celular</option>
                            <option value="3">Residencial</option>
                        </select>
                    </div>

                    <div class="input-field col s12 m2 phone-contact">
                        <input
                            name="contacts[${contactIndex}][number]"
                            type="text"
                            placeholder="Número"
                        >
                    </div>

                    <div
                        class="input-field col s12 m2 email-contact"
                        style="display:none;"
                    >
                        <input
                            name="contacts[${contactIndex}][email]"
                            type="email"
                            placeholder="E-mail"
                        >
                    </div>

                    <input
                        type="hidden"
                        name="contacts[${contactIndex}][obs]"
                        value=""
                    >

                    <div class="col s12 m1">
                        <button
                            type="button"
                            class="btn-small red remove-contact"
                        >
                            <i class="material-icons">delete</i>
                        </button>
                    </div>

                </div>
            `;

            contactsContainer.insertAdjacentHTML(
                'beforeend',
                template
            );

            contactIndex++;
        });

    function updateContactType(contactItem) {
        const select = contactItem.querySelector('.contact-type');
        const phoneFields = contactItem.querySelectorAll('.phone-contact');
        const emailFields = contactItem.querySelectorAll('.email-contact');

        const isPhone = select?.value === '1';

        phoneFields.forEach(function (field) {
            field.style.display = isPhone ? '' : 'none';
        });

        emailFields.forEach(function (field) {
            field.style.display = isPhone ? 'none' : '';
        });
    }

    document.querySelectorAll('.contact-item').forEach(updateContactType);

    contactsContainer?.addEventListener('change', function (event) {
        if (event.target.classList.contains('contact-type')) {
            updateContactType(
                event.target.closest('.contact-item')
            );
        }
    });

    contactsContainer?.addEventListener('click', function (event) {
        const button = event.target.closest('.remove-contact');

        if (button) {
            button.closest('.contact-item').remove();
        }
    });

    /*
     * Sócios
     */
    let partnerIndex = {{ count($currentPartners) }};

    const partnerSelect =
        document.getElementById('partner-select');

    const partnersContainer =
        document.getElementById('partners-container');

    document
        .getElementById('add-partner')
        ?.addEventListener('click', function () {
            const selectedOption =
                partnerSelect.options[partnerSelect.selectedIndex];

            if (!selectedOption || !selectedOption.value) {
                M.toast({
                    html: 'Selecione um sócio.',
                    classes: 'orange'
                });

                return;
            }

            const selectedId = selectedOption.value;

            const alreadyAdded = partnersContainer.querySelector(
                `input[name$="[idperson]"][value="${selectedId}"]`
            );

            if (alreadyAdded) {
                M.toast({
                    html: 'Este sócio já foi adicionado.',
                    classes: 'orange'
                });

                return;
            }

            const name = selectedOption.dataset.name || '';
            const cpfValue = selectedOption.dataset.cpf || '';

            const row = `
                <tr class="partner-item">

                    <td>${name}</td>

                    <td>${cpfValue}</td>

                    <td>
                        <input
                            type="hidden"
                            name="partners[${partnerIndex}][idperson]"
                            value="${selectedId}"
                        >

                        <button
                            type="button"
                            class="btn-small red remove-partner"
                        >
                            <i class="material-icons">delete</i>
                        </button>
                    </td>

                </tr>
            `;

            partnersContainer.insertAdjacentHTML(
                'beforeend',
                row
            );

            partnerIndex++;
            partnerSelect.value = '';
        });

    partnersContainer?.addEventListener('click', function (event) {
        const button = event.target.closest('.remove-partner');

        if (button) {
            button.closest('.partner-item').remove();
        }
    });

    /*
     * Validação de sócios para PJ
     */
    document
        .getElementById('associate-form')
        ?.addEventListener('submit', function (event) {
            const type = getPersonType();

            if (
                type === '2' &&
                !partnersContainer.querySelector('.partner-item')
            ) {
                event.preventDefault();

                M.toast({
                    html: 'Adicione pelo menos um sócio.',
                    classes: 'red'
                });
            }
        });
});
</script>