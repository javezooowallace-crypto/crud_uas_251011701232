@extends('layouts.admin')

@section('title', 'Data Perabot Rumah Tangga')

@section('content')
<div class="card">
    <div class="card-body">

        {{-- Judul dan tombol aksi --}}
        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">Data Perabot Rumah Tangga</h5>

            <div class="d-flex gap-2">
                <a href="{{ route('admin.perabot.pdf') }}" class="btn btn-danger">
                    <i class="bi bi-file-earmark-pdf me-1"></i>Export PDF
                </a>
                <a href="{{ route('admin.perabot.create') }}" class="btn btn-brand">
                    <i class="bi bi-plus-lg me-1"></i>Tambah Data
                </a>
            </div>
        </div>

        {{-- Tabel data perabot --}}
        <div class="table-responsive">
            <table id="tabelPerabot" class="table table-hover align-middle w-100">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID Perabot</th>
                        <th>Gambar</th>
                        <th>Nama Perabot</th>
                        <th>Bahan</th>
                        <th>Ukuran</th>
                        <th>Harga</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($perabots as $p)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $p->kode }}</td>
                        <td>
                            <img src="{{ $p->gambar_url }}" class="thumb" alt="{{ $p->nama_perabot }}">
                        </td>
                        <td>{{ $p->nama_perabot }}</td>
                        <td>{{ $p->bahan }}</td>
                        <td>{{ $p->ukuran }}</td>
                        <td data-order="{{ $p->harga }}">{{ $p->harga_rupiah }}</td>
                        <td class="text-center text-nowrap">
                            <a href="{{ route('admin.perabot.edit', $p) }}" class="btn btn-sm btn-success">
                                <i class="bi bi-pencil-square"></i> Edit
                            </a>

                            <form action="{{ route('admin.perabot.destroy', $p) }}"
                                method="POST"
                                class="d-inline form-delete"
                                data-nama="{{ $p->nama_perabot }}">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i> Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    // Inisialisasi DataTables
    $('#tabelPerabot').DataTable({
        columnDefs: [{
            orderable: false,
            targets: [2, 7]
        }],
        language: {
            search: 'Cari:',
            lengthMenu: 'Tampilkan _MENU_ data',
            info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
            infoEmpty: 'Tidak ada data',
            zeroRecords: 'Data tidak ditemukan',
            emptyTable: 'Belum ada data',
            paginate: {
                previous: 'Sebelumnya',
                next: 'Berikutnya'
            }
        }
    });

    // Konfirmasi sebelum menghapus data
    $(document).on('submit', '.form-delete', function(e) {
        e.preventDefault();

        const form = this;
        const dark = document.documentElement.getAttribute('data-bs-theme') === 'dark';

        Swal.fire({
            background: dark ? '#1a1e30' : '#ffffff',
            color: dark ? '#e5e7eb' : '#545454',
            title: 'Hapus data?',
            text: 'Perabot "' + $(form).data('nama') + '" akan dihapus permanen.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            confirmButtonText: 'Ya, hapus',
            cancelButtonText: 'Batal'
        }).then(result => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
</script>
@endpush