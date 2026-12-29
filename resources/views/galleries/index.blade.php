@extends('layouts.app')

@section('title', 'Galeri Portofolio')
@section('meta_description', 'Koleksi karya terbaik Lumière Foto Studio dari sesi prewedding, wisuda, keluarga, dan produk komersial.')

@section('content')
<section class="page-header-editorial">
    <div class="container">
        <span class="eyebrow">Portofolio Terkurasi</span>
        <h1>Galeri Karya Lumière</h1>
        <p class="text-muted-warm mb-0" style="max-width: 600px;">
            Klik setiap foto untuk melihat tampilan penuh beserta catatan singkat konsep pemotretan.
        </p>
    </div>
</section>

<section class="section-py-sm">
    <div class="container">
        <!-- Filter Kategori Real-Time via JavaScript -->
        <div class="d-flex flex-wrap gap-2 mb-4" id="galleryFilters" role="group" aria-label="Filter kategori galeri">
            <button type="button" class="filter-pill active" data-filter="semua">Semua Karya</button>
            @foreach ($categories as $category)
                <button type="button" class="filter-pill" data-filter="{{ $category->slug }}">{{ $category->name }}</button>
            @endforeach
        </div>

        <!-- Grid Portofolio -->
        <div class="row g-3 g-md-4" id="galleryGrid">
            @forelse ($galleries as $index => $item)
                @php
                    $catSlug = $item->category->slug ?? 'lainnya';
                    $catName = $item->category->name ?? 'Studio';
                @endphp
                <div class="col-sm-6 col-lg-4 gallery-grid-item" data-category="{{ $catSlug }}">
                    <button
                        type="button"
                        class="gallery-card"
                        data-lightbox-trigger
                        data-src="{{ $item->image_url }}"
                        data-title="{{ $item->title }}"
                        data-category-label="{{ $catName }}"
                        data-caption="{{ $item->caption ?? '' }}"
                        aria-label="Perbesar foto {{ $item->title }}"
                    >
                        <div class="gallery-card-media">
                            <img src="{{ $item->image_url }}" alt="{{ $item->title }}" style="object-position: {{ $item->focal_position }};" loading="lazy">
                            <span class="gallery-zoom-badge" aria-hidden="true"><i class="bi bi-arrows-fullscreen"></i></span>
                        </div>
                        <div class="gallery-card-body">
                            <div class="gallery-card-category">{{ $catName }}</div>
                            <div class="gallery-card-title">{{ $item->title }}</div>
                            @if ($item->caption)
                                <p class="gallery-card-caption">{{ $item->caption }}</p>
                            @endif
                        </div>
                    </button>
                </div>
            @empty
                <div class="col-12">
                    <div class="studio-card-static p-5 text-center">
                        <i class="bi bi-images fs-1 text-gold mb-2 d-block"></i>
                        <h2 class="h4 mb-2">Belum Ada Karya Ditampilkan</h2>
                        <p class="text-muted-warm small mb-0">Galeri portofolio akan segera diperbarui oleh tim studio kami.</p>
                    </div>
                </div>
            @endforelse
        </div>

        <div id="galleryEmptyState" class="studio-card-static p-5 text-center d-none mt-3">
            <p class="text-muted-warm mb-0">Belum ada foto dalam kategori ini.</p>
        </div>
    </div>
</section>

<!-- Lightbox Modal JavaScript Murni -->
<div id="galleryLightbox" class="lightbox-modal" role="dialog" aria-modal="true" aria-labelledby="lightboxTitle">
    <div class="lightbox-dialog">
        <button type="button" id="lightboxClose" class="lightbox-close" aria-label="Tutup tampilan penuh">
            <i class="bi bi-x-lg"></i>
        </button>
        <img id="lightboxImage" src="" alt="" class="lightbox-image mb-3">
        <div class="text-white px-2">
            <div id="lightboxCategory" class="small text-uppercase" style="letter-spacing: 0.16em; color: #e6cfa4;"></div>
            <h2 id="lightboxTitle" class="h4 text-white font-serif mb-1"></h2>
            <p id="lightboxCaption" class="small text-white-50 mb-0 mx-auto" style="max-width: 620px;"></p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const filterButtons = document.querySelectorAll('#galleryFilters [data-filter]');
    const items = document.querySelectorAll('.gallery-grid-item');
    const emptyState = document.getElementById('galleryEmptyState');

    // Filter kategori real-time tanpa reload halaman
    filterButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const target = btn.getAttribute('data-filter');
            filterButtons.forEach((b) => b.classList.remove('active'));
            btn.classList.add('active');

            let visibleCount = 0;
            items.forEach((item) => {
                const match = target === 'semua' || item.getAttribute('data-category') === target;
                item.classList.toggle('d-none', !match);
                if (match) visibleCount++;
            });

            if (emptyState) {
                emptyState.classList.toggle('d-none', visibleCount > 0 || items.length === 0);
            }
        });
    });

    // Lightbox modal JavaScript murni
    const lightbox = document.getElementById('galleryLightbox');
    const lbImg = document.getElementById('lightboxImage');
    const lbTitle = document.getElementById('lightboxTitle');
    const lbCat = document.getElementById('lightboxCategory');
    const lbCaption = document.getElementById('lightboxCaption');
    const lbClose = document.getElementById('lightboxClose');

    const closeLightbox = () => {
        lightbox.classList.remove('is-open');
        document.body.style.overflow = '';
    };

    document.querySelectorAll('[data-lightbox-trigger]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            lbImg.src = trigger.getAttribute('data-src');
            lbImg.alt = trigger.getAttribute('data-title');
            lbTitle.textContent = trigger.getAttribute('data-title') || '';
            lbCat.textContent = trigger.getAttribute('data-category-label') || '';
            lbCaption.textContent = trigger.getAttribute('data-caption') || '';
            lightbox.classList.add('is-open');
            document.body.style.overflow = 'hidden';
            lbClose.focus();
        });
    });

    lbClose.addEventListener('click', closeLightbox);
    lightbox.addEventListener('click', (e) => {
        if (e.target === lightbox) closeLightbox();
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && lightbox.classList.contains('is-open')) {
            closeLightbox();
        }
    });
});
</script>
@endpush
