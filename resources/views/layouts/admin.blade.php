<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel Admin') — Lumière Foto Studio</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="admin-body">
    <!-- Backdrop Sidebar Mobile -->
    <div id="adminBackdrop" class="admin-backdrop"></div>

    <!-- Sidebar Navigasi Admin -->
    <aside id="adminSidebar" class="admin-sidebar">
        <div class="admin-sidebar-brand d-flex align-items-center justify-content-between">
            <a class="brand-mark" href="{{ route('home') }}">
                <div>
                    <span>Lumière<span class="brand-mark-dot ms-1"></span></span>
                    <span class="brand-sub">Panel Admin</span>
                </div>
            </a>
            <button type="button" class="btn btn-sm text-white-50 d-lg-none" data-toggle-sidebar aria-label="Tutup menu">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <nav class="flex-grow-1 pb-4">
            <div class="admin-nav-section">Ringkasan</div>
            @if (Route::has('admin.dashboard'))
                <a href="{{ route('admin.dashboard') }}" class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2"></i> Dashboard
                </a>
            @endif

            <div class="admin-nav-section">Katalog & Karya</div>
            @if (Route::has('admin.categories.index'))
                <a href="{{ route('admin.categories.index') }}" class="admin-nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    <i class="bi bi-tags"></i> Kategori
                </a>
            @endif
            @if (Route::has('admin.packages.index'))
                <a href="{{ route('admin.packages.index') }}" class="admin-nav-link {{ request()->routeIs('admin.packages.*') ? 'active' : '' }}">
                    <i class="bi bi-camera"></i> Paket Foto
                </a>
            @endif
            @if (Route::has('admin.galleries.index'))
                <a href="{{ route('admin.galleries.index') }}" class="admin-nav-link {{ request()->routeIs('admin.galleries.*') ? 'active' : '' }}">
                    <i class="bi bi-images"></i> Galeri Portofolio
                </a>
            @endif

            <div class="admin-nav-section">Operasional</div>
            @if (Route::has('admin.bookings.index'))
                <a href="{{ route('admin.bookings.index') }}" class="admin-nav-link {{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}">
                    <i class="bi bi-calendar2-check"></i> Manajemen Booking
                </a>
            @endif
            @if (Route::has('admin.reviews.index'))
                <a href="{{ route('admin.reviews.index') }}" class="admin-nav-link {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
                    <i class="bi bi-star"></i> Ulasan Pelanggan
                </a>
            @endif

            <div class="admin-nav-section">Tautan</div>
            <a href="{{ route('home') }}" class="admin-nav-link">
                <i class="bi bi-box-arrow-up-right"></i> Lihat Website
            </a>
        </nav>

        <div class="p-3 border-top" style="border-color: rgba(247, 244, 238, 0.1) !important;">
            <div class="small mb-2 text-truncate" style="color: var(--ink-on-dark-muted);">
                <i class="bi bi-person-badge me-1"></i> {{ auth()->user()->name ?? 'Admin' }}
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-light-studio btn-sm w-100">
                    <i class="bi bi-box-arrow-right me-1"></i> Keluar
                </button>
            </form>
        </div>
    </aside>

    <!-- Area Konten Utama -->
    <div class="admin-main">
        <header class="admin-topbar">
            <div class="d-flex align-items-center gap-3">
                <button type="button" class="btn btn-outline-secondary btn-sm d-lg-none" data-toggle-sidebar aria-label="Buka menu">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <div>
                    <h1 class="h5 mb-0 font-serif">@yield('page_title', 'Panel Admin')</h1>
                    @hasSection('page_subtitle')
                        <div class="text-muted-warm small">@yield('page_subtitle')</div>
                    @endif
                </div>
            </div>

            <div class="d-flex align-items-center gap-3">
                <span class="small text-muted-warm d-none d-md-inline">
                    {{ \Carbon\Carbon::now('Asia/Jakarta')->translatedFormat('l, d F Y') }}
                </span>
                <a href="{{ route('home') }}" class="btn btn-outline-studio btn-sm d-none d-sm-inline-flex align-items-center gap-1">
                    <i class="bi bi-globe2"></i> Situs Publik
                </a>
            </div>
        </header>

        <main class="admin-content">
            @include('partials.alerts')
            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/main.js') }}"></script>
    @stack('scripts')
</body>
</html>
