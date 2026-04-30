<!DOCTYPE html>
<html lang="pt-br">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>@yield('title','ASSOCIACOES')</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">

<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

<link rel="stylesheet" href="{{ asset('css/style.css') }}">

</head>

<body class="bg-system">

@include('layouts.navleft')

<div class="main">

    @yield('content')

</div>

<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>

<script src="{{ asset('js/jquery.min.js') }}"></script>
<script src="{{ asset('js/materialize.min.js') }}"></script> -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>

<script>
// document.addEventListener('DOMContentLoaded', function() {

// var elems = document.querySelectorAll('.collapsible');
// M.Collapsible.init(elems, {
// accordion: true
// });

// });

// $(document).ready(function(){

// $('.collapsible').collapsible();

// $(".dropdown-button").dropdown({
// constrainWidth: false,
// belowOrigin: true
// });

// });
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {

var collapsible = document.querySelectorAll('.collapsible');
M.Collapsible.init(collapsible);

var dropdown = document.querySelectorAll('.dropdown-trigger');
M.Dropdown.init(dropdown,{
constrainWidth:false,
coverTrigger:false
});

});
</script>

</body>
</html>