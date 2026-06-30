<div class="app-topbar">
    <div class="d-flex align-items-center gap-2 d-lg-none">
        <div class="logo-dot" style="width:34px;height:34px;border-radius:10px;background:linear-gradient(135deg,#4ade80,#bbf7d0);display:flex;align-items:center;justify-content:center;color:#0b3d2e;">
            <i class="fa-solid fa-seedling"></i>
        </div>
        <strong>Tanaman Kebun</strong>
    </div>
    <div class="d-none d-lg-block">
        <h6 class="mb-0 text-muted fw-semibold">@yield('title', 'Dashboard')</h6>
    </div>

    <div class="d-flex align-items-center gap-3">
        <div class="user-chip">
            <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name ?? auth()->user()->username ?? 'A', 0, 1)) }}</div>
            <span class="small fw-semibold">{{ auth()->user()->name ?? auth()->user()->username }}</span>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-outline-secondary btn-sm rounded-pill">
                <i class="fa-solid fa-right-from-bracket me-1"></i> Logout
            </button>
        </form>
    </div>
</div>
