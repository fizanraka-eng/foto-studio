@extends('layouts.app')

@section('title', 'Halaman Tidak Ditemukan')

@section('content')
<section class="section-py">
    <div class="container text-center">
        <div class="mx-auto" style="max-width: 520px;">
            <span class="eyebrow">Kode 404</span>
            <h1 class="display-5 mb-3">Halaman Tidak Ditemukan</h1>
            <p class="text-muted-warm mb-4">
                Maaf, halaman yang Anda cari tidak tersedia atau telah dipindahkan.
            </p>
            <div class="d-flex justify-content-center gap-2">
                <a href="{{ route('home') }}" class="btn btn-studio">Kembali ke Beranda</a>
            </div>
        </div>
    </div>
</section>
@endsection
