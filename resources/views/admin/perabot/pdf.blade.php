<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Perabot</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color:#222; }
        h2 { text-align:center; margin:0; }
        .sub { text-align:center; margin:2px 0 14px; color:#555; font-size:10px; }
        table { width:100%; border-collapse:collapse; }
        th, td { border:1px solid #444; padding:6px; vertical-align:middle; }
        th { background:#4f46e5; color:#fff; text-align:center; }
        td.c { text-align:center; }
        td.r { text-align:right; }
        img { width:55px; height:55px; }
        .foot { margin-top:12px; font-size:10px; }
    </style>
</head>
<body>
    <h2>LAPORAN DATA PERABOT RUMAH TANGGA</h2>
    <div class="sub">RumahKu Perabot &mdash; Dicetak pada {{ $tanggal }}</div>

    <table>
        <thead>
            <tr><th width="4%">No</th><th width="10%">ID Perabot</th><th width="10%">Gambar</th>
                <th>Nama Perabot</th><th>Bahan</th><th>Ukuran</th><th width="14%">Harga</th></tr>
        </thead>
        <tbody>
        @forelse($perabots as $p)
            @php
                $src = null;
                if ($p->gambar) {
                    $path = storage_path('app/public/' . $p->gambar);
                    if (file_exists($path)) {
                        $ext  = strtolower(pathinfo($path, PATHINFO_EXTENSION));
                        $mime = $ext === 'png' ? 'image/png' : 'image/jpeg';
                        $src  = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($path));
                    }
                }
            @endphp
            <tr>
                <td class="c">{{ $loop->iteration }}</td>
                <td class="c">{{ $p->kode }}</td>
                <td class="c">@if($src)<img src="{{ $src }}">@else - @endif</td>
                <td>{{ $p->nama_perabot }}</td>
                <td>{{ $p->bahan }}</td>
                <td>{{ $p->ukuran }}</td>
                <td class="r">{{ $p->harga_rupiah }}</td>
            </tr>
        @empty
            <tr><td colspan="7" class="c">Belum ada data.</td></tr>
        @endforelse
        </tbody>
    </table>

    <div class="foot">Total data: <strong>{{ $perabots->count() }}</strong> perabot &nbsp;|&nbsp; Total nilai: <strong>Rp {{ number_format($perabots->sum('harga'), 0, ',', '.') }}</strong></div>
</body>
</html>
