@extends('layouts.admin')

@section('title', 'Edit Kategori')
@section('page_title', 'Edit Kategori')

@section('content')
<div class="row">
    <div class="col-lg-7">
        <div class="studio-card-static p-4">
            <form action="{{ route('admin.categories.update', $category) }}" method="POST">
                @csrf
                @method('PUT')
                @include('admin.categories._form', ['category' => $category, 'submitLabel' => 'Perbarui Kategori'])
            </form>
        </div>
    </div>
</div>
@endsection
