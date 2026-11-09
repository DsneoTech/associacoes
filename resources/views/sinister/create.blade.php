@extends('layouts.app')

@section('content')

@php
    $boardErrors = collect($errors->getMessages())
        ->filter(fn ($messages, $key) => str_starts_with($key, 'boards'))
        ->flatten()
        ->unique()
        ->values();
@endphp

<div class="container">

    <h4>Cadastrar sinistro</h4>
    <p>Aqui você pode cadastrar um novo sinistro.</p>

    <form
        method="POST"
        action="{{ route('sinister.store') }}"
        id="sinister-form"
    >
        @csrf

        <div class="card-panel">

            <h5>Dados</h5>

            <div class="row">

                {{-- DATA DO SINISTRO --}}
                <div class="input-field col s12 m4">

                    <input
                        id="datesinister"
                        name="datesinister"
                        type="text"
                        value="{{ old('datesinister') }}"
                        placeholder="dd/mm/aaaa"
                        maxlength="10"
                        autocomplete="off"
                        required
                    >

                    <label class="active" for="datesinister">
                        Data do sinistro *
                    </label>

                    @error('datesinister')
                        <span class="red-text">{{ $message }}</span>
                    @enderror

                </div>

            </div>

            <div class="row">

                {{-- ASSOCIADO --}}
                <div class="input-field col s12 m8">

                    <input
                        id="associate-search"
                        name="associatename"
                        type="text"
                        value="{{ old('associatename') }}"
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

                </div>

                {{-- ANEXAR VEÍCULOS DO ASSOCIADO --}}
                <div class="col s12 m4" style="margin-top:25px;">

                    <label>
                        <input
                            id="see-boards"
                            type="checkbox"
                            class="filled-in"
                        >
                        <span>Anexar veículos do associado ao sinistro?</span>
                    </label>

                </div>

            </div>

            {{-- SINISTRO NOS ÚLTIMOS 12 MESES --}}
            <div id="has-sinister" class="card-panel center white-text" style="display:none;"></div>

        </div>

        <div class="card-panel">

            <h5>Veículos</h5>

            <div class="row">

                <div class="input-field col s12 m8">

                    <input
                        id="board-search"
                        type="text"
                        placeholder="Digite aqui a placa"
                        autocomplete="off"
                    >

                    <label class="active" for="board-search">
                        Placa do veículo
                    </label>

                </div>

                <div class="input-field col s12 m4">

                    <button
                        type="button"
                        id="btn-add-board"
                        class="btn blue"
                    >
                        <i class="material-icons left">search</i>
                        Pesquisar/Adicionar
                    </button>

                </div>

            </div>

            <table id="boards-table" class="striped" style="display:none;">

                <thead>
                    <tr>
                        <th>Placa</th>
                        <th>Última ocorrência</th>
                        <th>Tipo de sinistro *</th>
                        <th width="80">Excluir</th>
                    </tr>
                </thead>

                <tbody id="boards-rows"></tbody>

            </table>

            <p id="boards-empty" class="center">
                Nenhum veículo anexado. Para criar o sinistro deve-se ter pelo menos um veículo.
            </p>

            @foreach($boardErrors as $message)
                <p class="red-text center">{{ $message }}</p>
            @endforeach

        </div>

        <div class="card-panel">

            <div class="row" style="margin-bottom:0;">

                <div class="col s12 m4">
                    <p>* Campos obrigatórios</p>
                </div>

                <div class="col s12 m8 right-align">

                    <a
                        href="{{ route('sinister.index') }}"
                        class="btn grey"
                    >
                        <i class="material-icons left">arrow_back</i>
                        Voltar
                    </a>

                    <button
                        type="submit"
                        id="btn-submit"
                        class="btn green"
                    >
                        <i class="material-icons left">check</i>
                        Cadastrar
                    </button>

                </div>

            </div>

        </div>

    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const sinisterTypes = @json($sinisterTypes);

    const dateInput = document.getElementById('datesinister');
    const searchInput = document.getElementById('associate-search');
    const idPersonInput = document.getElementById('idperson');
    const results = document.getElementById('associate-results');
    const seeBoards = document.getElementById('see-boards');
    const hasSinisterPanel = document.getElementById('has-sinister');

    const boardInput = document.getElementById('board-search');
    const addBoardButton = document.getElementById('btn-add-board');
    const boardsTable = document.getElementById('boards-table');
    const boardsRows = document.getElementById('boards-rows');
    const boardsEmpty = document.getElementById('boards-empty');
    const submitButton = document.getElementById('btn-submit');

    /*
     * Lista de veículos do sinistro.
     * Em caso de erro de validação, volta com o que foi enviado.
     */
    let boards = Object.values(@json(old('boards', []))).map(function (item) {
        return {
            idvehicle: Number(item.idvehicle),
            board: item.board || '',
            lastdate: item.lastdate || '',
            sinistertype: item.sinistertype || ''
        };
    });

    let timer = null;

    /*
     * DATA: máscara dd/mm/aaaa
     */
    dateInput.addEventListener('input', function () {
        let value = this.value.replace(/\D/g, '').slice(0, 8);

        if (value.length > 4) {
            value = value.slice(0, 2) + '/' + value.slice(2, 4) + '/' + value.slice(4);
        } else if (value.length > 2) {
            value = value.slice(0, 2) + '/' + value.slice(2);
        }

        this.value = value;

        if (value.length === 10 && idPersonInput.value) {
            loadAssociateVehicles(false);
        }
    });

    /*
     * ASSOCIADO
     */
    searchInput.addEventListener('input', function () {
        clearTimeout(timer);

        idPersonInput.value = '';
        hasSinisterPanel.style.display = 'none';
        updateSubmit();

        const search = this.value.trim();

        if (search.length < 2) {
            results.innerHTML = '';
            results.style.display = 'none';
            return;
        }

        timer = setTimeout(function () {
            fetch(
                `{{ route('sinister.associates.search') }}?search=${encodeURIComponent(search)}`,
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
                    const empty = document.createElement('div');
                    empty.className = 'collection-item';
                    empty.textContent = 'Nenhum associado encontrado.';
                    results.appendChild(empty);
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

                        updateSubmit();
                        loadAssociateVehicles(seeBoards.checked);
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

    seeBoards.addEventListener('change', function () {
        if (this.checked && idPersonInput.value) {
            loadAssociateVehicles(true);
        }
    });

    /*
     * Veículos do associado + aviso de sinistro nos últimos 12 meses
     */
    function loadAssociateVehicles(addBoards) {
        const date = dateInput.value.length === 10 ? dateInput.value : '';

        const url = @json(route('sinister.associates.vehicles', '__ID__'))
            .replace('__ID__', idPersonInput.value);

        fetch(`${url}?date=${encodeURIComponent(date)}`, {
            headers: {
                'Accept': 'application/json'
            }
        })
        .then(function (response) {
            return response.json();
        })
        .then(function (data) {
            if (addBoards) {
                data.listboards.forEach(addBoard);
                renderBoards();
            }

            showHasSinister(data.hassinister);
        })
        .catch(function () {
            M.toast({
                html: 'Erro ao buscar dados do associado.',
                classes: 'red'
            });
        });
    }

    function showHasSinister(hasSinister) {
        if (hasSinister === null || hasSinister === undefined) {
            hasSinisterPanel.style.display = 'none';
            return;
        }

        hasSinisterPanel.classList.toggle('red', hasSinister);
        hasSinisterPanel.classList.toggle('green', !hasSinister);

        hasSinisterPanel.textContent = hasSinister
            ? 'Este associado teve registro de sinistro nos últimos 12 meses.'
            : 'Este associado não teve registro de sinistro nos últimos 12 meses.';

        hasSinisterPanel.style.display = '';
    }

    /*
     * VEÍCULOS
     */
    addBoardButton.addEventListener('click', searchBoard);

    boardInput.addEventListener('keydown', function (event) {
        if (event.key === 'Enter') {
            event.preventDefault();
            searchBoard();
        }
    });

    function searchBoard() {
        const board = boardInput.value.trim();

        if (!board) {
            return;
        }

        addBoardButton.disabled = true;

        fetch(`{{ route('sinister.vehicle') }}?board=${encodeURIComponent(board)}`, {
            headers: {
                'Accept': 'application/json'
            }
        })
        .then(function (response) {
            return response.ok ? response.json() : null;
        })
        .then(function (vehicle) {
            if (!vehicle || !addBoard(vehicle)) {
                M.toast({
                    html: 'Veículo não encontrado ou já foi adicionado à lista.',
                    classes: 'orange'
                });
                return;
            }

            boardInput.value = '';
            renderBoards();
        })
        .catch(function () {
            M.toast({
                html: 'Erro ao buscar veículo.',
                classes: 'red'
            });
        })
        .finally(function () {
            addBoardButton.disabled = false;
        });
    }

    function addBoard(vehicle) {
        const exists = boards.some(function (item) {
            return item.idvehicle === Number(vehicle.idvehicle);
        });

        if (exists) {
            return false;
        }

        boards.push({
            idvehicle: Number(vehicle.idvehicle),
            board: vehicle.board || '',
            lastdate: vehicle.lastdate || '',
            sinistertype: ''
        });

        return true;
    }

    function renderBoards() {
        boardsRows.innerHTML = '';

        boards.forEach(function (item, index) {
            const row = document.createElement('tr');

            const boardCell = document.createElement('td');
            boardCell.textContent = item.board.toUpperCase();

            ['idvehicle', 'board', 'lastdate'].forEach(function (field) {
                const hidden = document.createElement('input');
                hidden.type = 'hidden';
                hidden.name = `boards[${index}][${field}]`;
                hidden.value = item[field];
                boardCell.appendChild(hidden);
            });

            const lastDateCell = document.createElement('td');
            lastDateCell.textContent = item.lastdate || 'Sem registros';

            const typeCell = document.createElement('td');
            const select = document.createElement('select');
            select.className = 'browser-default';
            select.name = `boards[${index}][sinistertype]`;
            select.required = true;

            const placeholder = document.createElement('option');
            placeholder.value = '';
            placeholder.disabled = true;
            placeholder.textContent = 'Selecione uma opção';
            select.appendChild(placeholder);

            Object.entries(sinisterTypes).forEach(function ([value, name]) {
                const option = document.createElement('option');
                option.value = value;
                option.textContent = name;
                select.appendChild(option);
            });

            select.value = String(item.sinistertype || '');

            select.addEventListener('change', function () {
                item.sinistertype = this.value;
            });

            typeCell.appendChild(select);

            const removeCell = document.createElement('td');
            const removeButton = document.createElement('button');
            removeButton.type = 'button';
            removeButton.className = 'btn-small red';
            removeButton.title = 'Remover item';
            removeButton.innerHTML = '<i class="material-icons">delete</i>';

            removeButton.addEventListener('click', function () {
                boards.splice(index, 1);
                renderBoards();
            });

            removeCell.appendChild(removeButton);

            row.append(boardCell, lastDateCell, typeCell, removeCell);
            boardsRows.appendChild(row);
        });

        boardsTable.style.display = boards.length ? '' : 'none';
        boardsEmpty.style.display = boards.length ? 'none' : '';

        updateSubmit();
    }

    /*
     * Como no antigo: só cadastra com associado e pelo menos um veículo
     */
    function updateSubmit() {
        submitButton.disabled = !idPersonInput.value || !boards.length;
    }

    renderBoards();

    if (idPersonInput.value) {
        loadAssociateVehicles(false);
    }
});
</script>

@endsection

@if($errors->any())
<script>
document.addEventListener('DOMContentLoaded', function () {
    M.toast({
        html: @json($errors->first()),
        classes: 'red',
        displayLength: 4000
    });
});
</script>
@endif
