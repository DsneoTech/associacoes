<div>

<ul id="nav-mobile"
class="side-nav fixed leftside-navigation collapsible"
data-collapsible="accordion">

<li class="user-details cromo-green">

<a class="dropdown-trigger profile-btn"
href="#"
data-target="dropdown-user">

<span class="user-name">
{{ Auth::user()->pessoa->Nome ?? 'Usuário' }}
</span>

<i class="material-icons arrow">arrow_drop_down</i>

</a>

</li>


<li class="bold">
<a class="collapsible-header waves-effect" href="{{ route('home') }}">
<i class="material-icons">home</i>
Home
</a>
</li>


 <li class="bold">
    <a class="collapsible-header waves-effect">
        <i class="material-icons">security</i>
        Permissão
    </a>

    <div class="collapsible-body">
        <ul>
            <li>
                <a href="{{ route('permission.create') }}">
                    Cadastrar
                </a>
            </li>

            <li>
                <a href="{{ route('permission.index') }}">
                    Listar
                </a>
            </li>
        </ul>
    </div>
</li> 


<li class="bold">
    <a class="collapsible-header waves-effect">
        <i class="material-icons">badge</i>
        Funcionário
    </a>

    <div class="collapsible-body">
        <ul>
            <li>
                <a href="{{ route('employee.create') }}">
                    Cadastrar
                </a>
            </li>

            <li>
                <a href="{{ route('employee.index') }}">
                    Listar
                </a>
            </li>
        </ul>
    </div>
</li>


<li class="bold">
<a class="collapsible-header waves-effect">
<i class="material-icons">people</i>
Associado
</a>

<div class="collapsible-body">
<ul>
<li><a href="#">Cadastrar</a></li>
<li><a href="#">Listar</a></li>
<li><a href="#">Desativados</a></li>
</ul>
</div>
</li>


<li class="bold">
    <a class="collapsible-header waves-effect">
        <i class="material-icons">directions_car</i>
        Marca Veículo
    </a>

    <div class="collapsible-body">
        <ul>
            <li>
                <a href="{{ route('marca.create') }}">Cadastrar</a>
            </li>
            <li>
                <a href="{{ route('marca.index') }}">Listar</a>
            </li>
        </ul>
    </div>
</li>


<li class="bold">
    <a class="collapsible-header waves-effect">
        <i class="material-icons">build</i>
        Modelo
    </a>

    <div class="collapsible-body">
        <ul>
            <li>
                <a href="{{ route('modelo.create') }}">
                    Cadastrar
                </a>
            </li>

            <li>
                <a href="{{ route('modelo.list') }}">
                    Listar
                </a>
            </li>
        </ul>
    </div>
</li>


<li class="bold">
    <a class="collapsible-header waves-effect">
        <i class="material-icons">local_shipping</i>
        Tipo Veículo
    </a>

    <div class="collapsible-body">
        <ul>
            <li>
                <a href="{{ route('typevehicle.create') }}">
                    Cadastrar
                </a>
            </li>

            <li>
                <a href="{{ route('typevehicle.index') }}">
                    Listar
                </a>
            </li>
        </ul>
    </div>
</li>


<li class="bold">
<a class="collapsible-header waves-effect">
<i class="material-icons">airport_shuttle</i>
Veículo
</a>

<div class="collapsible-body">
<ul>
<li><a href="#">Cadastrar</a></li>
<li><a href="#">Listar</a></li>
</ul>
</div>
</li>


<li class="bold">
    <a class="collapsible-header waves-effect">
        <i class="material-icons">person</i>
        Motorista
    </a>

    <div class="collapsible-body">
        <ul>
            <li>
                <a href="{{ route('motorist.create') }}">
                    Cadastrar
                </a>
            </li>

            <li>
                <a href="{{ route('motorist.index') }}">
                    Listar
                </a>
            </li>
        </ul>
    </div>
</li>


