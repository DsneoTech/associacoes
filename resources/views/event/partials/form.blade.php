<div class="card-panel">

    <h5>Dados</h5>

    <div class="row">

        {{-- ASSOCIADO --}}
        <div class="input-field col s12 m6">

            @if($isEditing)

                <input
                    id="associate"
                    type="text"
                    value="{{ $event->associate }}"
                    readonly
                >

                <input
                    type="hidden"
                    name="idperson"
                    value="{{ $event->idperson }}"
                >

                <label class="active" for="associate">
                    Associado
                </label>

            @else

                <input
                    id="associate-search"
                    type="text"
                    autocomplete="off"
                    placeholder="Digite o nome do associado"
                >

                <input
                    id="idperson"
                    name="idperson"
                    type="hidden"
                    value="{{ old('idperson') }}"
                >

                <label class="active" for="associate-search">
                    Associado *
                </label>

                <div
                    id="associate-results"
                    class="collection"
                    style="display:none; position:absolute; z-index:1000; width:100%;"
                ></div>

                @error('idperson')
                    <span class="red-text">{{ $message }}</span>
                @enderror

            @endif

        </div>

        {{-- TÍTULO --}}
        <div class="input-field col s12 m6">

            <input
                id="title"
                name="title"
                type="text"
                value="{{ old('title', $event->title ?? '') }}"
                maxlength="300"
                required
            >

            <label class="active" for="title">
                Título *
            </label>

            @error('title')
                <span class="red-text">{{ $message }}</span>
            @enderror

        </div>

    </div>

    <div class="row">

        {{-- TIPO DO EVENTO --}}
        <div class="input-field col s12 m6">

            <select
                id="eventtype"
                name="eventtype"
                required
            >
                <option value="" disabled>
                    Selecione uma opção
                </option>

                @foreach($eventTypes as $value => $name)
                    <option
                        value="{{ $value }}"
                        {{ (string) old(
                            'eventtype',
                            $event->eventtype ?? ''
                        ) === (string) $value ? 'selected' : '' }}
                    >
                        {{ $name }}
                    </option>
                @endforeach
            </select>

            <label>Tipo do evento *</label>

            @error('eventtype')
                <span class="red-text">{{ $message }}</span>
            @enderror

        </div>

        {{-- DATA --}}
        <div class="input-field col s12 m6">

            <input
                id="dateevent"
                name="dateevent"
                type="text"
                value="{{ old(
                    'dateevent',
                    $event->dateevent ?? ''
                ) }}"
                placeholder="dd/mm/aaaa"
                required
            >

            <label class="active" for="dateevent">
                Data do evento *
            </label>

            @error('dateevent')
                <span class="red-text">{{ $message }}</span>
            @enderror

        </div>

    </div>

    <div class="row">

        {{-- RESPONSÁVEL --}}
        <div class="input-field col s12">

            <input
                id="responsible"
                name="responsible"
                type="text"
                value="{{ old(
                    'responsible',
                    $event->responsible ?? ''
                ) }}"
                maxlength="100"
                required
            >

            <label class="active" for="responsible">
                Responsável *
            </label>

            @error('responsible')
                <span class="red-text">{{ $message }}</span>
            @enderror

        </div>

    </div>

</div>

<div class="card-panel">

    <div class="row">

        <div class="col s12 m4">
            <p>* Campos obrigatórios</p>
        </div>

        <div class="col s12 m8 right-align">

            <a
                href="{{ route('event.index') }}"
                class="btn grey"
            >
                <i class="material-icons left">arrow_back</i>
                Voltar
            </a>

            <button
                type="submit"
                class="btn green"
            >
                <i class="material-icons left">check</i>
                {{ $buttonText }}
            </button>

        </div>

    </div>

</div>

@if(!$isEditing)

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('associate-search');
    const idPersonInput = document.getElementById('idperson');
    const results = document.getElementById('associate-results');

    let timer = null;

    searchInput.addEventListener('input', function () {
        clearTimeout(timer);

        idPersonInput.value = '';

        const search = this.value.trim();

        if (search.length < 2) {
            results.innerHTML = '';
            results.style.display = 'none';
            return;
        }

        timer = setTimeout(function () {
            fetch(
                `{{ route('event.associates.search') }}?search=${encodeURIComponent(search)}`,
                {
                    headers: {
                        'Accept': 'application/json'
                    }
                }
            )
            .then(function (response) {
                return response.json();
            })
            .then(function (associates) {
                results.innerHTML = '';

                if (!associates.length) {
                    results.innerHTML = `
                        <div class="collection-item">
                            Nenhum associado encontrado.
                        </div>
                    `;

                    results.style.display = 'block';
                    return;
                }

                associates.forEach(function (associate) {
                    const item = document.createElement('a');

                    item.href = '#';
                    item.className = 'collection-item';
                    item.textContent = associate.fullname;

                    item.addEventListener('click', function (event) {
                        event.preventDefault();

                        searchInput.value = associate.fullname;
                        idPersonInput.value = associate.idperson;

                        results.innerHTML = '';
                        results.style.display = 'none';
                    });

                    results.appendChild(item);
                });

                results.style.display = 'block';
            });
        }, 300);
    });

    document.addEventListener('click', function (event) {
        if (
            !results.contains(event.target) &&
            event.target !== searchInput
        ) {
            results.style.display = 'none';
        }
    });
});
</script>

@endif

<script>
document.addEventListener('DOMContentLoaded', function () {
    M.FormSelect.init(document.querySelectorAll('select'));
});
</script>