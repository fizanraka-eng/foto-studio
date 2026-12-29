@extends('layouts.admin')

@section('title', 'Edit Foto Galeri')
@section('page_title', 'Edit Foto Galeri')

@section('content')
<div class="studio-card-static p-4">
    <form action="{{ route('admin.galleries.update', $gallery) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.galleries._form', ['gallery' => $gallery, 'categories' => $categories, 'submitLabel' => 'Perbarui Foto'])
    </form>
</div>
@endsection
