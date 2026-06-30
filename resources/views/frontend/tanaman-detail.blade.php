@extends('frontend.layouts.app')

@section('title', $tanaman->nama_tanaman)

@section('content')
<div class="container py-5">
    <a href="{{ route('tanaman.daftar') }}" class="text-muted small fw-semibold d-inline-block mb-3">
        <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar Tanaman
    </a>

    <div class="card">
        <div class="card-body">
            <div class="row g-4">
                <div class="col-md-5">
                    <img src="{{ $tanaman->gambar_url }}" class="img-fluid rounded-4 w-100 shadow-soft" style="object-fit:cover; max-height:360px;" alt="{{ $tanaman->nama_tanaman }}">
                </div>
                <div class="col-md-7">
                    <span class="badge-jenis">{{ $tanaman->jenis }}</span>
                    <h2 class="fw-bold mt-2 mb-3">{{ $tanaman->nama_tanaman }}</h2>

                    <div class="row gy-3 mb-4">
                        <div class="col-6">
                            <div class="text-muted small"><i class="fa-solid fa-clock me-1"></i> Umur</div>
                            <div class="fw-semibold">{{ $tanaman->umur }} bulan</div>
                        </div>
                        <div class="col-6">
                            <div class="text-muted small"><i class="fa-solid fa-location-dot me-1"></i> Lokasi</div>
                            <div class="fw-semibold">{{ $tanaman->lokasi_penanaman }}</div>
                        </div>
                        <div class="col-12">
                            <div class="text-muted small"><i class="fa-solid fa-droplet me-1"></i> Jenis Perawatan</div>
                            <div class="fw-semibold">{{ $tanaman->jenis_perawatan }}</div>
                        </div>
                    </div>

                    <h6 class="fw-bold mb-2">Deskripsi</h6>
                    <p class="text-muted">{{ $tanaman->deskripsi ?: 'Belum ada deskripsi untuk tanaman ini.' }}</p>
                </div>
            </div>
        </div>
    </div>

    @if($tanaman_terkait->count())
        <div class="mt-5">
            <h4 class="fw-bold mb-4">Tanaman Sejenis Lainnya</h4>
            <div class="row g-4">
                @foreach($tanaman_terkait as $item)
                    <div class="col-md-3 col-6">
                        <div class="fe-card">
                            <img src="{{ $item->gambar_url }}" alt="{{ $item->nama_tanaman }}" style="height:150px;">
                            <div class="card-body p-3">
                                <h6 class="fw-bold mb-2">{{ $item->nama_tanaman }}</h6>
                                <a href="{{ route('tanaman.detail', $item) }}" class="btn btn-outline-success btn-sm rounded-pill w-100">Lihat</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
