@extends('backend.layouts.app')

@section('title', 'Tambah Tanaman')

@section('content')
<div class="mb-4">
    <a href="{{ route('tanaman.index') }}" class="text-muted small fw-semibold"><i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Data Tanaman</a>
    <h2 class="fw-bold mt-2 mb-1">Tambah Tanaman Baru</h2>
    <p class="text-muted mb-0">Lengkapi informasi tanaman kebun di bawah ini.</p>
</div>

@if ($errors->any())
    <div class="alert alert-danger border-0 rounded-4 shadow-sm">
        <strong class="d-block mb-1"><i class="fa-solid fa-circle-exclamation me-1"></i> Periksa kembali isian Anda:</strong>
        <ul class="mb-0 ps-3">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('tanaman.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="form-section-title"><i class="fa-solid fa-seedling"></i> Informasi Tanaman</div>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label">Nama Tanaman</label>
                    <input type="text" name="nama_tanaman" class="form-control @error('nama_tanaman') is-invalid @enderror" value="{{ old('nama_tanaman') }}" placeholder="Contoh: Mawar Merah" required>
                    @error('nama_tanaman')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Jenis</label>
                    <input type="text" name="jenis" class="form-control @error('jenis') is-invalid @enderror" value="{{ old('jenis') }}" placeholder="Contoh: Bunga" required>
                    @error('jenis')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Umur (bulan)</label>
                    <input type="number" min="0" name="umur" class="form-control @error('umur') is-invalid @enderror" value="{{ old('umur') }}" placeholder="0" required>
                    @error('umur')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Lokasi Penanaman</label>
                    <input type="text" name="lokasi_penanaman" class="form-control @error('lokasi_penanaman') is-invalid @enderror" value="{{ old('lokasi_penanaman') }}" placeholder="Contoh: Taman Depan" required>
                    @error('lokasi_penanaman')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Jenis Perawatan</label>
                    <input type="text" name="jenis_perawatan" class="form-control @error('jenis_perawatan') is-invalid @enderror" value="{{ old('jenis_perawatan') }}" placeholder="Contoh: Siram 2x sehari" required>
                    @error('jenis_perawatan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Foto Tanaman</label>
                    <input type="file" name="gambar" class="form-control @error('gambar') is-invalid @enderror" accept="image/*">
                    @error('gambar')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text">Format JPG/PNG/GIF, maksimal 2MB.</div>
                </div>
                <div class="col-12">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror" rows="4" placeholder="Catatan tambahan tentang tanaman ini…">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="d-flex gap-2 pt-2 border-top" style="border-color: var(--line) !important;">
                <button class="btn btn-success rounded-pill mt-3"><i class="fa-solid fa-floppy-disk me-1"></i> Simpan Tanaman</button>
                <a href="{{ route('tanaman.index') }}" class="btn btn-outline-secondary rounded-pill mt-3">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
