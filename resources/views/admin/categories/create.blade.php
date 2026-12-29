@extends('layouts.admin')

@section('title', 'Tambah Kategori')
@section('page_title', 'Tambah Kategori Baru')

@section('content')
<div class="row">
    <div class="col-lg-7">
        <div class="studio-card-static p-4">
            <form action="{{ route('admin.categories.store') }}" method="POST">
                @csrf
                @include('admin.categories._form', ['submitLabel' => 'Simpan Kategori'])
            </form>
        </div>
    </div>
</div>
@endsection
