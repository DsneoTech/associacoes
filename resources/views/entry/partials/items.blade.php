{{--
    Itens (parcelas) do lançamento.
    Variáveis: $rubrics, $movements, $initialItems
--}}

@php
    $itemErrors = collect($errors->getMessages())
        ->filter(fn ($messages, $key) => str_starts_with($key, 'items'))
        ->flatten()
        ->unique()
        ->values();
@endphp

<div class="card-panel">

    <div class="row" style="margin-bottom:0;">

        <div class="col s12 m8">
            <h5>Itens do lançamento</h5>
            <small>É necessário ao menos um item para salvar o lançamento.</small>
        </div>

        <div class="col s12 m4 right-align" style="margin-top:15px;">
            <button
                type="button"
                id="btn-new-item"
                class="btn green"
            >
                <i class="material-icons left">add</i>
                Adicionar item
            </button>
        </div>

    </div>

    <table id="items-table" class="striped responsive-table" style="display:none;">

        <thead>
            <tr>
                <th>Núm.</th>
                <th>Rubrica</th>
                <th>Sub rubrica</th>
                <th>Movimentação</th>
                <th>Vencimento</th>
                <th class="right-align">Valor R$</th>
                <th>Situação</th>
                <th width="110">Ações</th>
            </tr>
        </thead>

        <tbody id="items-rows"></tbody>

        <tfoot>
            <tr>
                <th colspan="5" class="right-align">Total</th>
                <th id="items-total" class="right-align"></th>
                <th colspan="2"></th>
            </tr>
        </tfoot>

    </table>

    <p id="items-empty" class="center">
        Nenhum item adicionado.
    </p>

    <div id="items-inputs"></div>

    @foreach($itemErrors as $message)
        <p class="red-text center">{{ $message }}</p>
    @endforeach

</div>


{{-- MODAL DO ITEM --}}
<div id="item-modal" class="modal modal-fixed-footer">

    <div class="modal-content">

        <h5 id="item-modal-title">Adicionar item ao lançamento</h5>

        <div id="item-mode-row" class="row">

            <div class="col s12 m4">
                <label>
                    <input name="item-mode" type="radio" value="single" checked>
                    <span>Item único</span>
                </label>
            </div>

            <div class="col s12 m4">
                <label>
                    <input name="item-mode" type="radio" value="interval">
                    <span>Criar parcelas automático</span>
                </label>
            </div>

            <div class="col s12 m4">
                <label>
                    <input name="item-mode" type="radio" value="fixed">
                    <span>Parcelas automático com dia fixo</span>
                </label>
            </div>

        </div>

        <div class="row">

            <div class="input-field col s12 m6">
                <select id="item-rubric" class="browser-default">
                    <option value="">Selecione a rubrica</option>
                    @foreach($rubrics as $rubric)
                        <option value="{{ $rubric->id }}">{{ $rubric->description }}</option>
                    @endforeach
                </select>
                <label class="active">Rubrica *</label>
            </div>

            <div class="input-field col s12 m6" style="position:relative;">
                <input
                    id="item-subrubric"
                    type="text"
                    autocomplete="off"
                    placeholder="Escolha a rubrica e digite para buscar"
                    disabled
                >
                <label class="active" for="item-subrubric">Sub rubrica *</label>

                <div
                    id="item-subrubric-results"
                    class="collection"
                    style="display:none; position:absolute; z-index:1000; width:100%; max-height:220px; overflow-y:auto;"
                ></div>
            </div>

        </div>

        <div class="row">

            <div class="input-field col s12">
                <select id="item-movement" class="browser-default">
                    <option value="">Selecione</option>
                    @foreach($movements as $movement)
                        <option value="{{ $movement->id }}">{{ $movement->description }}</option>
                    @endforeach
                </select>
                <label class="active">Movimentação referente a: *</label>
            </div>

        </div>

        <div class="row">

            <div id="item-parcels-field" class="input-field col s12 m4" style="display:none;">
                <input id="item-parcels" type="number" min="1" max="360" step="1">
                <label class="active" for="item-parcels">Número de parcelas *</label>
            </div>

            <div id="item-interval-field" class="input-field col s12 m4" style="display:none;">
                <input id="item-interval" type="number" min="1" max="365" step="1">
                <label class="active" for="item-interval">Intervalo de dias *</label>
            </div>

        </div>

        <div class="row">

            <div class="input-field col s12 m6">
                <input
                    id="item-duedate"
                    type="text"
                    class="date-mask"
                    placeholder="dd/mm/aaaa"
                    maxlength="10"
                    autocomplete="off"
                >
                <label class="active" for="item-duedate" id="item-duedate-label">Data vencimento *</label>
            </div>

            <div class="input-field col s12 m6">
                <input id="item-value" type="number" min="0" step="0.01">
                <label class="active" for="item-value" id="item-value-label">Valor R$ *</label>
            </div>

        </div>

        <div class="row">

            <div class="input-field col s12">
                <input id="item-obs" type="text" maxlength="1000">
                <label class="active" for="item-obs">Observações</label>
            </div>

        </div>

        <div id="item-quit-row" class="row">

            <div class="col s12">
                <label>
                    <input id="item-quit" type="checkbox" class="filled-in">
                    <span>Item quitado?</span>
                </label>
            </div>

        </div>

        <div id="item-paid-fields" class="row" style="display:none;">

            <div class="input-field col s12 m4">
                <input
                    id="item-paydate"
                    type="text"
                    class="date-mask"
                    placeholder="dd/mm/aaaa"
                    maxlength="10"
                    autocomplete="off"
                >
                <label class="active" for="item-paydate">Data pagamento *</label>
            </div>

            <div class="input-field col s12 m4">
                <input id="item-mulct" type="number" min="0" step="0.01">
                <label class="active" for="item-mulct">Multa R$</label>
            </div>

            <div class="input-field col s12 m4">
                <input id="item-discount" type="number" min="0" step="0.01">
                <label class="active" for="item-discount">Desconto R$</label>
            </div>

        </div>

        <p id="item-modal-error" class="red-text" style="display:none;"></p>

    </div>

    <div class="modal-footer">
        <span class="left grey-text" style="margin:12px 0 0 12px;">* Campos obrigatórios</span>

        <button type="button" class="modal-close btn-flat">Cancelar</button>

        <button type="button" id="btn-save-item" class="btn green">
            <i class="material-icons left">check</i>
            <span id="btn-save-item-text">Adicionar</span>
        </button>
    </div>

