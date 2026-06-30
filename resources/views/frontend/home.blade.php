@extends('frontend.layouts.app')

@section('title', 'Beranda')

@section('content')
<section class="fe-hero py-5">
    <div class="container py-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="eyebrow mb-3"><i class="fa-solid fa-leaf"></i> Sistem Informasi Kebun</span>
                <h1 class="display-5 fw-bold mt-3 mb-3">Kelola Tanaman Kebun Jadi Lebih Praktis dan &amp; menyenangkan 🌿</h1>
                <p class="lead text-muted">Catat informasi tanaman, tambahkan data baru, dan lihat kembali data yang sudah tersimpan dengan mudah melalui website ini.</p>
                <div class="d-flex gap-2 flex-wrap mt-4">
                    <a href="{{ route('tanaman.daftar') }}" class="btn btn-success rounded-pill px-4">
                        <i class="fa-solid fa-leaf me-1"></i> Lihat Daftar Tanaman
                    </a>
                    @guest
                        <a href="{{ route('login') }}" class="btn btn-outline-success rounded-pill px-4">Login Admin</a>
                    @else
                        <a href="{{ route('dashboard') }}" class="btn btn-outline-success rounded-pill px-4">Dashboard</a>
                    @endguest
                </div>
            </div>
            <div class="col-lg-6">
                <img src="https://images.unsplash.com/photo-1466692476868-aef1dfb1e735?auto=format&fit=crop&w=900&q=80" class="img-fluid rounded-4" alt="Tanaman kebun">
            </div>
        </div>
    </div>
</section>

<div class="container py-5">
    <div class="row g-4">
        <div class="col-md-4">
            <div class="stat-tile h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="text-muted mb-1">Total Tanaman</h6>
                        <h2 class="fw-bold mb-0">{{ $total_tanaman }}</h2>
                    </div>
                    <div class="stat-icon green"><i class="fa-solid fa-seedling"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-tile h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="text-muted mb-1">Jenis Tanaman</h6>
                        <h2 class="fw-bold mb-0">{{ $jenis_count }}</h2>
                    </div>
                    <div class="stat-icon blue"><i class="fa-solid fa-tags"></i></div>
                </div>
            </div>
        </div>


    <div class="mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold mb-1">Tanaman Terbaru</h3>
                <p class="text-muted mb-0">Penambahan terkini ke dalam koleksi kebun.</p>
            </div>
            <a href="{{ route('tanaman.daftar') }}" class="btn btn-outline-success btn-sm rounded-pill">Lihat Semua</a>
        </div>
        <div class="row g-4">
            @forelse($tanaman_terbaru as $tanaman)
                <div class="col-md-4">
                    <div class="fe-card">
                        <img src="{{ $tanaman->gambar_url }}" alt="{{ $tanaman->nama_tanaman }}">
                        <div class="card-body">
                            <span class="badge-jenis">{{ $tanaman->jenis }}</span>
                            <h5 class="fw-bold mt-2 mb-1">{{ $tanaman->nama_tanaman }}</h5>
                            <p class="text-muted small mb-3">{{ Str::limit($tanaman->deskripsi, 90) ?: 'Belum ada deskripsi.' }}</p>
                            <a href="{{ route('tanaman.detail', $tanaman) }}" class="btn btn-success btn-sm rounded-pill">Lihat Detail</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="empty-state surface-soft">
                        <i class="fa-solid fa-seedling d-block"></i>
                        Belum ada data tanaman.
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
