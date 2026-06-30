<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Data Tanaman Kebun</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 24px; }
        .header h1 { margin: 0; font-size: 18px; }
        .header p { margin: 4px 0 0; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; }
        th { background: #f5f5f5; text-align: left; }
        .small { font-size: 11px; color: #666; }
        .footer { margin-top: 16px; font-size: 11px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Data Tanaman Kebun</h1>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Gambar</th>
                <th>Nama Tanaman</th>
                <th>Jenis</th>
                <th>Umur (bulan)</th>
                <th>Lokasi</th>
                <th>Perawatan</th>
                <th>Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tanaman as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td style="text-align:center; vertical-align:middle;">
                        @if($item->gambar)
                            <img src="{{ public_path('storage/' . $item->gambar) }}" alt="{{ $item->nama_tanaman }}" style="width:80px; height:80px; object-fit:cover; display:block; margin:0 auto;">
                        @else
                            —
                        @endif
                    </td>
                    <td>{{ $item->nama_tanaman }}</td>
                    <td>{{ $item->jenis }}</td>
                    <td>{{ $item->umur }}</td>
                    <td>{{ $item->lokasi_penanaman }}</td>
                    <td>{{ $item->jenis_perawatan }}</td>
                    <td>{{ Str::limit($item->deskripsi, 80) ?: '—' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Total tanaman: {{ $tanaman->count() }}</p>
    </div>
</body>
</html>
