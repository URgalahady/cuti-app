<div id="sidebar" class="active">
    <div class="sidebar-wrapper active">
        <div class="sidebar-header">
            <div class="d-flex justify-content-between">
                <div class="logo">
                    @php
                        $role = Auth::check() ? strtolower(Auth::user()->role) : 'admin';
                        $dashboardRoute = match ($role) {
                            'karyawan' => '/karyawan/dashboard',
                            'manager' => '/manager/dashboard',
                            'hrd' => '/hrd/dashboard',
                            default => '/admin/dashboard',
                        };
                    @endphp
                    <a href="{{ $dashboardRoute }}"><img src="{{ asset('assets/images/logo/logo.png') }}" alt="Logo"
                            srcset=""></a>
                </div>
                <div class="toggler">
                    <a href="#" class="sidebar-hide d-xl-none d-block"><i class="bi bi-x bi-middle"></i></a>
                </div>
            </div>
        </div>
        <div class="sidebar-menu">
            <ul class="menu">
                <li class="sidebar-title">Menu</li>
<aside class="main-sidebar sidebar-dark-primary elevation-4">

    <a href="#" class="brand-link">
        <span class="brand-text font-weight-light">
            PT JAYA
        </span>
    </a>

    <div class="sidebar">

        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column">

                <li class="nav-item">
                    <a href="/dashboard" class="nav-link">
                        <i class="nav-icon fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="/karyawan" class="nav-link">
                        <i class="nav-icon fas fa-users"></i>
                        <p>Karyawan</p>
                    </a>
                </li>

            </ul>
        </nav>

    </div>

</aside>
                <li class="sidebar-item {{ request()->is(trim($dashboardRoute, '/')) ? 'active' : '' }}">
                    <a href="{{ $dashboardRoute }}" class='sidebar-link'>
                        <i class="bi bi-grid-fill"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                @if (Auth::check() && Auth::user()->role === 'admin')
                    <li class="sidebar-item {{ request()->is('admin/users*') ? 'active' : '' }}">
                        <a href="/admin/users" class='sidebar-link'>
                            <i class="bi bi-people-fill"></i>
                            <span>Manajemen User</span>
                        </a>
                    </li>
                @endif

                @if (Auth::check() && Auth::user()->role === 'manager')
                    <li class="sidebar-item {{ request()->is('manager/daftar-pengajuan') ? 'active' : '' }}">
                        <a href="/manager/daftar-pengajuan" class='sidebar-link'>
                            <i class="bi bi-check2-circle"></i>
                            <span>Pengajuan Cuti</span>
                        </a>
                    </li>
                @endif

                @if (Auth::check() && Auth::user()->role === 'hrd')
                    <li class="sidebar-item {{ request()->is('hrd/daftar-pengajuan') ? 'active' : '' }}">
                        <a href="/hrd/daftar-pengajuan" class='sidebar-link'>
                            <i class="bi bi-shield-check"></i>
                            <span>Pengajuan Cuti</span>
                        </a>
                    </li>
                @endif

                @if (Auth::check() && Auth::user()->role === 'karyawan')
                    <li class="sidebar-item {{ request()->is('karyawan/ajukan-cuti') ? 'active' : '' }}">
                        <a href="/karyawan/ajukan-cuti" class='sidebar-link'>
                            <i class="bi bi-send-check"></i>
                            <span>Ajukan Cuti</span>
                        </a>
                    </li>
                    <li class="sidebar-item {{ request()->is('karyawan/riwayat-cuti') ? 'active' : '' }}">
                        <a href="/karyawan/riwayat-cuti" class='sidebar-link'>
                            <i class="bi bi-clock-history"></i>
                            <span>Riwayat Cuti</span>
                        </a>
                    </li>
                @endif

                <li class="sidebar-title">Other</li>
                <li class="sidebar-item">
                    <div class="sidebar-link">
                        <a href="#"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                            style="text-decoration: none; color: inherit; cursor: pointer;">
                            <i class="bi bi-arrow-left-square-fill"></i>
                            <span>Logout</span>
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    </div>
                </li>
            </ul>
        </div>
        <button class="sidebar-toggler btn x"><i data-feather="x"></i></button>
    </div>
</div>
