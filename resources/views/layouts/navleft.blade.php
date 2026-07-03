<ul id="dropdown-user" class="dropdown-content">
    <li>
        <a href="{{ route('logout') }}"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="material-icons">exit_to_app</i>
            Sair
        </a>
    </li>
</ul>

<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
    @csrf
</form>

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

    {{-- MENUS DO BANCO --}}
    @isset($menuPermissions)
        @foreach($menuPermissions as $menuRaiz => $items)

            @php
                $icons = [
                    'Home' => 'home',
                    'Permissão' => 'security',
                    'Funcionário' => 'badge',
                    'Associado' => 'people',
                    'Marca Veículo' => 'directions_car',
                    'Modelo' => 'build',
                    'Tipo Veículo' => 'local_shipping',
                    'Veículo' => 'airport_shuttle',
                    'Motorista' => 'person',
                    'Vistoria' => 'search',
                    'Sinistro' => 'report_problem',
                    'Evento' => 'event',
                    'Movimento' => 'swap_horiz',
                    'Mala Direta' => 'account_balance',
                    'Rateio Sinistro' => 'assessment',
                    'Rubrica' => 'folder',
                    'SubRubrica' => 'folder_open',
                    'Lançamentos' => 'attach_money',
                    'Relatórios' => 'bar_chart',
                ];

                $icon = $icons[$menuRaiz] ?? 'folder';
            @endphp

            <li class="bold">
                <a class="collapsible-header waves-effect">
                    <i class="material-icons">{{ $icon }}</i>
                    {{ $menuRaiz }}
                </a>

                <div class="collapsible-body">
                    <ul>
                        @foreach($items as $item)
                            <li>
                                <a href="{{ url($item->Link) }}">
                                    {{ $item->SubMenu }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </li>

        @endforeach
    @endisset

</ul>