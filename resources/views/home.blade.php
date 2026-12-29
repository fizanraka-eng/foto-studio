@extends('layouts.app')

@section('title', 'Lumière Foto Studio')
@section('meta_description', 'Abadikan momen berharga Anda bersama Lumière Foto Studio. Layanan fotografi prewedding, wisuda, keluarga, dan produk komersial di Bandung.')

@section('content')
    <!-- Hero Section -->
    <section class="hero-editorial">
        <img src="{{ asset('images/hero-studio.jpg') }}" alt="Potret prewedding studio bernuansa hangat Lumière Foto Studio" class="hero-bg-image">
        <div class="hero-scrim"></div>
        <div class="container">
            <div class="hero-content">
                <span class="eyebrow">Atelier Fotografi &bull; Bandung</span>
                <h1 class="hero-title">Mengabadikan Cahaya, Emosi, dan Cerita Abadi.</h1>
                <p class="hero-subtitle">
                    Dari potret intim keluarga hingga perayaan prewedding dan katalog produk editorial, kami menghadirkan pengalaman pemotretan yang tenang, terarah, dan berkarakter.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ Route::has('bookings.create') ? route('bookings.create') : route('register') }}" class="btn btn-studio btn-lg">
                        Pesan Sesi Foto
                    </a>
                    <a href="{{ Route::has('packages.index') ? route('packages.index') : '#paket' }}" class="btn btn-outline-studio btn-lg">
                        Jelajahi Paket
                    </a>
                </div>

                <div class="hero-stats">
                    <div>
                        <div class="hero-stat-value">1.200+</div>
                        <div class="hero-stat-label">Sesi Terselesaikan</div>
                    </div>
                    <div>
                        <div class="hero-stat-value">
                            {{ $averageRating !== null ? number_format($averageRating, 1) . ' / 5' : '4.9 / 5' }}
                        </div>
                        <div class="hero-stat-label">
                            {{ $reviewCount > 0 ? $reviewCount . ' Ulasan Asli' : 'Kepuasan Klien' }}
                        </div>
                    </div>
                    <div>
                        <div class="hero-stat-value">7 Hari</div>
                        <div class="hero-stat-label">Estimasi Editing</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Studio Story & Keunggulan -->
    <section class="section-py hairline-bottom">
        <div class="container">
            <div class="row align-items-center g-5 mb-5 reveal-item">
                <div class="col-lg-6">
                    <div class="about-photo-frame ratio ratio-4x3">
                        <img src="{{ asset('images/about-studio.jpg') }}" alt="Potret keluarga inti bernuansa putih dan krem karya Lumière Foto Studio">
                    </div>
                </div>
                <div class="col-lg-6">
                    <span class="eyebrow">Filosofi Studio</span>
                    <h2 class="display-6 mb-3">Setiap bingkai dirancang agar tetap relevan puluhan tahun mendatang.</h2>
                    <p class="text-muted-warm mb-4">
                        Lumière Foto Studio memadukan pencahayaan natural studio berlangit-langit tinggi dengan arahan pose yang lembut, sehingga Anda tampil apa adanya dengan kualitas visual setara publikasi majalah.
                    </p>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="d-flex gap-3">
                                <i class="bi bi-sun text-gold fs-4"></i>
                                <div>
                                    <h3 class="h6 mb-1 font-sans fw-semibold">Cahaya Alami & Strobe</h3>
                                    <p class="small text-muted-warm mb-0">Jendela besar dan perangkat tata cahaya profesional untuk berbagai suasana.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="d-flex gap-3">
                                <i class="bi bi-palette text-gold fs-4"></i>
                                <div>
                                    <h3 class="h6 mb-1 font-sans fw-semibold">Color Grading Editorial</h3>
                                    <p class="small text-muted-warm mb-0">Sentuhan warna hangat natural tanpa filter berlebihan agar kulit tampak asli.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4 reveal-item">
                <div class="col-md-4">
                    <div class="feature-item">
                        <span class="feature-icon"><i class="bi bi-calendar-heart"></i></span>
                        <h3 class="h5 mb-2">Reservasi Online Praktis</h3>
                        <p class="small text-muted-warm mb-0">
                            Pilih paket, tanggal, dan jam sesi secara langsung dengan pengecekan otomatis ketersediaan jadwal tanpa bentrok.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-item">
                        <span class="feature-icon"><i class="bi bi-camera2"></i></span>
                        <h3 class="h5 mb-2">Fotografer Berpengalaman</h3>
                        <p class="small text-muted-warm mb-0">
                            Tim kami membimbing arah pose dan komposisi sehingga sesi terasa santai bahkan bagi Anda yang jarang berfoto.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-item">
                        <span class="feature-icon"><i class="bi bi-patch-check"></i></span>
                        <h3 class="h5 mb-2">Hasil Tajam & Transparan</h3>
                        <p class="small text-muted-warm mb-0">
                            Harga paket sudah tertera jelas tanpa biaya tersembunyi, lengkap dengan file resolusi tinggi dan retouching rapi.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Preview Paket Populer -->
    <section id="paket" class="section-py bg-linen hairline-bottom">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-5 gap-3 reveal-item">
                <div>
                    <span class="eyebrow">Layanan & Tarif</span>
                    <h2 class="display-6 mb-1">Paket Pemotretan Pilihan</h2>
                    <p class="text-muted-warm mb-0">Dirancang sesuai kebutuhan personal, keluarga, maupun kebutuhan brand Anda.</p>
                </div>
                @if (Route::has('packages.index'))
                    <a href="{{ route('packages.index') }}" class="btn btn-outline-studio btn-sm">
                        Lihat Semua Paket <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                @endif
            </div>

            <div class="row g-4 reveal-item">
                @forelse ($popularPackages as $package)
                    <div class="col-md-6 col-lg-4">
                        <article class="studio-card">
                            <div class="package-thumb-wrap">
                                <img src="{{ $package->image_url }}" alt="{{ $package->name }}" class="package-thumb" style="object-position: {{ $package->focal_position }};">
                                @if ($package->category)
                                    <span class="package-cat-tag">{{ $package->category->name }}</span>
                                @endif
                            </div>
                            <div class="p-4 d-flex flex-column flex-grow-1">
                                <h3 class="h4 mb-2">{{ $package->name }}</h3>
                                <p class="small text-muted-warm mb-3 flex-grow-1">
                                    {{ \Illuminate\Support\Str::limit($package->description, 105) }}
                                </p>
                                <div class="d-flex align-items-center gap-3 small text-muted-warm mb-3 pb-3 border-bottom">
                                    <span><i class="bi bi-clock me-1 text-gold"></i> {{ $package->duration_minutes }} menit</span>
                                    <span><i class="bi bi-images me-1 text-gold"></i> {{ $package->included_photos }} foto edit</span>
                                </div>
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="price-editorial">{{ $package->formatted_price }}</div>
                                    <a href="{{ route('packages.show', $package->slug) }}" class="btn btn-studio btn-sm">
                                        Detail
                                    </a>
                                </div>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="studio-card-static p-5 text-center">
                            <i class="bi bi-camera fs-1 text-gold mb-2 d-block"></i>
                            <h3 class="h4 mb-2">Katalog Paket Segera Hadir</h3>
                            <p class="text-muted-warm small mb-0">
                                Daftar paket fotografi pilihan Lumière Foto Studio sedang disiapkan. Silakan kembali dalam beberapa saat.
                            </p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Preview Galeri Portofolio -->
    <section id="galeri" class="section-py hairline-bottom">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-5 gap-3 reveal-item">
                <div>
                    <span class="eyebrow">Portofolio</span>
                    <h2 class="display-6 mb-1">Galeri Karya Terbaru</h2>
                    <p class="text-muted-warm mb-0">Cuplikan cerita yang pernah kami abadikan di studio dan lokasi pilihan.</p>
                </div>
                @if (Route::has('galleries.index'))
                    <a href="{{ route('galleries.index') }}" class="btn btn-outline-studio btn-sm">
                        Buka Galeri Lengkap <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                @endif
            </div>

            <div class="row g-3 g-md-4 reveal-item">
                @forelse ($galleries as $item)
                    <div class="col-sm-6 col-lg-4">
                        <a href="{{ Route::has('galleries.index') ? route('galleries.index') : '#galeri' }}" class="gallery-card">
                            <div class="gallery-card-media">
                                <img src="{{ $item->image_url }}" alt="{{ $item->title }}" style="object-position: {{ $item->focal_position }};">
                                <span class="gallery-zoom-badge" aria-hidden="true"><i class="bi bi-arrow-up-right"></i></span>
                            </div>
                            <div class="gallery-card-body">
                                @if ($item->category)
                                    <div class="gallery-card-category">{{ $item->category->name }}</div>
                                @endif
                                <div class="gallery-card-title">{{ $item->title }}</div>
                                @if ($item->caption)
                                    <p class="gallery-card-caption">{{ \Illuminate\Support\Str::limit($item->caption, 85) }}</p>
                                @endif
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="studio-card-static p-5 text-center">
                            <i class="bi bi-images fs-1 text-gold mb-2 d-block"></i>
                            <h3 class="h4 mb-2">Galeri Portofolio Sedang Dikurasi</h3>
                            <p class="text-muted-warm small mb-0">
                                Karya terbaru kami dari sesi prewedding, wisuda, keluarga, dan komersial akan segera ditampilkan di sini.
                            </p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Testimoni & Ulasan -->
    <section id="testimoni" class="section-py bg-linen hairline-bottom">
        <div class="container">
            <div class="text-center mb-5 reveal-item">
                <span class="eyebrow">Kata Mereka</span>
                <h2 class="display-6 mb-2">Pengalaman Klien Lumière</h2>
                @if ($averageRating !== null)
                    <p class="text-muted-warm mb-0">
                        Rata-rata penilaian <strong class="text-dark">{{ number_format($averageRating, 1) }} / 5.0</strong> dari {{ $reviewCount }} ulasan terverifikasi.
                    </p>
                @else
                    <p class="text-muted-warm mb-0">Ulasan jujur dari klien setelah sesi pemotretan mereka selesai.</p>
                @endif
            </div>

            <div class="row g-4 reveal-item">
                @forelse ($reviews as $review)
                    <div class="col-md-4">
                        <article class="review-card">
                            <div class="star-display mb-3" aria-label="Rating {{ $review->rating }} dari 5">
                                @for ($i = 1; $i <= 5; $i++)
                                    <i class="bi {{ $i <= $review->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                                @endfor
                            </div>
                            <p class="mb-4 flex-grow-1" style="font-style: italic; color: var(--ink-secondary);">
                                &ldquo;{{ $review->comment }}&rdquo;
                            </p>
                            <div class="pt-3 border-top">
                                <div class="fw-semibold small">{{ $review->user->name ?? 'Klien Lumière' }}</div>
                                <div class="text-muted-warm" style="font-size: 0.78rem;">
                                    {{ $review->booking->package->name ?? 'Sesi Studio' }}
                                </div>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-md-4">
                        <article class="review-card">
                            <div class="star-display mb-3">
                                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                            </div>
                            <p class="mb-4 flex-grow-1 text-muted-warm" style="font-style: italic;">
                                &ldquo;Pencahayaan studionya lembut sekali dan fotografernya sangat sabar mengarahkan pose. Hasil foto terasa hangat dan elegan.&rdquo;
                            </p>
                            <div class="pt-3 border-top">
                                <div class="fw-semibold small">Nadia & Ardi</div>
                                <div class="text-muted-warm" style="font-size: 0.78rem;">Sesi Prewedding</div>
                            </div>
                        </article>
                    </div>
                    <div class="col-md-4">
                        <article class="review-card">
                            <div class="star-display mb-3">
                                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                            </div>
                            <p class="mb-4 flex-grow-1 text-muted-warm" style="font-style: italic;">
                                &ldquo;Proses reservasi online sangat mudah, jadwal langsung terkunci tanpa bingung chat bolak-balik. Studio bersih dan nyaman.&rdquo;
                            </p>
                            <div class="pt-3 border-top">
                                <div class="fw-semibold small">Raka Pratama</div>
                                <div class="text-muted-warm" style="font-size: 0.78rem;">Sesi Wisuda</div>
                            </div>
                        </article>
                    </div>
                    <div class="col-md-4">
                        <article class="review-card">
                            <div class="star-display mb-3">
                                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i>
                            </div>
                            <p class="mb-4 flex-grow-1 text-muted-warm" style="font-style: italic;">
                                &ldquo;Katalog produk brand lokal kami jadi terlihat jauh lebih profesional dan konsisten setelah pemotretan di Lumière.&rdquo;
                            </p>
                            <div class="pt-3 border-top">
                                <div class="fw-semibold small">Ayu Kartika</div>
                                <div class="text-muted-warm" style="font-size: 0.78rem;">Foto Produk & Komersial</div>
                            </div>
                        </article>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- CTA Booking -->
    <section class="section-py">
        <div class="container">
            <div class="bg-charcoal rounded-3 p-4 p-md-5 text-center reveal-item">
                <span class="eyebrow">Reservasi Sekarang</span>
                <h2 class="display-6 text-white mb-3">Siap mengabadikan momen terbaik Anda?</h2>
                <p class="mx-auto mb-4" style="color: var(--ink-on-dark-muted); max-width: 560px;">
                    Amankan tanggal dan slot jam favorit Anda secara online hanya dalam beberapa langkah. Konfirmasi cepat langsung dari tim studio kami.
                </p>
                <div class="d-flex flex-wrap justify-content-center gap-3">
                    <a href="{{ Route::has('bookings.create') ? route('bookings.create') : route('register') }}" class="btn btn-gold btn-lg">
                        <i class="bi bi-calendar-check me-2"></i> Buat Reservasi
                    </a>
                    @if (Route::has('packages.index'))
                        <a href="{{ route('packages.index') }}" class="btn btn-outline-light-studio btn-lg">
                            Lihat Daftar Harga
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
