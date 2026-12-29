@extends('layouts.app')

@section('title', 'Daftar Akun')

@section('content')
<section class="section-py-sm">
    <div class="container">
        <div class="row g-4 align-items-stretch justify-content-center">
            <div class="col-lg-5 d-none d-lg-block">
                <div class="auth-visual h-100">
                    <img src="{{ asset('images/hero-studio.jpg') }}" alt="Interior Lumière Foto Studio">
                    <div class="auth-visual-caption">
                        <span class="eyebrow text-white-50">Bergabung Bersama Kami</span>
                        <h2 class="h3 text-white mb-1">Mulai rencanakan sesi foto impian Anda.</h2>
                        <p class="small mb-0 text-white-50">Daftar sebagai customer untuk memesan jadwal, memantau status, dan memberikan ulasan.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-8 col-lg-5">
                <div class="studio-card-static p-4 p-md-5 h-100 d-flex flex-column justify-content-center">
                    <span class="eyebrow">Pendaftaran Customer</span>
                    <h1 class="h2 mb-2">Buat Akun Baru</h1>
                    <p class="text-muted-warm small mb-4">Lengkapi data berikut untuk mulai melakukan reservasi.</p>

                    <form action="{{ route('register.submit') }}" method="POST" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Lengkap</label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
                                class="form-control @error('name') is-invalid @enderror"
                                placeholder="Contoh: Nadia Larasati"
                                required
                                autofocus
                            >
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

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
                            >
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label">Nomor Telepon / WhatsApp <span class="text-muted-warm fw-normal">(opsional)</span></label>
                            <input
                                type="tel"
                                id="phone"
                                name="phone"
                                value="{{ old('phone') }}"
                                class="form-control @error('phone') is-invalid @enderror"
                                placeholder="0812-3456-7890"
                            >
                            @error('phone')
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
                                    placeholder="Minimal 8 karakter"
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

                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label">Konfirmasi Kata Sandi</label>
                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                class="form-control"
                                placeholder="Ulangi kata sandi"
                                required
                            >
                        </div>

                        <button type="submit" class="btn btn-studio w-100 py-2 mb-3">
                            Daftar Sekarang
                        </button>

                        <p class="text-center small text-muted-warm mb-0">
                            Sudah punya akun?
                            <a href="{{ route('login') }}" class="text-gold fw-semibold text-decoration-none">Masuk di sini</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
