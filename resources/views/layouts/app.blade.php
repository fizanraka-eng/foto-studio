<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('meta_description', 'Lumière Foto Studio — Studio fotografi profesional untuk Prewedding, Wisuda, Keluarga, serta Produk & Komersial dengan estetika editorial abadi.')">
    <title>@yield('title', 'Lumière Foto Studio') — Studio Fotografi Profesional</title>

    <!-- Google Fonts: Playfair Display + Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 & Bootstrap Icons via CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Custom Editorial Styles -->
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
    <!-- Navbar Responsif -->
    <header>
        <nav class="navbar navbar-expand-lg navbar-studio sticky-top">
            <div class="container">
                <a class="brand-mark" href="{{ route('home') }}">
                    <div>
                        <span>Lumière<span class="brand-mark-dot ms-1"></span></span>
                        <span class="brand-sub">Foto Studio</span>
                    </div>
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Buka navigasi">
                    <i class="bi bi-list fs-4"></i>
                </button>

                <div class="collapse navbar-collapse" id="mainNavbar">
                    <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('packages.*') ? 'active' : '' }}" href="{{ Route::has('packages.index') ? route('packages.index') : url('/#paket') }}">Paket Foto</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('galleries.*') ? 'active' : '' }}" href="{{ Route::has('galleries.index') ? route('galleries.index') : url('/#galeri') }}">Galeri</a>
                        </li>
                        @auth
                            @if (auth()->user()->isCustomer() && Route::has('bookings.index'))
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('bookings.*') ? 'active' : '' }}" href="{{ route('bookings.index') }}">Booking Saya</a>
                                </li>
                            @endif
                        @endauth
                    </ul>

                    <div class="d-flex flex-column flex-lg-row align-items-lg-center gap-2">
                        @guest
                            <a href="{{ route('login') }}" class="btn btn-link text-decoration-none text-dark px-2">Masuk</a>
                            <a href="{{ route('register') }}" class="btn btn-studio btn-sm">Daftar Akun</a>
                        @else
                            @if (Route::has('bookings.create') && auth()->user()->isCustomer())
                                <a href="{{ route('bookings.create') }}" class="btn btn-gold btn-sm">
                                    <i class="bi bi-calendar-check me-1"></i> Pesan Sesi
                                </a>
                            @endif

                            <div class="dropdown">
                                <button class="btn btn-outline-studio btn-sm dropdown-toggle d-inline-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bi bi-person-circle"></i>
                                    <span class="text-truncate" style="max-width: 140px;">{{ auth()->user()->name }}</span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-studio">
                                    <li class="px-3 py-2 border-bottom mb-1">
                                        <div class="fw-semibold small">{{ auth()->user()->name }}</div>
                                        <div class="text-muted-warm" style="font-size: 0.76rem;">
                                            {{ auth()->user()->isAdmin() ? 'Administrator' : 'Customer' }} &middot; {{ auth()->user()->email }}
                                        </div>
                                    </li>
                                    @if (auth()->user()->isAdmin() && Route::has('admin.dashboard'))
                                        <li>
                                            <a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                                                <i class="bi bi-speedometer2 me-2"></i> Panel Admin
                                            </a>
                                        </li>
                                    @endif
                                    @if (Route::has('bookings.index'))
                                        <li>
                                            <a class="dropdown-item" href="{{ route('bookings.index') }}">
                                                <i class="bi bi-journal-bookmark me-2"></i> Riwayat Booking
                                            </a>
                                        </li>
                                    @endif
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form action="{{ route('logout') }}" method="POST">
                                            @csrf
                                            <button type="submit" class="dropdown-item text-danger">
                                                <i class="bi bi-box-arrow-right me-2"></i> Keluar
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        @endguest
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <!-- Flash Message -->
    @if (session('success') || session('error') || session('warning'))
        <div class="container mt-3 no-print">
            @include('partials.alerts')
        </div>
    @endif

    <!-- Konten Utama -->
    <main>
        @yield('content')
    </main>

    <!-- Footer Profesional -->
    <footer class="footer-studio">
        <div class="container">
            <div class="row g-4 justify-content-between">
                <div class="col-lg-4">
                    <a class="brand-mark text-white mb-3 d-inline-flex" href="{{ route('home') }}">
                        <div>
                            <span>Lumière<span class="brand-mark-dot ms-1"></span></span>
                            <span class="brand-sub" style="color: var(--ink-on-dark-muted);">Foto Studio</span>
                        </div>
                    </a>
                    <p class="small mb-3" style="color: var(--ink-on-dark-muted); max-width: 340px;">
                        Menangkap cahaya alami, kehangatan emosi, dan detail terbaik dalam setiap bingkai. Studio fotografi editorial berlokasi di Bandung.
                    </p>
                    <div class="d-flex gap-3">
                        <a href="https://instagram.com/lumierefotostudio.id" target="_blank" rel="noopener noreferrer" aria-label="Instagram Lumière Foto Studio"><i class="bi bi-instagram fs-5"></i></a>
                        <a href="https://wa.me/6281223456789" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp Lumière Foto Studio"><i class="bi bi-whatsapp fs-5"></i></a>
                        <a href="mailto:halo@lumierefotostudio.id" aria-label="Email Lumière Foto Studio"><i class="bi bi-envelope fs-5"></i></a>
                    </div>
                </div>

                <div class="col-6 col-md-4 col-lg-2">
                    <div class="footer-heading">Navigasi</div>
                    <ul class="list-unstyled small d-flex flex-column gap-2">
                        <li><a href="{{ route('home') }}">Beranda</a></li>
                        <li><a href="{{ Route::has('packages.index') ? route('packages.index') : url('/#paket') }}">Paket Foto</a></li>
                        <li><a href="{{ Route::has('galleries.index') ? route('galleries.index') : url('/#galeri') }}">Galeri Portofolio</a></li>
                        <li><a href="{{ Route::has('bookings.create') ? route('bookings.create') : route('login') }}">Reservasi Sesi</a></li>
                    </ul>
                </div>

                <div class="col-6 col-md-4 col-lg-3">
                    <div class="footer-heading">Layanan Studio</div>
                    <ul class="list-unstyled small d-flex flex-column gap-2">
                        <li><a href="{{ Route::has('packages.index') ? route('packages.index', ['kategori' => 'prewedding']) : url('/#paket') }}">Foto Prewedding</a></li>
                        <li><a href="{{ Route::has('packages.index') ? route('packages.index', ['kategori' => 'wisuda']) : url('/#paket') }}">Foto Wisuda</a></li>
                        <li><a href="{{ Route::has('packages.index') ? route('packages.index', ['kategori' => 'keluarga']) : url('/#paket') }}">Foto Keluarga</a></li>
                        <li><a href="{{ Route::has('packages.index') ? route('packages.index', ['kategori' => 'produk-komersial']) : url('/#paket') }}">Produk & Komersial</a></li>
                    </ul>
                </div>

                <div class="col-md-4 col-lg-3">
                    <div class="footer-heading">Studio & Jam Buka</div>
                    <ul class="list-unstyled small d-flex flex-column gap-2" style="color: var(--ink-on-dark-muted);">
                        <li><i class="bi bi-geo-alt me-2 text-gold"></i> Jl. Dipati Ukur No. 48, Bandung</li>
                        <li><i class="bi bi-clock me-2 text-gold"></i> Setiap Hari, 09.00 – 20.00 WIB</li>
                        <li><i class="bi bi-telephone me-2 text-gold"></i> +62 812-2345-6789</li>
                        <li><i class="bi bi-envelope me-2 text-gold"></i> halo@lumierefotostudio.id</li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
                <div>&copy; {{ date('Y') }} Lumière Foto Studio. Seluruh hak cipta dilindungi.</div>
                <div>Dirancang dengan hangat untuk setiap momen berharga.</div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle via CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/main.js') }}"></script>
    @stack('scripts')
</body>
</html>
