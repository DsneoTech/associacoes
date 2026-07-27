<div class="row">

    <div class="input-field col s12 m6">

        <input
            id="description"
            name="description"
            type="text"
            value="{{ old('description', $movement->description ?? '') }}"
            maxlength="60"
            required
        >

        <label class="active" for="description">
            Descrição *
        </label>


        @error('description')

            <span class="red-text">
                {{ $message }}
            </span>

        @enderror

    </div>


</div>


<div class="row">

    <div class="col s12 right-align">


        <a href="{{ route('movement.index') }}"
           class="btn grey">

            <i class="material-icons left">
                arrow_back
            </i>

            Voltar

        </a>


        <button type="submit"
                class="btn green">

            <i class="material-icons left">
                check
            </i>

            Salvar

        </button>


    </div>

</div>