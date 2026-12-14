@extends('layouts.admin')

@section('title', 'Tentang')

@section('content')
<form action="{{ route('admin.about.update') }}" method="POST">
    @csrf
    @method('PUT')

    @if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- Informasi utama --}}
    <div class="card mb-4">
        <div class="card-header fw-semibold">Informasi Utama</div>
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label">Judul</label>
                <input type="text" name="title" class="form-control"
                    value="{{ old('title', $about->title) }}" required>
            </div>
            <div>
                <label class="form-label">Deskripsi</label>
                <textarea name="description" rows="3" class="form-control">{{ old('description', $about->description) }}</textarea>
            </div>
        </div>
    </div>

    {{-- Kartu keunggulan --}}
    <div class="card mb-4">
        <div class="card-header fw-semibold">Kartu Keunggulan</div>
        <div class="card-body">
            <p class="text-secondary small">
                Ikon memakai class Bootstrap Icons, contoh <code>bi bi-star-fill</code>.
                Daftar ikon: <a href="https://icons.getbootstrap.com" target="_blank" rel="noopener">icons.getbootstrap.com</a>
            </p>

            @foreach ($about->features as $i => $f)
            <div class="border rounded-3 p-3 mb-3">
                <div class="fw-semibold mb-2">Kartu {{ $i + 1 }}</div>
                <div class="row g-2">
                    <div class="col-md-4">
                        <label class="form-label">Ikon</label>
                        <input type="text" name="features[{{ $i }}][icon]" class="form-control"
                            value="{{ old("features.$i.icon", $f['icon']) }}" required>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label">Judul</label>
                        <input type="text" name="features[{{ $i }}][title]" class="form-control"
                            value="{{ old("features.$i.title", $f['title']) }}" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Deskripsi</label>
                        <input type="text" name="features[{{ $i }}][text]" class="form-control"
                            value="{{ old("features.$i.text", $f['text']) }}" required>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Sosial media --}}
    <div class="card mb-4">
        <div class="card-header fw-semibold">Sosial Media</div>
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label"><i class="bi bi-instagram me-1"></i>Link Instagram</label>
                <input type="url" name="instagram" class="form-control"
                    placeholder="https://www.instagram.com/akunmu"
                    value="{{ old('instagram', $about->instagram) }}">
            </div>
            <div>
                <label class="form-label"><i class="bi bi-tiktok me-1"></i>Link TikTok</label>
                <input type="url" name="tiktok" class="form-control"
                    placeholder="https://www.tiktok.com/@akunmu"
                    value="{{ old('tiktok', $about->tiktok) }}">
            </div>
            <div class="form-text">Kosongkan kalau tidak ingin menampilkan tombolnya.</div>
        </div>
    </div>

    <button class="btn btn-brand px-4"><i class="bi bi-save me-1"></i>Simpan Perubahan</button>
</form>
@endsection