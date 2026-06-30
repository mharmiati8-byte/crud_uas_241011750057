<nav class="navbar navbar-expand-lg fe-navbar sticky-top py-3">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
            <span style="width:34px;height:34px;border-radius:10px;background:linear-gradient(135deg,#4ade80,#146c43);display:inline-flex;align-items:center;justify-content:center;color:#fff;">
                <i class="fa-solid fa-seedling"></i>
            </span>
            Tanaman Kebun
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <div class="ms-auto d-flex flex-column flex-lg-row align-items-lg-center gap-lg-3 gap-2 mt-3 mt-lg-0">
                <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active-link' : '' }}">Beranda</a>
                <a href="{{ route('tanaman.daftar') }}" class="nav-link {{ request()->routeIs('tanaman.daftar') ? 'active-link' : '' }}">Tanaman</a>
                @guest
                    <a href="{{ route('login') }}" class="btn btn-outline-success btn-sm rounded-pill">Login</a>
                @else
                    <a href="{{ route('dashboard') }}" class="btn btn-success btn-sm rounded-pill">Dashboard</a>
                @endguest
            </div>
        </div>
    </div>
</nav>
