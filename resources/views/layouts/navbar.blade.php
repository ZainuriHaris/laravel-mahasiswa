<nav class="navbar navbar-expand-md navbar-dark bg-primary shadow-sm">
    <div class="container-fluid">

        <!-- Brand -->
        <a class="navbar-brand" href="{{ route('dashboard') }}">
            Sistem Mahasiswa
        </a>

        <!-- Toggle (mobile) -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarTop">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarTop">

            <!-- Menu Kiri -->
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" 
                       class="nav-link {{ request()->routeIs('dashboard') ? 'active fw-bold' : '' }}">
                        🏠 Dashboard
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('students.index') }}" 
                       class="nav-link {{ request()->routeIs('students.*') ? 'active fw-bold' : '' }}">
                        👨‍🎓 Mahasiswa
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('faculties.index') }}" 
                       class="nav-link {{ request()->routeIs('faculties.*') ? 'active fw-bold' : '' }}">
                        🏫 Fakultas
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('prodi.index') }}" 
                       class="nav-link {{ request()->routeIs('prodi.*') ? 'active fw-bold' : '' }}">
                        📚 Prodi
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('reports.yearly') }}" 
                       class="nav-link {{ request()->routeIs('reports.*') ? 'active fw-bold' : '' }}">
                        📊 Laporan
                    </a>
                </li>
            </ul>

            <!-- Menu Kanan -->
            <ul class="navbar-nav ms-auto">
                @guest
                    @if (Route::has('login'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Login</a>
                        </li>
                    @endif
                @else
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            {{ Auth::user()->name }}
                        </a>

                        <div class="dropdown-menu dropdown-menu-end">
                            <a class="dropdown-item" href="#"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                Logout
                            </a>

                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </div>
                    </li>
                @endguest
            </ul>

        </div>
    </div>
</nav>