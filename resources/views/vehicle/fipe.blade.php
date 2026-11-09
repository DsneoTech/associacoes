@extends('layouts.app')

@section('content')

<div class="container">

    <h4>Atualizar veículos pela tabela FIPE</h4>
    <p>Aqui você pode atualizar todos os veículos cadastrados que estejam vinculados à tabela FIPE.</p>

    <div class="card-panel">

        <div class="row" style="margin-bottom:0;">

            <div class="col s12 m8">

                <p>
                    <strong>Pendentes neste mês:</strong>
                    <span id="fipe-pending">{{ $pending }}</span>
                    {{ $pending === 1 ? 'veículo' : 'veículos' }}
                </p>

                <p>
                    <strong>Última atualização:</strong>
                    {{ $lastupdate ? \Carbon\Carbon::parse($lastupdate)->format('d/m/Y') : '-' }}
                </p>

                <p class="grey-text">
                    São atualizados os veículos ativos com motor que ainda não foram atualizados
                    neste mês. Se a atualização for interrompida, basta clicar novamente para continuar.
                </p>

            </div>

            <div class="col s12 m4 right-align">

                <button
                    type="button"
                    id="btn-update-fipe"
                    class="btn btn-large green"
                    {{ $pending ? '' : 'disabled' }}
                >
                    <i class="material-icons left">sync</i>
                    Atualizar
                </button>

            </div>

        </div>

        {{-- PROGRESSO --}}
        <div id="fipe-progress" style="display:none;">

            <div class="progress">
                <div
                    id="fipe-progress-bar"
                    class="determinate"
                    style="width:0%"
                ></div>
            </div>

            <p class="center">
                Atualizando <span id="fipe-progress-text"></span>.
                Não saia desta tela nem desligue o computador.
            </p>

        </div>

    </div>


    {{-- RESULTADO --}}
    <div id="fipe-result" class="card-panel" style="display:none;">

        <h5>Resultado</h5>

        <p>
            Foram atualizados
            <strong id="fipe-success">0</strong>
            veículos.
        </p>

        <p id="fipe-stopped" class="orange-text text-darken-3" style="display:none;"></p>

        <div id="fipe-errors" style="display:none;">

            <p class="red-text">
                Erro ao atualizar
                <strong id="fipe-error-count">0</strong>
                veículos.
            </p>

            <table class="striped responsive-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Placa</th>
                        <th>Motivo</th>
                    </tr>
                </thead>
                <tbody id="fipe-error-rows"></tbody>
            </table>

        </div>

    </div>

</div>


<script>
document.addEventListener('DOMContentLoaded', function () {
    const button = document.getElementById('btn-update-fipe');

    const progress = document.getElementById('fipe-progress');
    const progressBar = document.getElementById('fipe-progress-bar');
    const progressText = document.getElementById('fipe-progress-text');

    const resultPanel = document.getElementById('fipe-result');
    const errorPanel = document.getElementById('fipe-errors');
    const errorRows = document.getElementById('fipe-error-rows');
    const stoppedMessage = document.getElementById('fipe-stopped');

    let running = false;

    /*
     * Evita sair da tela no meio da atualização
     */
    window.addEventListener('beforeunload', function (event) {
        if (running) {
            event.preventDefault();
            event.returnValue = '';
        }
    });

    button?.addEventListener('click', async function () {
        const total = Number(document.getElementById('fipe-pending').textContent) || 0;

        let processed = 0;
        let success = 0;
        let skip = [];
        let errors = [];
        let stopped = null;

        running = true;
        button.disabled = true;

        progress.style.display = '';
        resultPanel.style.display = 'none';
        updateProgress(0, total);

        try {
            while (true) {
                const response = await fetch(@json(route('vehicle.fipe.update-batch')), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': @json(csrf_token()),
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ skip: skip })
                });

                if (!response.ok) {
                    throw new Error('Erro ao atualizar a FIPE.');
                }

                const data = await response.json();

                success += data.successnumber;
                errors = errors.concat(data.errorboards);
                skip = skip.concat(
                    data.errorboards.map(function (item) {
                        return item.idvehicle;
                    })
                );

                processed += data.successnumber + data.errorboards.length;
                updateProgress(processed, total);

                if (data.stopped) {
                    stopped = data.stopped;
                    break;
                }

                // Nada processado neste lote: evita repetir indefinidamente
                if (data.remaining === 0 || (data.successnumber + data.errorboards.length) === 0) {
                    break;
                }
            }
        } catch (error) {
            M.toast({
                html: 'Erro ao atualizar a FIPE. Clique em Atualizar para continuar.',
                classes: 'red',
                displayLength: 6000
            });
        }

        running = false;
        progress.style.display = 'none';

        showResult(success, errors, stopped);

        const pending = Math.max(total - success, 0);
        document.getElementById('fipe-pending').textContent = pending;
        button.disabled = pending === 0;
    });

    function updateProgress(processed, total) {
        const percent = total ? Math.min(100, Math.round(processed * 100 / total)) : 100;

        progressBar.style.width = percent + '%';
        progressText.textContent = processed + ' de ' + total;
    }

    function showResult(success, errors, stopped) {
        document.getElementById('fipe-success').textContent = success;
        document.getElementById('fipe-error-count').textContent = errors.length;

        errorRows.innerHTML = '';

        errors.forEach(function (item, index) {
            const row = document.createElement('tr');

            [index + 1, item.board, item.message].forEach(function (value) {
                const cell = document.createElement('td');
                cell.textContent = value;
                row.appendChild(cell);
            });

            errorRows.appendChild(row);
        });

        errorPanel.style.display = errors.length ? '' : 'none';

        stoppedMessage.textContent = stopped
            ? stopped + ' A atualização continua de onde parou na próxima execução.'
            : '';
        stoppedMessage.style.display = stopped ? '' : 'none';

        resultPanel.style.display = '';
    }
});
</script>

@endsection
