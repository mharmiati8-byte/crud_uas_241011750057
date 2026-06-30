@extends('backend.layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
    <div>
        <span class="badge-jenis mb-2 d-inline-block"><i class="fa-solid fa-sun me-1"></i> Ringkasan</span>
        <h2 class="fw-bold mb-1">Selamat datang kembali 👋</h2>
        <p class="text-muted mb-0">Berikut ringkasan data tanaman kebun yang terdaftar di sistem.</p>
    </div>
    <a href="{{ route('tanaman.create') }}" class="btn btn-success rounded-pill">
        <i class="fa-solid fa-plus me-1"></i> Tambah Tanaman
    </a>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="stat-tile">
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
        <div class="stat-tile">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h6 class="text-muted mb-1">Jenis Tanaman</h6>
                    <h2 class="fw-bold mb-0">{{ $tanaman_by_jenis->count() }}</h2>
                </div>
                <div class="stat-icon blue"><i class="fa-solid fa-tags"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-tile">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h6 class="text-muted mb-1">Lokasi Penanaman</h6>
                    <h2 class="fw-bold mb-0">{{ $tanaman_by_lokasi->count() }}</h2>
                </div>
                <div class="stat-icon gold"><i class="fa-solid fa-map-location-dot"></i></div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0"><i class="fa-solid fa-clock-rotate-left me-2 text-success"></i>Tanaman Terbaru</h5>
            <a href="{{ route('tanaman.index') }}" class="btn btn-outline-success btn-sm rounded-pill">Lihat Semua</a>
        </div>
        <div class="table-responsive">
            <table class="table table-modern align-middle mb-0">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Jenis</th>
                        <th>Lokasi</th>
                        <th>Umur</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tanaman_terbaru as $tanaman)
                        <tr>
                            <td class="fw-semibold">{{ $tanaman->nama_tanaman }}</td>
                            <td><span class="badge-jenis">{{ $tanaman->jenis }}</span></td>
                            <td class="text-muted">{{ $tanaman->lokasi_penanaman }}</td>
                            <td class="text-muted">{{ $tanaman->umur }} bulan</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">
                                <div class="empty-state">
                                    <i class="fa-solid fa-seedling d-block"></i>
                                    Belum ada data tanaman.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
