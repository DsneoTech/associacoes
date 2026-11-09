<nav class="top-navbar cromo-green">


    <div class="nav-wrapper">



        {{-- BOTÃO MENU --}}
        <a href="#"
           class="left menu-button">

            <i class="material-icons">
                menu
            </i>

        </a>



        {{-- LOGO --}}
        <a href="#"
           class="brand-logo">

            ASCARS

        </a>




        {{-- USUARIO --}}
        <ul class="right">


            <li>


                <a class="dropdown-trigger"
                   href="#"
                   data-target="dropdown-user">


                    <i class="material-icons left">
                        account_circle
                    </i>


                    {{ Auth::user()->pessoa->Nome ?? 'Usuário' }}



                    <i class="material-icons right">
                        arrow_drop_down
                    </i>


                </a>



            </li>


        </ul>



    </div>


</nav>




{{-- DROPDOWN USUARIO --}}
<ul id="dropdown-user"
    class="dropdown-content">



    <li>


        <a href="{{ route('profile.show') }}">

            <i class="material-icons">
                person
            </i>


            Perfil


        </a>


    </li>




    <li class="divider"></li>




    <li>


        <a href="{{ route('logout') }}"

           onclick="
           event.preventDefault();
           document.getElementById('logout-form').submit();
           ">


            <i class="material-icons">
                exit_to_app
            </i>


            Sair


        </a>


    </li>


</ul>





<form id="logout-form"
      action="{{ route('logout') }}"
      method="POST"
      style="display:none;">


    @csrf


</form>