@extends('layouts.public')

@section('title', 'RumahKu Perabot - Katalog Perabot Rumah Tangga')

@section('content')
{{-- HERO --}}
<section id="beranda" class="hero py-5">
    <div class="container py-4 position-relative" style="z-index:1">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="badge bg-white text-brand rounded-pill px-3 py-2 mb-3 shadow-sm">
                    <i class="bi bi-stars me-1"></i> Koleksi Perabot Pilihan
                </span>
                <h1 class="display-5 fw-bold mb-3">Lengkapi Rumah Impian<br>dengan <span class="text-brand">Perabot Berkualitas</span></h1>
                <p class="lead text-secondary mb-4">Jelajahi katalog perabot rumah tangga lengkap dengan informasi bahan, ukuran, dan harga yang transparan.</p>
                <a href="#katalog" class="btn btn-brand btn-lg px-4 me-2">Lihat Katalog <i class="bi bi-arrow-down-circle ms-1"></i></a>
                <a href="#tentang" class="btn btn-outline-dark btn-lg px-4">Tentang Kami</a>
            </div>
            <div class="col-lg-5">
                <div class="row g-3">
                    <div class="col-12 col-sm-4 col-lg-12">
                        <div class="stat-box p-3 d-flex align-items-center gap-3">
                            <i class="bi bi-box-seam-fill fs-1 text-brand"></i>
                            <div>
                                <div class="fs-3 fw-bold">{{ $totalPerabot }}</div>
                                <div class="text-secondary small">Produk Tersedia</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-sm-4 col-lg-6">
                        <div class="stat-box p-3 h-100">
                            <i class="bi bi-tree-fill fs-3 text-success"></i>
                            <div class="fs-4 fw-bold">{{ $totalBahan }}</div>
                            <div class="text-secondary small">Jenis Bahan</div>
                        </div>
                    </div>
                    <div class="col-6 col-sm-4 col-lg-6">
                        <div class="stat-box p-3 h-100">
                            <i class="bi bi-tag-fill fs-3 text-warning"></i>
                            <div class="fs-6 fw-bold">Rp {{ number_format($hargaMulai, 0, ',', '.') }}</div>
                            <div class="text-secondary small">Harga Mulai</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- KATALOG --}}
<section id="katalog" class="container py-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Katalog Perabot</h2>
            <p class="text-secondary mb-0">Klik kartu produk untuk melihat detail.</p>
        </div>
        <form method="GET" action="{{ route('home') }}#katalog" class="d-flex" style="max-width:380px; width:100%">
            <input type="text" name="q" value="{{ $q }}" class="form-control rounded-start-pill ps-3" placeholder="Cari nama atau bahan...">
            <button class="btn btn-brand rounded-end-pill px-3"><i class="bi bi-search"></i></button>
        </form>
    </div>

    @if($perabots->count())
    <div class="row g-4">
        @foreach($perabots as $p)
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card product-card h-100 shadow-sm btn-detail"
                data-nama="{{ $p->nama_perabot }}"
                data-kode="{{ $p->kode }}"
                data-bahan="{{ $p->bahan }}"
                data-ukuran="{{ $p->ukuran }}"
                data-harga="{{ $p->harga_rupiah }}"
                data-gambar="{{ $p->gambar_url }}">
                <img src="{{ $p->gambar_url }}" class="card-img-top" alt="{{ $p->nama_perabot }}">
                <div class="card-body">
                    <span class="badge bg-light text-secondary border mb-2">{{ $p->kode }}</span>
                    <h6 class="fw-bold mb-2">{{ $p->nama_perabot }}</h6>
                    <div class="small text-secondary mb-1"><i class="bi bi-layers me-1"></i>{{ $p->bahan }}</div>
                    <div class="small text-secondary"><i class="bi bi-rulers me-1"></i>{{ $p->ukuran }}</div>
                </div>
                <div class="card-footer bg-white border-0 pb-3">
                    <span class="price fs-5">{{ $p->harga_rupiah }}</span>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    <div class="d-flex justify-content-center mt-4">
        {{ $perabots->links('pagination::bootstrap-5') }}
    </div>
    @else
    <div class="text-center py-5 text-secondary">
        <i class="bi bi-emoji-frown fs-1"></i>
        <p class="mt-2">Perabot yang Anda cari tidak ditemukan.</p>
        <a href="{{ route('home') }}" class="btn btn-outline-dark btn-sm">Tampilkan semua</a>
    </div>
    @endif
