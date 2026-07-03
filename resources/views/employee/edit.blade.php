@extends('layouts.app')

@section('content')

<div class="container">

    <h4>Editar funcionário</h4>
    <p>Agora você pode editar os dados do funcionário conforme desejar.</p>

    <form method="POST" action="{{ route('employee.update', $employee->id) }}">
        @csrf
        @method('PUT')

        @include('employee.partials.form', [
            'employee' => $employee,
            'contacts' => old('contacts', $employee->contacts ?? []),
            'cities' => $cities ?? []
        ])

    </form>

</div>

@endsection