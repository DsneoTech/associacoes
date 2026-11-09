<div class="card-panel" id="new-progress">

    <h5>Cadastrar andamento</h5>

    <form
        method="POST"
        action="{{ route('sinister.progress.store', $sinister->idsinister) }}"
        enctype="multipart/form-data"
        id="progress-form"
    >
        @csrf

        <div class="row">

            <div class="input-field col s12 m5">

                <select
                    id="typeprogress"
                    name="typeprogress"
                    required
                >
                    <option value="" disabled {{ old('typeprogress') ? '' : 'selected' }}>
                        Selecione uma opção
                    </option>

                    @foreach($progressTypes as $value => $name)
                        @continue($value === 1)

                        <option
                            value="{{ $value }}"
                            {{ (string) old('typeprogress') === (string) $value ? 'selected' : '' }}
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

            <div class="input-field col s12 m7">

                <input
                    id="progress-title"
                    name="title"
                    type="text"
                    value="{{ old('title') }}"
                    maxlength="100"
                >

                <label class="active" for="progress-title">
                    Título <span class="progress-required">*</span>
                </label>

                @error('title')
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
                    Descrição <span class="progress-required">*</span>
                </label>

                @error('description')
                    <span class="red-text">{{ $message }}</span>
                @enderror

            </div>

        </div>

        <p id="closing-info" class="orange-text text-darken-3" style="display:none;">
            O fechamento encerra o sinistro com a data de hoje.
            Depois disso não é possível cadastrar nem excluir andamentos.
        </p>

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
                        accept="image/jpeg,image/png,.pdf,.doc,.docx,.xls,.xlsx"
                    >
                </div>

                <div class="file-path-wrapper">
                    <input
                        class="file-path validate"
                        type="text"
                        placeholder="Selecione um ou mais arquivos"
                    >
                </div>

                <small class="grey-text">
                    Imagens (JPG, PNG), PDF, Word ou Excel. Máximo de 10 MB por arquivo.
                </small>

                @error('files.*')
                    <br>
                    <span class="red-text">{{ $message }}</span>
                @enderror

            </div>

        </div>

        <div class="row" style="margin-bottom:0;">

            <div class="col s12 m4">
                <p>* Campos obrigatórios</p>
            </div>

            <div class="col s12 m8 right-align">

                <button
                    type="submit"
                    id="btn-progress-submit"
                    class="btn green"
                >
                    <i class="material-icons left">check</i>
                    Cadastrar andamento
                </button>

            </div>

        </div>

    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('progress-form');
    const typeProgress = document.getElementById('typeprogress');
    const title = document.getElementById('progress-title');
    const description = document.getElementById('progress-description');
    const closingInfo = document.getElementById('closing-info');
    const submitButton = document.getElementById('btn-progress-submit');

    /*
     * Como no antigo: no fechamento título e descrição são automáticos
     */
    function updateProgressFields() {
        const isClosing = typeProgress.value === '3';

        title.disabled = isClosing;
        description.disabled = isClosing;

        title.required = !isClosing;
        description.required = !isClosing;

        if (isClosing) {
            title.value = '';
            description.value = '';
        }

        document.querySelectorAll('.progress-required').forEach(function (mark) {
            mark.style.display = isClosing ? 'none' : '';
        });

        closingInfo.style.display = isClosing ? '' : 'none';

        M.updateTextFields();
    }

    typeProgress.addEventListener('change', updateProgressFields);
    updateProgressFields();

    form.addEventListener('submit', function (event) {
        if (
            typeProgress.value === '3' &&
            !confirm('Deseja encerrar este sinistro?')
        ) {
            event.preventDefault();
            return;
        }

        submitButton.disabled = true;
    });
});
</script>
