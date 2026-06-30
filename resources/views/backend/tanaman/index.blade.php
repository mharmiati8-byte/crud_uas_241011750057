@extends('backend.layouts.app')

@section('title', 'Data Tanaman')

@section('content')
<div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
    <div>
        <span class="badge-jenis mb-2 d-inline-block"><i class="fa-solid fa-leaf me-1"></i> Manajemen Data</span>
        <h2 class="fw-bold mb-1">Data Tanaman</h2>
        <p class="text-muted mb-0">Kelola seluruh data tanaman kebun yang tersimpan.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('tanaman.export.pdf', request()->query()) }}" target="_blank" rel="noopener" class="btn btn-outline-danger rounded-pill">
            <i class="fa-solid fa-file-pdf me-1"></i> Export PDF
        </a>
        <a href="{{ route('tanaman.create') }}" class="btn btn-success rounded-pill">
            <i class="fa-solid fa-plus me-1"></i> Tambah
        </a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label">Cari Tanaman</label>
                <div class="position-relative">
                    <i class="fa-solid fa-magnifying-glass position-absolute" style="left:14px; top:50%; transform:translateY(-50%); color:#8aa399;"></i>
                    <input type="text" name="search" class="form-control ps-5" placeholder="Cari nama, jenis, atau deskripsi…" value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3">
                <label class="form-label">Jenis</label>
                <select name="jenis" class="form-select">
                    <option value="">Semua jenis</option>
                    @foreach($jenis_list as $j)
                        <option value="{{ $j }}" {{ request('jenis') == $j ? 'selected' : '' }}>{{ $j }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Lokasi</label>
                <select name="lokasi" class="form-select">
                    <option value="">Semua lokasi</option>
                    @foreach($lokasi_list as $l)
                        <option value="{{ $l }}" {{ request('lokasi') == $l ? 'selected' : '' }}>{{ $l }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-1">
                <button class="btn btn-success w-100"><i class="fa-solid fa-filter"></i></button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-modern align-middle mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanaman</th>
                        <th>Jenis</th>
                        <th>Lokasi</th>
                        <th>Umur</th>
                        <th>Perawatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tanaman as $item)
                        <tr>
                            <td class="text-muted">{{ $tanaman->firstItem() + $loop->index }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ $item->gambar_url }}" alt="{{ $item->nama_tanaman }}" style="width:42px;height:42px;border-radius:10px;object-fit:cover;border:1px solid var(--line);">
                                    <span class="fw-semibold">{{ $item->nama_tanaman }}</span>
                                </div>
                            </td>
                            <td><span class="badge-jenis">{{ $item->jenis }}</span></td>
                            <td class="text-muted">{{ $item->lokasi_penanaman }}</td>
                            <td class="text-muted">{{ $item->umur }} bulan</td>
                            <td class="text-muted">{{ $item->jenis_perawatan }}</td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('tanaman.show', $item) }}" class="btn btn-sm btn-action btn-action-info" title="Detail"><i class="fa-solid fa-eye me-1"></i>Detail</a>
                                    <a href="{{ route('tanaman.edit', $item) }}" class="btn btn-sm btn-action btn-action-edit" title="Edit"><i class="fa-solid fa-pen me-1"></i>Edit</a>
                                    <form action="{{ route('tanaman.destroy', ['tanaman' => $item->id]) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-action btn-action-delete" title="Hapus" onclick="return confirm('Hapus data ini?')"><i class="fa-solid fa-trash me-1"></i>Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <i class="fa-solid fa-seedling d-block"></i>
                                    Belum ada data tanaman yang cocok.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">
            <span class="text-muted small">
                @if($tanaman->total() > 0)
                    Showing {{ $tanaman->firstItem() }} to {{ $tanaman->lastItem() }} of {{ $tanaman->total() }} entries
                @else
                    Showing 0 entries
                @endif
            </span>
            {{ $tanaman->links() }}
        </div>
    </div>
</div>
@endsection
