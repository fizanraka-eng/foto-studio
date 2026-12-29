@extends('layouts.app')

@section('title', 'Akses Ditolak')

@section('content')
<section class="section-py">
    <div class="container text-center">
        <div class="mx-auto" style="max-width: 520px;">
            <span class="eyebrow">Kode 403</span>
            <h1 class="display-5 mb-3">Akses Tidak Diizinkan</h1>
            <p class="text-muted-warm mb-4">
                {{ $exception->getMessage() ?: 'Anda tidak memiliki hak akses untuk membuka halaman ini.' }}
            </p>
            <div class="d-flex justify-content-center gap-2">
                <a href="{{ route('home') }}" class="btn btn-studio">Kembali ke Beranda</a>
            </div>
        </div>
    </div>
</section>
@endsection
