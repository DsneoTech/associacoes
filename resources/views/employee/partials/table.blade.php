<div class="card-panel">

    <table class="striped responsive-table">

        <thead>
            <tr>
                <th>ID Pessoa</th>
                <th>Nome</th>
                <th>Sobrenome</th>
                <th>CPF</th>
                <th>E-mail</th>
                <th>Permissão</th>
                <th width="210">Ações</th>
            </tr>
        </thead>

        <tbody>

            @forelse($employees as $employee)

                <tr>
                    <td>{{ $employee->id }}</td>

                    <td>{{ $employee->firstname }}</td>

                    <td>{{ $employee->lastname }}</td>

                    <td>{{ $employee->cpf }}</td>

                    <td>{{ $employee->email }}</td>

                    <td>{{ $employee->permission }}</td>

                    <td>
                        <div style="display:flex; gap:5px; align-items:center;">

                            <a
                                href="{{ route('employee.show', $employee->id) }}"
                                class="btn-small blue">
                                <i class="material-icons">visibility</i>
                            </a>

                            <a
                                href="{{ route('employee.edit', $employee->id) }}"
                                class="btn-small orange">
                                <i class="material-icons">edit</i>
                            </a>

                            <form
                                action="{{ route('employee.reset-password', $employee->id) }}"
                                method="POST"
                                style="margin:0;">

                                @csrf
                                @method('PATCH')

                                <button
                                    type="submit"
                                    onclick="return confirm('Deseja resetar a senha deste funcionário?')"
                                    class="btn-small grey">
                                    <i class="material-icons">vpn_key</i>
                                </button>

                            </form>

                            <form
                                action="{{ route('employee.destroy', $employee->id) }}"
                                method="POST"
                                style="margin:0;">

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    onclick="return confirm('Deseja desativar este funcionário?')"
                                    class="btn-small red">
                                    <i class="material-icons">delete</i>
                                </button>

                            </form>

                        </div>
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="7" class="center">
                        Nenhum registro encontrado
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

    <div class="center-align" style="margin-top:20px;">
        {{ $employees->appends($filters)->links('vendor.pagination.default') }}
    </div>

</div>