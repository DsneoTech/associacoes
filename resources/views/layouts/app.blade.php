<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title','ASSOCIACOES')</title>

    {{-- MATERIALIZE --}}
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">


    {{-- ICONES --}}
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons"
          rel="stylesheet">


    {{-- CSS DO SISTEMA --}}
    <link rel="stylesheet"
          href="{{ asset('css/style.css') }}">

</head>


<body class="bg-system">


{{-- BARRA SUPERIOR --}}
@include('layouts.navbar')


{{-- MENU LATERAL --}}
@include('layouts.navleft')



{{-- CONTEÚDO --}}
<div class="main">

    @yield('content')

</div>




{{-- MATERIALIZE --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>



<script>

document.addEventListener('DOMContentLoaded', function() {


    /*
    |--------------------------------------------------------------------------
    | COLLAPSIBLE MENU
    |--------------------------------------------------------------------------
    */

    let collapsible =
        document.querySelectorAll('.collapsible');


    M.Collapsible.init(collapsible,{
        accordion:true
    });



    /*
    |--------------------------------------------------------------------------
    | DROPDOWN USER
    |--------------------------------------------------------------------------
    */

    let dropdown =
        document.querySelectorAll('.dropdown-trigger');


    M.Dropdown.init(dropdown,{
        constrainWidth:false,
        coverTrigger:false
    });


});

</script>



</body>
</html>