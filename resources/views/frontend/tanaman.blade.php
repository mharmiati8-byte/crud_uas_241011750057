@extends('frontend.layouts.app')

@section('title', 'Daftar Tanaman')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
        <div>
            <span class="badge-jenis mb-2 d-inline-block"><i class="fa-solid fa-leaf me-1"></i> Koleksi Kebun</span>
            <h2 class="fw-bold mb-1">Daftar Tanaman</h2>
            <p class="text-muted mb-0">Jelajahi semua tanaman yang tersedia di kebun.</p>
        </div>
        <a href="{{ route('home') }}" class="btn btn-outline-success rounded-pill"><i class="fa-solid fa-arrow-left me-1"></i> Kembali</a>
    </div>

    <div class="row g-4">
        @forelse($tanaman as $item)
            <div class="col-md-4">
                <div class="fe-card">
                    <img src="{{ $item->gambar_url }}" alt="{{ $item->nama_tanaman }}">
                    <div class="card-body">
                        <span class="badge-jenis">{{ $item->jenis }}</span>
                        <h5 class="fw-bold mt-2 mb-1">{{ $item->nama_tanaman }}</h5>
                        <p class="text-muted small mb-1"><i class="fa-solid fa-location-dot me-1"></i>{{ $item->lokasi_penanaman }}</p>
                        <p class="text-muted small mb-3">{{ Str::limit($item->deskripsi, 90) ?: 'Belum ada deskripsi.' }}</p>
                        <a href="{{ route('tanaman.detail', $item) }}" class="btn btn-success btn-sm rounded-pill">Lihat Detail</a>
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

    <div class="mt-4">
        {{ $tanaman->links() }}
    </div>
</div>
@endsection
