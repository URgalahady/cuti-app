<div id="sidebar" class="active">
    <div class="sidebar-wrapper active">
        <div class="sidebar-header">
            <div class="d-flex justify-content-between">
                <div class="logo">
                    @php $role = Auth::check() ? Auth::user()->role : 'admin'; @endphp
                    <a href="/{{ $role }}/dashboard"><img src="{{ asset('assets/images/logo/logo.png') }}" alt="Logo"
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

                <li class="sidebar-item {{ request()->is($role.'/dashboard') ? 'active' : '' }}">
                    <a href="/{{ $role }}/dashboard" class='sidebar-link'>
                        <i class="bi bi-grid-fill"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                @if (Auth::check() && Auth::user()->role == 'admin')
                    <li class="sidebar-item {{ request()->is('admin/users*') ? 'active' : '' }}">
                        <a href="/admin/users" class='sidebar-link'>
                            <i class="bi bi-file-earmark-medical-fill"></i>
                            <span>Data User</span>
                        </a>
                    </li>
                    <li class="sidebar-item {{ request()->is('admin/daftar-pengajuan') ? 'active' : '' }}">
                        <a href="/admin/daftar-pengajuan" class='sidebar-link'>
                            <i class="bi bi-grid-1x2-fill"></i>
                            <span>Pengajuan Cuti</span>
                        </a>
                    </li>
                @endif

                @if (Auth::check() && Auth::user()->role == 'manager')
                    <li class="sidebar-item {{ request()->is('manager/daftar-pengajuan') ? 'active' : '' }}">
                        <a href="/manager/daftar-pengajuan" class='sidebar-link'>
                            <i class="bi bi-grid-1x2-fill"></i>
                            <span>Pengajuan Cuti</span>
                        </a>
                    </li>
                @endif

                @if (Auth::check() && Auth::user()->role == 'hrd')
                    <li class="sidebar-item {{ request()->is('hrd/daftar-pengajuan') ? 'active' : '' }}">
                        <a href="/hrd/daftar-pengajuan" class='sidebar-link'>
                            <i class="bi bi-grid-1x2-fill"></i>
                            <span>Pengajuan Cuti</span>
                        </a>
                    </li>
                @endif

                @if (Auth::check() && Auth::user()->role == 'karyawan')
                    <li class="sidebar-item {{ request()->is('karyawan/ajukan-cuti') ? 'active' : '' }}">
                        <a href="/karyawan/ajukan-cuti" class='sidebar-link'>
                            <i class="bi bi-grid-1x2-fill"></i>
                            <span>Ajukan Cuti</span>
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
