@extends('backend.layouts.app')

@section('title', 'Edit Tanaman')

@section('content')
<div class="mb-4">
    <a href="{{ route('tanaman.index') }}" class="text-muted small fw-semibold"><i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Data Tanaman</a>
    <h2 class="fw-bold mt-2 mb-1">Edit Data Tanaman</h2>
    <p class="text-muted mb-0">Perbarui informasi <strong>{{ $tanaman->nama_tanaman }}</strong>.</p>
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

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body text-center">
                <img src="{{ $tanaman->gambar_url }}" class="img-fluid rounded-4 mb-3" style="max-height:220px; object-fit:cover; width:100%;" alt="{{ $tanaman->nama_tanaman }}">
                <span class="badge-jenis">{{ $tanaman->jenis }}</span>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('tanaman.update', ['tanaman' => $tanaman->id]) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="form-section-title"><i class="fa-solid fa-seedling"></i> Informasi Tanaman</div>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Nama Tanaman</label>
                            <input type="text" name="nama_tanaman" class="form-control" value="{{ old('nama_tanaman', $tanaman->nama_tanaman) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jenis</label>
                            <input type="text" name="jenis" class="form-control" value="{{ old('jenis', $tanaman->jenis) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Umur (bulan)</label>
                            <input type="number" min="0" name="umur" class="form-control" value="{{ old('umur', $tanaman->umur) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Lokasi Penanaman</label>
                            <input type="text" name="lokasi_penanaman" class="form-control" value="{{ old('lokasi_penanaman', $tanaman->lokasi_penanaman) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jenis Perawatan</label>
                            <input type="text" name="jenis_perawatan" class="form-control" value="{{ old('jenis_perawatan', $tanaman->jenis_perawatan) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Ganti Foto</label>
                            <input type="file" name="gambar" class="form-control" accept="image/*">
                            <div class="form-text">Kosongkan jika tidak ingin mengubah foto.</div>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="4">{{ old('deskripsi', $tanaman->deskripsi) }}</textarea>
                        </div>
                    </div>

                    <div class="d-flex gap-2 pt-2 border-top" style="border-color: var(--line) !important;">
                        <button class="btn btn-success rounded-pill mt-3"><i class="fa-solid fa-floppy-disk me-1"></i> Perbarui</button>
                        <a href="{{ route('tanaman.index') }}" class="btn btn-outline-secondary rounded-pill mt-3">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
