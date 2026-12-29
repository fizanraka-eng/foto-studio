@extends('layouts.app')

@section('title', 'Katalog Paket Foto')
@section('meta_description', 'Pilihan paket foto Prewedding, Wisuda, Keluarga, serta Produk & Komersial transparan dari Lumière Foto Studio.')

@section('content')
<section class="page-header-editorial">
    <div class="container">
        <span class="eyebrow">Layanan & Tarif</span>
        <h1>Katalog Paket Foto</h1>
        <p class="text-muted-warm mb-0" style="max-width: 600px;">
            Seluruh paket telah mencakup arahan pose, penggunaan tata cahaya studio, serta editing warna editorial.
        </p>
    </div>
</section>

<section class="section-py-sm">
    <div class="container">
        <!-- Filter Kategori & Pencarian -->
        <div class="row g-3 align-items-center justify-content-between mb-4">
            <div class="col-lg-8">
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('packages.index', array_filter(['q' => $search])) }}" class="filter-pill {{ $activeCategorySlug === '' ? 'active' : '' }}">
                        Semua Paket
                    </a>
                    @foreach ($categories as $category)
                        <a
                            href="{{ route('packages.index', array_filter(['kategori' => $category->slug, 'q' => $search])) }}"
                            class="filter-pill {{ $activeCategorySlug === $category->slug ? 'active' : '' }}"
                        >
                            {{ $category->name }}
                            <span class="opacity-75 ms-1">({{ $category->packages_count }})</span>
                        </a>
                    @endforeach
                </div>
            </div>
            <div class="col-lg-4">
                <form action="{{ route('packages.index') }}" method="GET" class="d-flex gap-2">
                    @if ($activeCategorySlug !== '')
                        <input type="hidden" name="kategori" value="{{ $activeCategorySlug }}">
                    @endif
                    <input type="search" name="q" value="{{ $search }}" class="form-control form-control-sm" placeholder="Cari paket foto...">
                    <button type="submit" class="btn btn-studio btn-sm"><i class="bi bi-search"></i></button>
                </form>
            </div>
        </div>

        <!-- Daftar Paket -->
        <div class="row g-4">
            @forelse ($packages as $package)
                <div class="col-md-6 col-lg-4">
                    <article class="studio-card">
                        <a href="{{ route('packages.show', $package->slug) }}" class="package-thumb-wrap d-block">
                            <img src="{{ $package->image_url }}" alt="{{ $package->name }}" class="package-thumb" style="object-position: {{ $package->focal_position }};">
                            @if ($package->category)
                                <span class="package-cat-tag">{{ $package->category->name }}</span>
                            @endif
                        </a>
                        <div class="p-4 d-flex flex-column flex-grow-1">
                            <h2 class="h4 mb-2">
                                <a href="{{ route('packages.show', $package->slug) }}" class="text-decoration-none">{{ $package->name }}</a>
                            </h2>
                            <p class="small text-muted-warm mb-3 flex-grow-1">
                                {{ \Illuminate\Support\Str::limit($package->description, 115) }}
                            </p>
                            <div class="d-flex align-items-center gap-3 small text-muted-warm mb-3 pb-3 border-bottom">
                                <span><i class="bi bi-clock me-1 text-gold"></i> {{ $package->duration_minutes }} menit</span>
                                <span><i class="bi bi-images me-1 text-gold"></i> {{ $package->included_photos }} foto edit</span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between gap-2">
                                <div class="price-editorial">{{ $package->formatted_price }}</div>
                                <a href="{{ route('packages.show', $package->slug) }}" class="btn btn-studio btn-sm">Lihat Detail</a>
                            </div>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12">
                    <div class="studio-card-static p-5 text-center">
                        <i class="bi bi-search fs-1 text-gold mb-2 d-block"></i>
                        <h2 class="h4 mb-2">Paket Tidak Ditemukan</h2>
                        <p class="text-muted-warm small mb-3">Tidak ada paket yang sesuai dengan kata kunci atau filter kategori saat ini.</p>
                        <a href="{{ route('packages.index') }}" class="btn btn-outline-studio btn-sm">Tampilkan Semua Paket</a>
                    </div>
                </div>
            @endforelse
        </div>

        @if ($packages->hasPages())
            <div class="mt-5 d-flex justify-content-center">
                {{ $packages->links() }}
            </div>
        @endif
    </div>
</section>
@endsection