</section>

{{-- TENTANG --}}
<section id="tentang" class="container py-4">
    <style>
        .social-section {
            margin-top: 3rem;
            padding: 1rem;
        }

        .social-links {
            display: flex;
            justify-content: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .social-btn {
            display: inline-flex;
            align-items: center;
            gap: .6rem;
            padding: .75rem 1.5rem;
            border-radius: 12px;
            font-weight: 600;
            color: #fff;
            text-decoration: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .12);
            transition: transform .2s, box-shadow .2s;
        }

        .social-btn i {
            font-size: 1.3rem;
        }

        .social-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 18px rgba(0, 0, 0, .18);
            color: #fff;
        }

        .social-btn.instagram {
            background: linear-gradient(45deg, #f09433, #dc2743, #bc1888);
        }

        .social-btn.tiktok {
            background: #111;
        }
    </style>

    @if ($about->title || $about->description)
    <div class="text-center mb-4">
        @if ($about->title)
        <h2 class="fw-bold mb-1">{{ $about->title }}</h2>
        @endif
        @if ($about->description)
        <p class="text-secondary mx-auto mb-0" style="max-width:640px">{{ $about->description }}</p>
        @endif
    </div>
    @endif

    <div class="row g-4 text-center">
        @foreach ($about->features as $i => $f)
        @php $warna = ['text-brand', 'text-success', 'text-warning'][$i] ?? 'text-brand'; @endphp
        <div class="col-md-4">
            <div class="p-4 bg-white rounded-4 shadow-sm h-100">
                <i class="{{ $f['icon'] }} fs-1 {{ $warna }}"></i>
                <h5 class="fw-bold mt-2">{{ $f['title'] }}</h5>
                <p class="text-secondary small mb-0">{{ $f['text'] }}</p>
            </div>
        </div>
        @endforeach
    </div>

    @if ($about->instagram || $about->tiktok)
    <div class="social-section text-center">
        <h4 class="fw-bold mb-1">Ikuti Kami</h4>
        <p class="text-secondary mb-4">Lihat inspirasi perabot dan promo terbaru di sosial media kami.</p>

        <div class="social-links">
            @if ($about->instagram)
            <a href="{{ $about->instagram }}" target="_blank" rel="noopener" class="social-btn instagram">
                <i class="bi bi-instagram"></i><span>Instagram</span>
            </a>
            @endif
            @if ($about->tiktok)
            <a href="{{ $about->tiktok }}" target="_blank" rel="noopener" class="social-btn tiktok">
                <i class="bi bi-tiktok"></i><span>TikTok</span>
            </a>
            @endif
        </div>
    </div>
    @endif
</section>

{{-- MODAL DETAIL --}}
<div class="modal fade" id="detailModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 rounded-4 overflow-hidden">
            <div class="row g-0">
                <div class="col-md-6"><img id="m-gambar" src="" class="w-100 h-100" style="object-fit:cover;min-height:260px" alt=""></div>
                <div class="col-md-6 p-4">
                    <button type="button" class="btn-close float-end" data-bs-dismiss="modal"></button>
                    <span id="m-kode" class="badge bg-light text-secondary border mb-2"></span>
                    <h4 id="m-nama" class="fw-bold"></h4>
                    <ul class="list-unstyled my-3">
                        <li class="mb-2"><i class="bi bi-layers text-brand me-2"></i><strong>Bahan:</strong> <span id="m-bahan"></span></li>
                        <li class="mb-2"><i class="bi bi-rulers text-brand me-2"></i><strong>Ukuran:</strong> <span id="m-ukuran"></span></li>
                    </ul>
                    <div class="fs-3 price" id="m-harga"></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $('.btn-detail').on('click', function() {
        const d = $(this).data();
        $('#m-gambar').attr('src', d.gambar);
        $('#m-kode').text(d.kode);
        $('#m-nama').text(d.nama);
        $('#m-bahan').text(d.bahan);
        $('#m-ukuran').text(d.ukuran);
        $('#m-harga').text(d.harga);
        new bootstrap.Modal('#detailModal').show();
    });
</script>
@endpush