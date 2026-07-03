<div class="card-panel">

    <div class="row">

        <div class="input-field col s12">
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $permission['name'] ?? '') }}"
                required
            >

            <label class="active" for="name">Nome permissão *</label>

            @error('name')
                <span class="red-text">{{ $message }}</span>
            @enderror
        </div>

    </div>

    @foreach($permission['menu'] as $rootIndex => $root)

        <div class="row">

            <div class="col s12">
                <h5>{{ $root['menuraiz'] }}</h5>
            </div>

            <input
                type="hidden"
                name="menu[{{ $rootIndex }}][menuraiz]"
                value="{{ $root['menuraiz'] }}"
            >

            @foreach($root['submenu'] as $subIndex => $sub)

                <div class="col s12 m4" style="margin-bottom:12px;">

                    <label>
                        <input
                            type="hidden"
                            name="menu[{{ $rootIndex }}][submenu][{{ $subIndex }}][id]"
                            value="{{ $sub['id'] }}"
                        >

                        <input
                            type="hidden"
                            name="menu[{{ $rootIndex }}][submenu][{{ $subIndex }}][nome]"
                            value="{{ $sub['nome'] }}"
                        >

                        <input
                            type="checkbox"
                            name="menu[{{ $rootIndex }}][submenu][{{ $subIndex }}][selected]"
                            value="1"
                            {{ old(
                                "menu.$rootIndex.submenu.$subIndex.selected",
                                $sub['selected'] ?? false
                            ) ? 'checked' : '' }}
                        >

                        <span>{{ $sub['nome'] }}</span>
                    </label>

                </div>

            @endforeach

        </div>

    @endforeach

</div>

<div class="card-panel">

    <div class="row">

        <div class="col s12 right-align">

            <a href="{{ route('permission.index') }}" class="btn grey">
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