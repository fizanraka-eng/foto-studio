@extends('layouts.admin')

@section('title', 'Tambah Paket Foto')
@section('page_title', 'Tambah Paket Foto Baru')

@section('content')
<div class="studio-card-static p-4">
    <form action="{{ route('admin.packages.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('admin.packages._form', ['categories' => $categories, 'submitLabel' => 'Simpan Paket'])
    </form>
</div>
@endsection
