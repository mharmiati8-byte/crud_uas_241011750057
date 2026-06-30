@extends('frontend.layouts.app')

@section('title', 'Beranda Tanaman Kebun')

@section('content')
<div class="py-5">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <h1 class="display-5 fw-bold mb-3">Sistem Informasi Tanaman Kebun</h1>
                <p class="lead text-muted">Kelola data tanaman, jenis perawatan, dan lokasi penanaman dengan tampilan yang sederhana dan modern.</p>
                <div class="d-flex gap-2 flex-wrap mt-4">
                    <a href="{{ route('tanaman.daftar') }}" class="btn btn-success rounded-pill">Lihat Daftar Tanaman</a>
                    @guest
                        <a href="{{ route('login') }}" class="btn btn-outline-success rounded-pill">Login Admin</a>
                    @else
                        <a href="{{ route('dashboard') }}" class="btn btn-outline-success rounded-pill">Dashboard</a>
                    @endguest
                </div>
            </div>
            <div class="col-lg-5">
                <img src="https://images.unsplash.com/photo-1466692476868-aef1dfb1e735?auto=format&fit=crop&w=900&q=80" class="img-fluid rounded-4 shadow" alt="Tanaman kebun">
            </div>
        </div>
    </div>
</div>

<div class="container py-4">
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center">
                    <i class="fa-solid fa-seedling fs-2 text-success mb-3"></i>
                    <h5>Total Tanaman</h5>
                    <p class="display-6 mb-0">{{ $total_tanaman }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center">
                    <i class="fa-solid fa-tags fs-2 text-success mb-3"></i>
                    <h5>Jenis Tanaman</h5>
                    <p class="display-6 mb-0">{{ $jenis_count }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center">
                    <i class="fa-solid fa-sparkles fs-2 text-success mb-3"></i>
                    <h5>Informasi Lengkap</h5>
                    <p class="text-muted mb-0">Data tanaman, perawatan, lokasi, dan deskripsi tersedia lengkap.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="fw-bold mb-0">Tanaman Terbaru</h3>
            <a href="{{ route('tanaman.daftar') }}" class="btn btn-outline-success btn-sm rounded-pill">Lihat Semua</a>
        </div>
        <div class="row g-4">
            @forelse($tanaman_terbaru as $tanaman)
                <div class="col-md-4">
                    <div class="card shadow-sm border-0 h-100">
                        <img src="{{ $tanaman->gambar_url }}" class="card-img-top" alt="{{ $tanaman->nama_tanaman }}" style="height: 220px; object-fit: cover;">
                        <div class="card-body">
                            <span class="badge bg-success-subtle text-success">{{ $tanaman->jenis }}</span>
                            <h5 class="card-title mt-2">{{ $tanaman->nama_tanaman }}</h5>
                            <p class="text-muted mb-3">{{ Str::limit($tanaman->deskripsi, 100) }}</p>
                            <a href="{{ route('tanaman.detail', $tanaman) }}" class="btn btn-success btn-sm rounded-pill">Lihat Detail</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-secondary">Belum ada data tanaman.</div>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
