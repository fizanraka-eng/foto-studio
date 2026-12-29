@extends('layouts.admin')

@section('title', 'Kelola Galeri Portofolio')
@section('page_title', 'Galeri Portofolio')
@section('page_subtitle', 'Unggah dan kurasi hasil pemotretan terbaik yang ditampilkan kepada pengunjung.')

@section('content')
<div class="studio-card-static p-3 p-md-4 mb-4 d-flex flex-column flex-md-row gap-3 justify-content-between align-items-md-center">
    <form action="{{ route('admin.galleries.index') }}" method="GET" class="d-flex gap-2">
        <select name="category_id" aria-label="Filter kategori" class="form-select form-select-sm" style="min-width: 210px;">
            <option value="">Semua Kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" {{ (string) $categoryId === (string) $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-outline-studio btn-sm">Filter</button>
        @if ($categoryId)
            <a href="{{ route('admin.galleries.index') }}" class="btn btn-link btn-sm text-muted-warm">Reset</a>
        @endif
    </form>

    <a href="{{ route('admin.galleries.create') }}" class="btn btn-studio btn-sm">
        <i class="bi bi-cloud-arrow-up me-1"></i> Unggah Foto
    </a>
</div>

<div class="row g-3 g-md-4">
    @forelse ($galleries as $item)
        <div class="col-sm-6 col-lg-4 col-xl-3">
            <div class="studio-card">
                <div class="package-thumb-wrap">
                    <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="package-thumb" style="object-position: {{ $item->focal_position }};">
                    @if ($item->category)
                        <span class="package-cat-tag">{{ $item->category->name }}</span>
                    @endif
                </div>
                <div class="p-3 d-flex flex-column flex-grow-1">
                    <div class="fw-semibold mb-1">{{ $item->title }}</div>
                    @if ($item->caption)
                        <p class="small text-muted-warm mb-3 flex-grow-1">{{ \Illuminate\Support\Str::limit($item->caption, 70) }}</p>
                    @else
                        <div class="flex-grow-1 mb-3"></div>
                    @endif
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.galleries.edit', $item) }}" class="btn btn-outline-studio btn-sm flex-grow-1">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <form action="{{ route('admin.galleries.destroy', $item) }}" method="POST" data-confirm="Hapus foto '{{ $item->title }}' dari galeri?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm" aria-label="Hapus foto">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="studio-card-static p-5 text-center text-muted-warm">
                <i class="bi bi-images fs-1 text-gold mb-2 d-block"></i>
                Belum ada foto pada galeri portofolio. Silakan unggah foto pertama Anda.
            </div>
        </div>
    @endforelse
</div>

@if ($galleries->hasPages())
    <div class="mt-4 d-flex justify-content-end">
        {{ $galleries->links() }}
    </div>
@endif
@endsection
