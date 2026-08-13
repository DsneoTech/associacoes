<div class="card-panel" id="new-progress">

    <h5>Cadastrar andamento</h5>

    <form
        method="POST"
        action="{{ route('event.progress.store', $event->idevent) }}"
        enctype="multipart/form-data"
    >
        @csrf

        <div class="row">

            <div class="input-field col s12 m4">

                <select
                    id="typeprogress"
                    name="typeprogress"
                    required
                >
                    <option value="" disabled selected>
                        Selecione uma opção
                    </option>

                    @foreach($progressTypes as $value => $name)
                        <option
                            value="{{ $value }}"
                            {{ old('typeprogress') == $value ? 'selected' : '' }}
                        >
                            {{ $name }}
                        </option>
                    @endforeach
                </select>

                <label>Tipo de andamento *</label>

                @error('typeprogress')
                    <span class="red-text">{{ $message }}</span>
                @enderror

            </div>

            <div class="input-field col s12 m4">

                <input
                    id="progress-title"
                    name="title"
                    type="text"
                    value="{{ old('title') }}"
                    maxlength="300"
                >

                <label class="active" for="progress-title">
                    Título
                </label>

                @error('title')
                    <span class="red-text">{{ $message }}</span>
                @enderror

            </div>

            <div class="input-field col s12 m4">

                <input
                    id="progress-date"
                    name="date"
                    type="text"
                    value="{{ old('date', now()->format('d/m/Y')) }}"
                    placeholder="dd/mm/aaaa"
                    required
                >

                <label class="active" for="progress-date">
                    Data *
                </label>

                @error('date')
                    <span class="red-text">{{ $message }}</span>
                @enderror

            </div>

        </div>

        <div class="row">

            <div class="input-field col s12">

                <textarea
                    id="progress-description"
                    name="description"
                    class="materialize-textarea"
                >{{ old('description') }}</textarea>

                <label class="active" for="progress-description">
                    Descrição
                </label>

                @error('description')
                    <span class="red-text">{{ $message }}</span>
                @enderror

            </div>

        </div>

        <div class="row">

            <div class="file-field input-field col s12">

                <div class="btn blue">
                    <span>
                        <i class="material-icons left">attach_file</i>
                        Arquivos
                    </span>

                    <input
                        type="file"
                        name="files[]"
                        multiple
                        accept="image/*,.pdf,.doc,.docx,.xls,.xlsx"
                    >
                </div>

                <div class="file-path-wrapper">
                    <input
                        class="file-path validate"
                        type="text"
                        placeholder="Selecione um ou mais arquivos"
                    >
                </div>

                @error('files.*')
                    <span class="red-text">{{ $message }}</span>
                @enderror

            </div>

        </div>

        <div class="right-align">

            <button
                type="submit"
                class="btn green"
            >
                <i class="material-icons left">check</i>
                Cadastrar andamento
            </button>

        </div>

    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const typeProgress = document.getElementById('typeprogress');
    const title = document.getElementById('progress-title');
    const description = document.getElementById('progress-description');

    function updateProgressFields() {
        const isClosing = typeProgress.value === '3';
        const isNormalProgress = typeProgress.value === '2';

        title.disabled = isClosing;
        description.disabled = isClosing;

        title.required = !isClosing;
        description.required = isNormalProgress;

        if (isClosing) {
            title.value = '';
            description.value = '';
        }

        M.updateTextFields();
    }

    typeProgress.addEventListener('change', updateProgressFields);
    updateProgressFields();
});
</script>