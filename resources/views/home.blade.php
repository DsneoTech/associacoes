@extends('layouts.app')

@section('content')

<div class="row">

<div class="col s12 m6 l4">
<div class="card center">
<div class="card-content">

<i class="material-icons large green-text text-darken-2">local_shipping</i>

<h5>Veículos ativos</h5>

<h4>{{ $totalVehicle ?? 0 }}</h4>

</div>
</div>
</div>


<div class="col s12 m6 l4">
<div class="card center">
<div class="card-content">

<i class="material-icons large green-text text-darken-2">group</i>

<h5>Associados ativos</h5>

<h4>{{ $totalAssociates ?? 0 }}</h4>

</div>
</div>
</div>


<div class="col s12 m6 l4">
<div class="card center">
<div class="card-content">

<i class="material-icons large green-text text-darken-2">person</i>

<h5>Motoristas</h5>

<h4>{{ $totalDrivers ?? 0 }}</h4>

</div>
</div>
</div>


<div class="col s12 m6 l4">
<div class="card center">
<div class="card-content">

<i class="material-icons large green-text text-darken-2">warning</i>

<h5>Sinistros</h5>

<h4>{{ $totalSinister ?? 0 }}</h4>

</div>
</div>
</div>


<div class="col s12 m6 l4">
<div class="card center">
<div class="card-content">

<i class="material-icons large green-text text-darken-2">event</i>

<h5>Eventos</h5>

<h4>{{ $totalEvents ?? 0 }}</h4>

</div>
</div>
</div>


<div class="col s12 m6 l4">
<div class="card center">
<div class="card-content">

<i class="material-icons large green-text text-darken-2">assignment</i>

<h5>Vistorias</h5>

<h4>{{ $totalInspections ?? 0 }}</h4>

</div>
</div>
</div>

</div>

@endsection