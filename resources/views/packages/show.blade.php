@extends('layouts.app')

@section('title', $package->name)
@section('meta_description', \Illuminate\Support\Str::limit($package->description, 150))

@section('content')
<section class="page-header-editorial py-4">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-muted-warm">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('packages.index') }}" class="text-decoration-none text-muted-warm">Paket Foto</a></li>
                <li class="breadcrumb-item active text-dark" aria-current="page">{{ $package->name }}</li>
            </ol>
        </nav>
    </div>
</section>

<section class="section-py-sm">
    <div class="container">
        <div class="row g-5 align-items-start">
            <div class="col-lg-7">
                <div class="about-photo-frame ratio ratio-4x3 mb-4">
                    <img src="{{ $package->image_url }}" alt="{{ $package->name }}" style="object-position: {{ $package->focal_position }};">
                </div>
                <span class="eyebrow">{{ $package->category->name ?? 'Paket Studio' }}</span>
                <h1 class="display-6 mb-3">{{ $package->name }}</h1>
                <p class="text-muted-warm mb-4" style="white-space: pre-line;">{{ $package->description }}</p>

                <div class="row g-3">
                    <div class="col-sm-4">
                        <div class="p-3 bg-linen rounded border">
                            <div class="small text-muted-warm mb-1"><i class="bi bi-clock text-gold me-1"></i> Durasi Sesi</div>
                            <div class="fw-semibold">{{ $package->duration_minutes }} Menit</div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="p-3 bg-linen rounded border">
                            <div class="small text-muted-warm mb-1"><i class="bi bi-images text-gold me-1"></i> Hasil Foto Edit</div>
                            <div class="fw-semibold">{{ $package->included_photos }} Foto HD</div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="p-3 bg-linen rounded border">
                            <div class="small text-muted-warm mb-1"><i class="bi bi-send-check text-gold me-1"></i> Pengiriman File</div>
                            <div class="fw-semibold">Maks. 7 Hari Kerja</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="booking-summary-card">
                    <span class="eyebrow">Ringkasan Investasi</span>
                    <div class="font-serif display-6 fw-semibold mb-1">{{ $package->formatted_price }}</div>
                    <p class="small text-muted-warm mb-4">Harga sudah termasuk sesi studio, properti dasar, dan retouching editorial.</p>

                    <ul class="list-unstyled small d-flex flex-column gap-2 mb-4 pb-4 border-bottom">
                        <li><i class="bi bi-check2 text-gold me-2"></i> Konsultasi konsep & referensi warna sebelum hari-H</li>
                        <li><i class="bi bi-check2 text-gold me-2"></i> Pendampingan arahan pose oleh fotografer utama</li>
                        <li><i class="bi bi-check2 text-gold me-2"></i> {{ $package->included_photos }} foto pilihan hasil color grading & retouching</li>
                        <li><i class="bi bi-check2 text-gold me-2"></i> Tautan galeri digital pribadi beresolusi tinggi</li>
                    </ul>

                    <a
                        href="{{ Route::has('bookings.create') ? route('bookings.create', ['package_id' => $package->id]) : route('register') }}"
                        class="btn btn-studio w-100 btn-lg mb-2"
                    >
                        <i class="bi bi-calendar-check me-2"></i> Pesan Sekarang
                    </a>
                    <a href="{{ route('packages.index') }}" class="btn btn-outline-studio w-100 btn-sm">
                        Kembali ke Katalog
                    </a>
                </div>
            </div>
        </div>

        @if ($relatedPackages->isNotEmpty())
            <div class="mt-5 pt-5 hairline-top">
                <h2 class="h3 mb-4">Paket Lainnya di Kategori {{ $package->category->name ?? '' }}</h2>
                <div class="row g-4">
                    @foreach ($relatedPackages as $related)
                        <div class="col-md-4">
                            <article class="studio-card">
                                <div class="package-thumb-wrap">
                                    <img src="{{ $related->image_url }}" alt="{{ $related->name }}" class="package-thumb" style="object-position: {{ $related->focal_position }};">
                                </div>
                                <div class="p-3 d-flex flex-column flex-grow-1">
                                    <h3 class="h5 mb-1">{{ $related->name }}</h3>
                                    <div class="text-muted-warm small mb-3">{{ $related->duration_minutes }} menit &middot; {{ $related->included_photos }} foto</div>
                                    <div class="d-flex justify-content-between align-items-center mt-auto">
                                        <span class="fw-semibold">{{ $related->formatted_price }}</span>
                                        <a href="{{ route('packages.show', $related->slug) }}" class="btn btn-outline-studio btn-sm">Detail</a>
                                    </div>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
