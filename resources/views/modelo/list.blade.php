@extends('layouts.app')

@section('content')

<div class="row">

<div class="col s12">
<h5>Modelos cadastrados</h5>
<p>Veja agora todos modelos cadastrados até o momento.</p>
</div>

<div class="col s12">
<div class="card-panel">

<div class="row">

<div class="col s12 m6">
<input type="text" id="search" placeholder="Buscar modelo..." onkeyup="filterTable()">
</div>

<div class="col s12 m6 right-align">
<a href="{{ route('modelo.create') }}" class="btn green">
Novo modelo
</a>
</div>

</div>

<table class="striped responsive-table" id="tableModel">

<thead>
<tr>
<th>ID</th>
<th>Marca</th>
<th>Descrição</th>
<th>Ações</th>
</tr>
</thead>

<tbody>

@foreach($modelos as $item)

<tr>

<td>{{ $item->idModeloVeiculo }}</td>

<td>{{ $item->marca->Descricao ?? '-' }}</td>

<td>{{ $item->Descricao }}</td>

<td>

<a href="{{ route('modelo.show',$item->idModeloVeiculo) }}" class="btn-small blue">
<i class="material-icons">visibility</i>
</a>

<a href="{{ route('modelo.edit',$item->idModeloVeiculo) }}" class="btn-small orange">
<i class="material-icons">edit</i>
</a>

<button onclick="openDelete({{ $item->idModeloVeiculo }})" class="btn-small red">
<i class="material-icons">delete</i>
</button>

</td>

</tr>

@endforeach

</tbody>

</table>

</div>
</div>

</div>

<div id="modalDelete" class="modal">

<div class="modal-content">
<h5>Excluir modelo</h5>
<p>Deseja realmente excluir?</p>
</div>

<div class="modal-footer">

<a href="#!" class="modal-close btn grey">Cancelar</a>

<a id="btnConfirmDelete" class="btn red">Excluir</a>

</div>

</div>

<script>

let idDelete = null;

document.addEventListener('DOMContentLoaded', function() {

var elems = document.querySelectorAll('.modal');
M.Modal.init(elems);

});

function openDelete(id){

idDelete = id;

let modal = M.Modal.getInstance(document.getElementById('modalDelete'));

modal.open();

}

document.getElementById('btnConfirmDelete').onclick = function(){

fetch('/modelo/excluir/'+idDelete)

.then(()=>{

M.toast({
html:'Modelo desativado <button onclick="undoDelete()" class="btn-flat toast-action">DESFAZER</button>',
displayLength:5000
});

location.reload();

});

}

function undoDelete(){

fetch('/modelo/undo/'+idDelete)

.then(()=>{

M.toast({html:'Ação desfeita'});

location.reload();

});

}

function filterTable(){

let input = document.getElementById("search");
let filter = input.value.toLowerCase();
let rows = document.querySelectorAll("#tableModel tbody tr");

rows.forEach(row => {

let text = row.innerText.toLowerCase();

row.style.display = text.includes(filter) ? "" : "none";

});

}

</script>

@endsection