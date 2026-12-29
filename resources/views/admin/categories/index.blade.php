@extends('layouts.admin')

@section('title', 'Kelola Kategori')
@section('page_title', 'Kategori Layanan')
@section('page_subtitle', 'Atur pengelompokan paket foto dan karya galeri portofolio.')

@section('content')
<div class="studio-card-static overflow-hidden">
    <div class="p-3 p-md-4 border-bottom d-flex flex-column flex-md-row gap-3 justify-content-between align-items-md-center">
        <form action="{{ route('admin.categories.index') }}" method="GET" class="d-flex gap-2 flex-grow-1" style="max-width: 420px;">
            <input type="search" name="q" value="{{ $search }}" class="form-control form-control-sm" placeholder="Cari nama atau deskripsi kategori...">
            <button type="submit" class="btn btn-outline-studio btn-sm">Cari</button>
            @if ($search !== '')
                <a href="{{ route('admin.categories.index') }}" class="btn btn-link btn-sm text-muted-warm">Reset</a>
            @endif
        </form>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-studio btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-studio">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Kategori</th>
                    <th>Slug</th>
                    <th>Jumlah Paket</th>
                    <th>Jumlah Galeri</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $index => $category)
                    <tr>
                        <td class="text-muted-warm">{{ $categories->firstItem() + $index }}</td>
                        <td>
                            <div class="fw-semibold">{{ $category->name }}</div>
                            @if ($category->description)
                                <div class="small text-muted-warm">{{ \Illuminate\Support\Str::limit($category->description, 65) }}</div>
                            @endif
                        </td>
                        <td><code class="small">{{ $category->slug }}</code></td>
                        <td><span class="badge bg-light text-dark border">{{ $category->packages_count }} paket</span></td>
                        <td><span class="badge bg-light text-dark border">{{ $category->galleries_count }} foto</span></td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-outline-studio btn-sm me-1">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="d-inline" data-confirm="Hapus kategori '{{ $category->name }}'? Semua paket yang terhubung akan ikut terhapus.">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted-warm">
                            Belum ada data kategori. Silakan tambahkan kategori pertama Anda.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($categories->hasPages())
        <div class="p-3 border-top d-flex justify-content-end">
            {{ $categories->links() }}
        </div>
    @endif
</div>
@endsection
