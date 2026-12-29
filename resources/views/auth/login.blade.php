@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
<section class="section-py-sm">
    <div class="container">
        <div class="row g-4 align-items-stretch justify-content-center">
            <div class="col-lg-5 d-none d-lg-block">
                <div class="auth-visual h-100">
                    <img src="{{ asset('images/about-studio.jpg') }}" alt="Lumière Foto Studio">
                    <div class="auth-visual-caption">
                        <span class="eyebrow text-white-50">Selamat Datang Kembali</span>
                        <h2 class="h3 text-white mb-1">Ruang tenang untuk momen bermakna.</h2>
                        <p class="small mb-0 text-white-50">Masuk untuk mengelola reservasi sesi pemotretan Anda.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-8 col-lg-5">
                <div class="studio-card-static p-4 p-md-5 h-100 d-flex flex-column justify-content-center">
                    <span class="eyebrow">Akses Akun</span>
                    <h1 class="h2 mb-2">Masuk ke Lumière</h1>
                    <p class="text-muted-warm small mb-4">Masukkan email dan kata sandi akun Anda untuk melanjutkan.</p>

                    <form action="{{ route('login.submit') }}" method="POST" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label">Alamat Email</label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                class="form-control @error('email') is-invalid @enderror"
                                placeholder="nama@email.com"
                                required
                                autofocus
                            >
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Kata Sandi</label>
                            <div class="input-group">
                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    placeholder="Masukkan kata sandi"
                                    required
                                >
                                <button type="button" class="btn btn-outline-secondary" data-toggle-password="#password" aria-label="Tampilkan kata sandi">
                                    <i class="bi bi-eye"></i>
                                </button>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label small text-muted-warm" for="remember">Ingat saya</label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-studio w-100 py-2 mb-3">
                            Masuk
                        </button>

                        <p class="text-center small text-muted-warm mb-0">
                            Belum memiliki akun?
                            <a href="{{ route('register') }}" class="text-gold fw-semibold text-decoration-none">Daftar di sini</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
