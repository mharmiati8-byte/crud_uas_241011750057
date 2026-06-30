@extends('backend.layouts.app')

@section('title', 'Detail Tanaman')

@section('content')
<div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
    <div>
        <a href="{{ route('tanaman.index') }}" class="text-muted small fw-semibold"><i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Data Tanaman</a>
        <h2 class="fw-bold mt-2 mb-1">{{ $tanaman->nama_tanaman }}</h2>
        <span class="badge-jenis">{{ $tanaman->jenis }}</span>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('tanaman.edit', ['tanaman' => $tanaman->id]) }}" class="btn btn-outline-secondary rounded-pill"><i class="fa-solid fa-pen me-1"></i> Edit</a>
        <form action="{{ route('tanaman.destroy', ['tanaman' => $tanaman->id]) }}" method="POST" onsubmit="return confirm('Hapus data ini?')">
            @csrf
            @method('DELETE')
            <button class="btn btn-outline-danger rounded-pill"><i class="fa-solid fa-trash me-1"></i> Hapus</button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="row g-4">
            <div class="col-md-5">
                <img src="{{ $tanaman->gambar_url }}" class="img-fluid rounded-4 w-100 shadow-soft" style="object-fit:cover; max-height:340px;" alt="{{ $tanaman->nama_tanaman }}">
            </div>
            <div class="col-md-7">
                <div class="surface-soft p-4">
                    <div class="row gy-3">
                        <div class="col-6">
                            <div class="text-muted small">Nama Tanaman</div>
                            <div class="fw-semibold">{{ $tanaman->nama_tanaman }}</div>
                        </div>
                        <div class="col-6">
                            <div class="text-muted small">Jenis</div>
                            <div class="fw-semibold">{{ $tanaman->jenis }}</div>
                        </div>
                        <div class="col-6">
                            <div class="text-muted small">Umur</div>
                            <div class="fw-semibold">{{ $tanaman->umur }} bulan</div>
                        </div>
                        <div class="col-6">
                            <div class="text-muted small">Lokasi Penanaman</div>
                            <div class="fw-semibold">{{ $tanaman->lokasi_penanaman }}</div>
                        </div>
                        <div class="col-12">
                            <div class="text-muted small">Jenis Perawatan</div>
                            <div class="fw-semibold">{{ $tanaman->jenis_perawatan }}</div>
                        </div>
                        <div class="col-12">
                            <div class="text-muted small">Deskripsi</div>
                            <div>{{ $tanaman->deskripsi ?? '—' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
