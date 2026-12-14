@csrf
<div class="row g-3">
    <div class="col-md-8">
        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Perabot <span class="text-danger">*</span></label>
            <input type="text" name="nama_perabot" value="{{ old('nama_perabot', $perabot->nama_perabot ?? '') }}"
                   class="form-control @error('nama_perabot') is-invalid @enderror" placeholder="Contoh: Sofa Minimalis 3 Dudukan">
            @error('nama_perabot')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Bahan <span class="text-danger">*</span></label>
            <input type="text" name="bahan" value="{{ old('bahan', $perabot->bahan ?? '') }}"
                   class="form-control @error('bahan') is-invalid @enderror" placeholder="Contoh: Kayu Jati">
            @error('bahan')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Ukuran <span class="text-danger">*</span></label>
                <input type="text" name="ukuran" value="{{ old('ukuran', $perabot->ukuran ?? '') }}"
                       class="form-control @error('ukuran') is-invalid @enderror" placeholder="Contoh: 200 x 85 x 80 cm">
                @error('ukuran')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Harga (Rp) <span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-text">Rp</span>
                    <input type="number" name="harga" min="0" value="{{ old('harga', $perabot->harga ?? '') }}"
                           class="form-control @error('harga') is-invalid @enderror" placeholder="3500000">
                    @error('harga')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <label class="form-label fw-semibold">Gambar @if(empty($perabot))<span class="text-danger">*</span>@endif</label>
        <div class="mb-2">
            <img id="preview" src="{{ isset($perabot) ? $perabot->gambar_url : asset('images/no-image.svg') }}"
                 class="img-fluid rounded border w-100" style="max-height:220px;object-fit:cover" alt="Preview">
        </div>
        <input type="file" name="gambar" id="gambar" accept=".jpg,.jpeg,.png"
               class="form-control @error('gambar') is-invalid @enderror">
        @error('gambar')<div class="invalid-feedback">{{ $message }}</div>@enderror
        <div class="form-text">Format JPG/PNG, maksimal 2 MB.@if(!empty($perabot)) Kosongkan jika tidak ingin mengganti.@endif</div>
    </div>
</div>

<hr>
<div class="d-flex gap-2">
    <button class="btn btn-brand"><i class="bi bi-save me-1"></i>Simpan</button>
    <a href="{{ route('admin.perabot.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>

@push('scripts')
<script>
    $('#gambar').on('change', function () {
        const file = this.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = e => $('#preview').attr('src', e.target.result);
        reader.readAsDataURL(file);
    });
</script>
@endpush