</div>


<script>
document.addEventListener('DOMContentLoaded', function () {
    const movements = @json($movements->pluck('description', 'id'));
    const subRubricsUrl = @json(route('entry.subrubrics', '__ID__'));

    let items = @json($initialItems).map(normalizeItem);
    let editingIndex = null;
    let subRubrics = [];
    const subRubricsCache = {};

    const modalElement = document.getElementById('item-modal');
    const modal = M.Modal.init(modalElement, { dismissible: false });

    const el = function (id) { return document.getElementById(id); };

    const field = {
        rubric: el('item-rubric'),
        subrubric: el('item-subrubric'),
        subrubricResults: el('item-subrubric-results'),
        movement: el('item-movement'),
        parcels: el('item-parcels'),
        interval: el('item-interval'),
        duedate: el('item-duedate'),
        value: el('item-value'),
        obs: el('item-obs'),
        quit: el('item-quit'),
        paydate: el('item-paydate'),
        mulct: el('item-mulct'),
        discount: el('item-discount')
    };

    let selectedSubRubric = null;

    /*
     * ------------------------------------------------------------
     * LISTA DE ITENS
     * ------------------------------------------------------------
     */

    function normalizeItem(item) {
        return {
            id: item.id || '',
            itemstatus: String(item.itemstatus || ''),
            idrubric: String(item.idrubric || ''),
            descriptionrubric: item.descriptionrubric || '',
            idsubrubric: String(item.idsubrubric || ''),
            descriptionsubrubric: item.descriptionsubrubric || '',
            idmovement: String(item.idmovement || ''),
            duedate: item.duedate || '',
            value: item.value === null || item.value === undefined ? '' : String(item.value),
            obs: item.obs || '',
            paydate: item.paydate || '',
            mulct: item.mulct === null || item.mulct === undefined ? '' : String(item.mulct),
            discount: item.discount === null || item.discount === undefined ? '' : String(item.discount)
        };
    }

    function money(value) {
        return Number(value || 0).toLocaleString('pt-BR', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    /* Item já quitado no banco não pode ser alterado (regra do antigo) */
    function isLocked(item) {
        return item.id && item.itemstatus === '2';
    }

    function renderItems() {
        const rows = el('items-rows');
        const inputs = el('items-inputs');

        rows.innerHTML = '';
        inputs.innerHTML = '';

        let total = 0;

        items.forEach(function (item, index) {
            total += Number(item.value || 0);

            const row = document.createElement('tr');

            [
                (index + 1) + '/' + items.length,
                item.descriptionrubric || '-',
                item.descriptionsubrubric || '-',
                movements[item.idmovement] || '-',
                item.duedate,
            ].forEach(function (text) {
                const cell = document.createElement('td');
                cell.textContent = text;
                row.appendChild(cell);
            });

            const valueCell = document.createElement('td');
            valueCell.className = 'right-align';
            valueCell.textContent = money(item.value);
            row.appendChild(valueCell);

            const statusCell = document.createElement('td');
            statusCell.innerHTML = item.paydate
                ? '<span class="green-text">Quitado</span>'
                : '<span class="blue-text">Em aberto</span>';
            row.appendChild(statusCell);

            const actionsCell = document.createElement('td');

            if (isLocked(item)) {
                actionsCell.innerHTML = '<i class="material-icons green-text" title="Item quitado">done</i>';
            } else {
                const wrapper = document.createElement('div');
                wrapper.style.cssText = 'display:flex; gap:5px;';

                const edit = document.createElement('button');
                edit.type = 'button';
                edit.className = 'btn-small orange';
                edit.title = 'Editar';
                edit.innerHTML = '<i class="material-icons">edit</i>';
                edit.addEventListener('click', function () { openModal(index); });

                const remove = document.createElement('button');
                remove.type = 'button';
                remove.className = 'btn-small red';
                remove.title = 'Excluir';
                remove.innerHTML = '<i class="material-icons">delete</i>';
                remove.addEventListener('click', function () {
                    if (confirm('Deseja excluir este item?')) {
                        items.splice(index, 1);
                        renderItems();
                    }
                });

                wrapper.append(edit, remove);
                actionsCell.appendChild(wrapper);
            }

            row.appendChild(actionsCell);
            rows.appendChild(row);

            ['id', 'idsubrubric', 'idmovement', 'duedate', 'value', 'obs', 'paydate', 'mulct', 'discount']
                .forEach(function (name) {
                    if (name === 'id' && !item.id) {
                        return;
                    }

                    const hidden = document.createElement('input');
                    hidden.type = 'hidden';
                    hidden.name = `items[${index}][${name}]`;
                    hidden.value = item[name];
                    inputs.appendChild(hidden);
                });
        });

        el('items-total').textContent = money(total);
        el('items-table').style.display = items.length ? '' : 'none';
        el('items-empty').style.display = items.length ? 'none' : '';

        document.dispatchEvent(new CustomEvent('entry-items-changed', {
            detail: { count: items.length }
        }));
    }

    /*
     * ------------------------------------------------------------
     * MODAL
     * ------------------------------------------------------------
     */

    el('btn-new-item').addEventListener('click', function () {
        openModal(null);
    });

    function currentMode() {
        return document.querySelector('input[name="item-mode"]:checked').value;
    }

    function setMode(mode) {
        document.querySelector(`input[name="item-mode"][value="${mode}"]`).checked = true;
        updateModeFields();
    }

    function updateModeFields() {
        const mode = currentMode();
        const isSingle = mode === 'single';

        el('item-parcels-field').style.display = isSingle ? 'none' : '';
        el('item-interval-field').style.display = mode === 'interval' ? '' : 'none';
        el('item-quit-row').style.display = isSingle ? '' : 'none';

        if (!isSingle) {
            field.quit.checked = false;
        }

        el('item-duedate-label').textContent = isSingle ? 'Data vencimento *' : 'Data inicial vencimento *';
        el('item-value-label').textContent = isSingle ? 'Valor R$ *' : 'Valor de cada parcela R$ *';

        updatePaidFields();
    }

    function updatePaidFields() {
        el('item-paid-fields').style.display = field.quit.checked ? '' : 'none';
    }

    document.querySelectorAll('input[name="item-mode"]').forEach(function (radio) {
        radio.addEventListener('change', updateModeFields);
    });

    field.quit.addEventListener('change', updatePaidFields);

    function openModal(index) {
        editingIndex = index;

        const item = index === null ? normalizeItem({}) : items[index];

        el('item-modal-title').textContent = index === null
            ? 'Adicionar item ao lançamento'
            : 'Editar item do lançamento';

        el('btn-save-item-text').textContent = index === null ? 'Adicionar' : 'Salvar';

        el('item-mode-row').style.display = index === null ? '' : 'none';
        setMode('single');

        field.rubric.value = item.idrubric;
        field.movement.value = item.idmovement;
        field.parcels.value = '';
        field.interval.value = '';
        field.duedate.value = item.duedate;
        field.value.value = item.value;
        field.obs.value = item.obs;
        field.quit.checked = !!item.paydate;
        field.paydate.value = item.paydate;
        field.mulct.value = item.mulct;
        field.discount.value = item.discount;

        selectedSubRubric = item.idsubrubric
            ? { id: item.idsubrubric, description: item.descriptionsubrubric }
            : null;

        field.subrubric.value = item.descriptionsubrubric;
        field.subrubricResults.style.display = 'none';

        updatePaidFields();
        showModalError('');
        loadSubRubrics(item.idrubric, true);

        modal.open();
    }

    function showModalError(message) {
        const error = el('item-modal-error');
        error.textContent = message;
        error.style.display = message ? '' : 'none';
    }

    /*
     * RUBRICA / SUB RUBRICA
     */
    field.rubric.addEventListener('change', function () {
        selectedSubRubric = null;
        field.subrubric.value = '';
        loadSubRubrics(this.value, false);
    });

    function loadSubRubrics(idRubric, keepSelection) {
        subRubrics = [];
        field.subrubric.disabled = !idRubric;

        if (!idRubric) {
            return;
        }

        if (subRubricsCache[idRubric]) {
            subRubrics = subRubricsCache[idRubric];
            afterLoadSubRubrics(keepSelection);
            return;
        }

        fetch(subRubricsUrl.replace('__ID__', idRubric), {
            headers: { 'Accept': 'application/json' }
        })
        .then(function (response) { return response.json(); })
        .then(function (list) {
            subRubricsCache[idRubric] = list;

            if (field.rubric.value === String(idRubric)) {
                subRubrics = list;
                afterLoadSubRubrics(keepSelection);
            }
        })
        .catch(function () {
            M.toast({ html: 'Erro ao buscar sub rubricas.', classes: 'red' });
        });
    }

    function afterLoadSubRubrics(keepSelection) {
        if (!subRubrics.length) {
            M.toast({ html: 'Nenhuma sub rubrica encontrada para a rubrica.', classes: 'orange' });
        }

        if (!keepSelection) {
            field.subrubric.focus();
            showSubRubrics('');
        }
    }

    function showSubRubrics(search) {
        const results = field.subrubricResults;
        const term = search.trim().toLowerCase();

        results.innerHTML = '';

        const found = subRubrics
            .filter(function (sub) {
                return !term || String(sub.description).toLowerCase().includes(term);
            })
            .slice(0, 50);

        found.forEach(function (sub) {
            const option = document.createElement('a');
            option.href = '#';
            option.className = 'collection-item';
            option.textContent = sub.description;

            option.addEventListener('click', function (event) {
                event.preventDefault();
                selectedSubRubric = { id: String(sub.id), description: sub.description };
                field.subrubric.value = sub.description;
                results.style.display = 'none';
            });

            results.appendChild(option);
        });

        results.style.display = found.length ? 'block' : 'none';
    }

    field.subrubric.addEventListener('input', function () {
        selectedSubRubric = null;
        showSubRubrics(this.value);
    });

    field.subrubric.addEventListener('focus', function () {
        showSubRubrics(selectedSubRubric ? '' : this.value);
    });

    modalElement.addEventListener('click', function (event) {
        if (
            !field.subrubricResults.contains(event.target) &&
            event.target !== field.subrubric
        ) {
            field.subrubricResults.style.display = 'none';
        }
    });

    /*
     * DATAS
     */
    function parseDate(text) {
        const match = /^(\d{2})\/(\d{2})\/(\d{4})$/.exec(text || '');

        if (!match) {
            return null;
        }

        const date = new Date(Number(match[3]), Number(match[2]) - 1, Number(match[1]));

        return date.getDate() === Number(match[1]) && date.getMonth() === Number(match[2]) - 1
            ? date
            : null;
    }

    function formatDate(date) {
        return String(date.getDate()).padStart(2, '0') + '/' +
            String(date.getMonth() + 1).padStart(2, '0') + '/' +
            date.getFullYear();
    }

    function addDays(date, days) {
        const result = new Date(date);
        result.setDate(result.getDate() + days);
        return result;
    }

    /*
     * Parcelas por intervalo (EntryService.GenerateParcels):
     * vencimento no sábado vai +2 dias, no domingo +1;
     * a próxima parcela conta a partir da anterior.
     */
    function intervalDates(start, total, interval) {
        const dates = [];
        let date = new Date(start);

        for (let i = 0; i < total; i++) {
            if (i > 0) {
                date = addDays(date, interval);
            }

            if (date.getDay() === 0) {
                date = addDays(date, 1);
            } else if (date.getDay() === 6) {
                date = addDays(date, 2);
            }

            dates.push(formatDate(date));
        }

        return dates;
    }

    /*
     * Parcelas com dia fixo: mesmo dia todo mês;
     * se o dia não existe no mês, usa o último dia.
     */
    function fixedDayDates(start, total) {
        const dates = [];
        const day = start.getDate();

        for (let i = 0; i < total; i++) {
            const year = start.getFullYear();
            const month = start.getMonth() + i;
            const lastDay = new Date(year, month + 1, 0).getDate();

            dates.push(formatDate(new Date(year, month, Math.min(day, lastDay))));
        }

        return dates;
    }

    document.querySelectorAll('.date-mask').forEach(function (input) {
        input.addEventListener('input', function () {
            let value = this.value.replace(/\D/g, '').slice(0, 8);

            if (value.length > 4) {
                value = value.slice(0, 2) + '/' + value.slice(2, 4) + '/' + value.slice(4);
            } else if (value.length > 2) {
                value = value.slice(0, 2) + '/' + value.slice(2);
            }

            this.value = value;
        });
    });

    /*
     * SALVAR ITEM
     */
    el('btn-save-item').addEventListener('click', function () {
        const mode = editingIndex === null ? currentMode() : 'single';
        const duedate = parseDate(field.duedate.value);
        const isPaid = mode === 'single' && field.quit.checked;

        if (!field.rubric.value) {
            return showModalError('Selecione a rubrica.');
        }

        if (!selectedSubRubric) {
            return showModalError('Selecione a sub rubrica na lista.');
        }

        if (!field.movement.value) {
            return showModalError('Selecione a movimentação.');
        }

        if (!duedate) {
            return showModalError('Informe uma data de vencimento válida (dd/mm/aaaa).');
        }

        if (field.value.value === '' || Number(field.value.value) < 0) {
            return showModalError('Informe o valor.');
        }

        if (isPaid && !parseDate(field.paydate.value)) {
            return showModalError('Informe uma data de pagamento válida (dd/mm/aaaa).');
        }

        const total = parseInt(field.parcels.value, 10);
        const interval = parseInt(field.interval.value, 10);

        if (mode !== 'single' && !(total >= 1 && total <= 360)) {
            return showModalError('Informe o número de parcelas (1 a 360).');
        }

        if (mode === 'interval' && !(interval >= 1)) {
            return showModalError('Informe o intervalo de dias.');
        }

        const base = {
            idrubric: field.rubric.value,
            descriptionrubric: field.rubric.options[field.rubric.selectedIndex].text,
            idsubrubric: selectedSubRubric.id,
            descriptionsubrubric: selectedSubRubric.description,
            idmovement: field.movement.value,
            value: Number(field.value.value).toFixed(2),
            obs: field.obs.value.trim()
        };

        if (mode === 'single') {
            const item = Object.assign(
                editingIndex === null ? normalizeItem({}) : items[editingIndex],
                base,
                {
                    duedate: formatDate(duedate),
                    paydate: isPaid ? field.paydate.value : '',
                    mulct: isPaid && field.mulct.value !== '' ? Number(field.mulct.value).toFixed(2) : '',
                    discount: isPaid && field.discount.value !== '' ? Number(field.discount.value).toFixed(2) : ''
                }
            );

            if (editingIndex === null) {
                items.push(item);
            } else {
                items[editingIndex] = item;
            }
        } else {
            const dates = mode === 'interval'
                ? intervalDates(duedate, total, interval)
                : fixedDayDates(duedate, total);

            dates.forEach(function (date) {
                items.push(normalizeItem(Object.assign({}, base, { duedate: date })));
            });
        }

        renderItems();
        modal.close();
    });

    renderItems();
});
</script>
