@extends('layouts.admin')

@section('title', 'Unggah Foto Galeri')
@section('page_title', 'Unggah Foto ke Galeri')

@section('content')
<div class="studio-card-static p-4">
    <form action="{{ route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('admin.galleries._form', ['categories' => $categories, 'submitLabel' => 'Unggah ke Galeri'])
    </form>
</div>
@endsection
