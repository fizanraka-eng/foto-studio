@extends('layouts.admin')

@section('title', 'Edit Paket Foto')
@section('page_title', 'Edit Paket Foto')

@section('content')
<div class="studio-card-static p-4">
    <form action="{{ route('admin.packages.update', $package) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.packages._form', ['package' => $package, 'categories' => $categories, 'submitLabel' => 'Perbarui Paket'])
    </form>
</div>
@endsection
