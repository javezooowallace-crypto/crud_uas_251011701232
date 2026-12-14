@extends('layouts.app')

@section('content')
<div class="container py-4" style="max-width: 800px">
    <h4 class="mb-3">Edit Bagian Tentang & Sosial Media</h4>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('settings.update') }}">
        @csrf @method('PUT')

        <div class="card mb-4">
            <div class="card-body">
                <h6 class="mb-3">Konten Tentang</h6>
                <div class="mb-3">
                    <label class="form-label">Judul</label>
                    <input type="text" name="about_title" class="form-control @error('about_title') is-invalid @enderror"
                        value="{{ old('about_title', $setting->about_title) }}">
                    @error('about_title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="about_description" rows="5" class="form-control">{{ old('about_description', $setting->about_description) }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <input type="text" name="address" class="form-control" value="{{ old('address', $setting->address) }}">
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Telepon</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone', $setting->phone) }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $setting->email) }}">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <h6 class="mb-3">Sosial Media</h6>
                @php
                $fields = [
                'whatsapp' => ['WhatsApp (angka saja, mis. 6281234567890)', 'text'],
                'instagram' => ['Instagram (URL lengkap)', 'url'],
                'facebook' => ['Facebook (URL lengkap)', 'url'],
                'tiktok' => ['TikTok (URL lengkap)', 'url'],
                'youtube' => ['YouTube (URL lengkap)', 'url'],
                ];
                @endphp
                @foreach($fields as $name => [$label, $type])
                <div class="mb-3">
                    <label class="form-label">{{ $label }}</label>
                    <input type="{{ $type }}" name="{{ $name }}" class="form-control @error($name) is-invalid @enderror"
                        value="{{ old($name, $setting->$name) }}">
                    @error($name)<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                @endforeach
            </div>
        </div>

        <button class="btn btn-primary">Simpan Perubahan</button>
    </form>
</div>
@endsection