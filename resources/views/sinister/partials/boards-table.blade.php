<div class="card-panel">

    <h5>Veículos envolvidos</h5>

    <table class="striped responsive-table">

        <thead>
            <tr>
                <th>Placa</th>
                <th>Chassi</th>
                <th>Tipo de sinistro</th>
            </tr>
        </thead>

        <tbody>

            @forelse($sinister->boards as $board)

                <tr>
                    <td>{{ $board['board'] ?: '-' }}</td>
                    <td>{{ $board['frame'] ?: '-' }}</td>
                    <td>{{ $sinisterTypes[$board['sinistertype']] ?? '-' }}</td>
                </tr>

            @empty

                <tr>
                    <td colspan="3" class="center">
                        Nenhum veículo encontrado.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

</div>
