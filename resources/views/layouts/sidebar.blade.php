<!-- BEGIN: Sidebar -->
<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">

    {{-- Logo --}}
    <div class="app-brand demo">

        <a href="{{ route('home') }}" class="app-brand-link">

            <span class="app-brand-logo demo">
                <img src="{{ asset('vuexy/assets/img/favicon/icon-banner.png') }}" alt="SIPADES" class="w-px-120 h-auto">
            </span>

        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">

            <i class="icon-base ti menu-toggle-icon d-none d-xl-block"></i>
            <i class="icon-base ti tabler-x d-block d-xl-none"></i>

        </a>

    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">

        @auth

            {{-- Dashboard --}}
            <li class="menu-item {{ request()->routeIs('home') ? 'active' : '' }}">
                <a href="{{ route('home') }}" class="menu-link">

                    <i class="menu-icon ti tabler-layout-dashboard"></i>

                    <div>Dashboard</div>

                </a>
            </li>

            {{-- Identitas Warga --}}
            @if (Auth::user()->role === 'warga')
                <li class="menu-item {{ request()->routeIs('warga-identitas') ? 'active' : '' }}">

                    <a href="{{ route('warga-identitas') }}" class="menu-link">

                        <i class="menu-icon ti tabler-id"></i>

                        <div>Identitas Saya</div>

                    </a>

                </li>
            @endif

            {{-- Pelayanan Desa --}}
            @if (Auth::user()->can('view-any', App\Models\Identitas::class) ||
                    Auth::user()->can('view-any', App\Models\JenisPengajuan::class) ||
                    Auth::user()->can('view-any', App\Models\Pengajuan::class) ||
                    Auth::user()->can('view-any', App\Models\Surat::class))
                <li
                    class="menu-item
                    {{ request()->is('all-identitas*') ||
                    request()->is('jenis-pengajuans*') ||
                    request()->is('pengajuans*') ||
                    request()->is('surats*')
                        ? 'open active'
                        : '' }}">

                    <a href="javascript:void(0);" class="menu-link menu-toggle">

                        <i class="menu-icon ti tabler-building-community"></i>

                        <div>Pelayanan Desa</div>

                    </a>

                    <ul class="menu-sub">

                        @can('view-any', App\Models\Identitas::class)
                            <li class="menu-item {{ request()->routeIs('all-identitas.*') ? 'active' : '' }}">
                                <a href="{{ route('all-identitas.index') }}" class="menu-link">
                                    <div>Data Identitas</div>
                                </a>
                            </li>
                        @endcan

                        @can('view-any', App\Models\JenisPengajuan::class)
                            <li class="menu-item {{ request()->routeIs('jenis-pengajuans.*') ? 'active' : '' }}">
                                <a href="{{ route('jenis-pengajuans.index') }}" class="menu-link">
                                    <div>Jenis Pengajuan</div>
                                </a>
                            </li>
                        @endcan

                        @can('view-any', App\Models\Pengajuan::class)
                            <li class="menu-item {{ request()->routeIs('pengajuans.*') ? 'active' : '' }}">
                                <a href="{{ route('pengajuans.index') }}" class="menu-link">
                                    <div>Pengajuan</div>
                                </a>
                            </li>
                        @endcan

                        @can('view-any', App\Models\Surat::class)
                            <li class="menu-item {{ request()->routeIs('surats.*') ? 'active' : '' }}">
                                <a href="{{ route('surats.index') }}" class="menu-link">
                                    <div>Surat</div>
                                </a>
                            </li>
                        @endcan

                    </ul>

                </li>
            @endif

            {{-- Access Management --}}
            @if (Auth::user()->can('view-any', App\Models\User::class) ||
                    Auth::user()->can('view-any', Spatie\Permission\Models\Role::class) ||
                    Auth::user()->can('view-any', Spatie\Permission\Models\Permission::class))
                <li
                    class="menu-item
                    {{ request()->is('users*') || request()->is('roles*') || request()->is('permissions*') ? 'open active' : '' }}">

                    <a href="javascript:void(0);" class="menu-link menu-toggle">

                        <i class="menu-icon ti tabler-shield-lock"></i>

                        <div>Manajemen Akses</div>

                    </a>

                    <ul class="menu-sub">

                        @can('view-any', App\Models\User::class)
                            <li class="menu-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
                                <a href="{{ route('users.index') }}" class="menu-link">
                                    <div>Users</div>
                                </a>
                            </li>
                        @endcan

                        @can('view-any', Spatie\Permission\Models\Role::class)
                            <li class="menu-item {{ request()->routeIs('roles.*') ? 'active' : '' }}">
                                <a href="{{ route('roles.index') }}" class="menu-link">
                                    <div>Roles</div>
                                </a>
                            </li>
                        @endcan

                        @can('view-any', Spatie\Permission\Models\Permission::class)
                            <li class="menu-item {{ request()->routeIs('permissions.*') ? 'active' : '' }}">
                                <a href="{{ route('permissions.index') }}" class="menu-link">
                                    <div>Permissions</div>
                                </a>
                            </li>
                        @endcan

                    </ul>

                </li>
            @endif

            {{-- Divider --}}
            <li class="menu-header small text-uppercase">
                <span class="menu-header-text">Account</span>
            </li>

            {{-- Logout --}}
            <li class="menu-item">

                <a href="{{ route('logout') }}" class="menu-link"
                    onclick="event.preventDefault();document.getElementById('logout-form').submit();">

                    <i class="menu-icon ti tabler-logout"></i>

                    <div>Logout</div>

                </a>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">

                    @csrf

                </form>

            </li>

        @endauth

    </ul>

</aside>
<!-- END: Sidebar -->
