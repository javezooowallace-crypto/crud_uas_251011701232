@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="card p-3"><div class="d-flex align-items-center gap-3">
        <i class="bi bi-box-seam-fill fs-1 text-primary"></i>
        <div><div class="text-secondary small">Total Perabot</div><div class="fs-3 fw-bold">{{ $total }}</div></div></div></div></div>
    <div class="col-md-4"><div class="card p-3"><div class="d-flex align-items-center gap-3">
        <i class="bi bi-graph-up fs-1 text-success"></i>
        <div><div class="text-secondary small">Rata-rata Harga</div><div class="fs-4 fw-bold">Rp {{ number_format($rataHarga, 0, ',', '.') }}</div></div></div></div></div>
    <div class="col-md-4"><div class="card p-3"><div class="d-flex align-items-center gap-3">
        <i class="bi bi-gem fs-1 text-warning"></i>
        <div><div class="text-secondary small">Harga Tertinggi</div><div class="fs-4 fw-bold">Rp {{ number_format($termahal, 0, ',', '.') }}</div></div></div></div></div>
</div>

<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h6 class="mb-0 fw-bold">5 Data Terbaru</h6>
        <a href="{{ route('admin.perabot.index') }}" class="btn btn-sm btn-brand">Kelola Data</a>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light"><tr><th>ID</th><th>Gambar</th><th>Nama</th><th>Bahan</th><th>Harga</th></tr></thead>
            <tbody>
            @forelse($terbaru as $p)
                <tr>
                    <td>{{ $p->kode }}</td>
                    <td><img src="{{ $p->gambar_url }}" class="thumb" alt=""></td>
                    <td>{{ $p->nama_perabot }}</td>
                    <td>{{ $p->bahan }}</td>
                    <td>{{ $p->harga_rupiah }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-secondary py-4">Belum ada data.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