<li class="bold">
<a class="collapsible-header waves-effect">
<i class="material-icons">search</i>
Vistoria
</a>

<div class="collapsible-body">
<ul>
<li><a href="#">Cadastrar</a></li>
<li><a href="#">Listar</a></li>
</ul>
</div>
</li>


<li class="bold">
<a class="collapsible-header waves-effect">
<i class="material-icons">report_problem</i>
Sinistro
</a>

<div class="collapsible-body">
<ul>
<li><a href="#">Cadastrar</a></li>
<li><a href="#">Listar</a></li>
</ul>
</div>
</li>


<li class="bold">
<a class="collapsible-header waves-effect">
<i class="material-icons">event</i>
Evento
</a>

<div class="collapsible-body">
<ul>
<li><a href="#">Cadastrar</a></li>
<li><a href="#">Listar</a></li>
</ul>
</div>
</li>


<li class="bold">
<a class="collapsible-header waves-effect">
<i class="material-icons">swap_horiz</i>
Movimento
</a>

<div class="collapsible-body">
<ul>
<li><a href="#">Cadastrar</a></li>
<li><a href="#">Listar</a></li>
</ul>
</div>
</li>


<li class="bold">
<a class="collapsible-header waves-effect">
<i class="material-icons">account_balance</i>
Mala Direta
</a>

<div class="collapsible-body">
<ul>
<li><a href="#">Enviar</a></li>
<li><a href="#">Histórico</a></li>
</ul>
</div>
</li>


<li class="bold">
<a class="collapsible-header waves-effect">
<i class="material-icons">assessment</i>
Rateio Sinistro
</a>

<div class="collapsible-body">
<ul>
<li><a href="#">Cadastrar</a></li>
<li><a href="#">Listar</a></li>
</ul>
</div>
</li>


<li class="bold">
    <a class="collapsible-header waves-effect">
        <i class="material-icons">folder</i>
        Rubrica
    </a>

    <div class="collapsible-body">
        <ul>
            <li>
                <a href="{{ route('rubrica.create') }}">Cadastrar</a>
            </li>
            <li>
                <a href="{{ route('rubrica.list') }}">Listar</a>
            </li>
        </ul>
    </div>
</li>


<li class="bold">
    <a class="collapsible-header waves-effect">
        <i class="material-icons">folder_open</i>
        SubRubrica
    </a>

    <div class="collapsible-body">
        <ul>
            <li>
                <a href="{{ route('subrubrica.create') }}">
                    Cadastrar
                </a>
            </li>
            <li>
                <a href="{{ route('subrubrica.list') }}">
                    Listar
                </a>
            </li>
        </ul>
    </div>
</li>


<li class="bold">
<a class="collapsible-header waves-effect">
<i class="material-icons">attach_money</i>
Lançamentos
</a>

<div class="collapsible-body">
<ul>
<li><a href="#">Cadastrar</a></li>
<li><a href="#">Listar</a></li>
</ul>
</div>
</li>


<li class="bold">
<a class="collapsible-header waves-effect">
<i class="material-icons">bar_chart</i>
Relatórios
</a>

<div class="collapsible-body">
<ul>

<li><a href="#">Mensalidade e Quota</a></li>
<li><a href="#">Sinistros</a></li>
<li><a href="#">Mensalidade Simples</a></li>
<li><a href="#">Balancete Financeiro</a></li>
<li><a href="#">Fluxo de Caixa</a></li>
<li><a href="#">Veículos</a></li>
<li><a href="#">Veículos com Motor</a></li>

</ul>
</div>
</li>

</ul>


<ul id="dropdown-user" class="dropdown-content">

<li>
<a href="{{ route('logout') }}"
onclick="event.preventDefault();document.getElementById('logout-form').submit();">
<i class="material-icons">exit_to_app</i>
Sair
</a>
</li>

</ul>

<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
@csrf
</form>

</div>