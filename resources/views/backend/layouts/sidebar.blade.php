<aside class="app-sidebar h-100">
    <div class="brand">
        <div class="logo-dot"><i class="fa-solid fa-seedling"></i></div>
        <div>
            Tanaman Kebun
            <div style="font-size:.68rem; font-weight:600; color: rgba(234,250,240,.6); margin-top:-2px;">Admin Panel</div>
        </div>
    </div>
    <div class="nav-section">
        <ul class="nav flex-column">
            <li>
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-gauge-high"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="{{ route('tanaman.index') }}" class="nav-link {{ request()->routeIs('tanaman.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-leaf"></i> Data Tanaman
                </a>
            </li>
            <li>
                <a href="{{ route('tanaman.export.pdf') }}" class="nav-link">
                    <i class="fa-solid fa-file-pdf"></i> Export PDF
                </a>
            </li>
        </ul>
        <hr style="border-color: rgba(255,255,255,.08); margin: 1rem .5rem;">
        <ul class="nav flex-column">
            <li>
                <a href="{{ route('home') }}" class="nav-link">
                    <i class="fa-solid fa-house"></i> Halaman Publik
                </a>
            </li>
        </ul>
    </div>
</aside>
