@extends('layouts.admin')

@section('title', 'Kelola Paket Foto')
@section('page_title', 'Paket Foto')
@section('page_subtitle', 'Kelola harga, durasi, kuota foto, gambar sampul, dan status ketersediaan paket.')

@section('content')
<div class="studio-card-static overflow-hidden">
    <div class="p-3 p-md-4 border-bottom d-flex flex-column flex-lg-row gap-3 justify-content-between align-items-lg-center">
        <form action="{{ route('admin.packages.index') }}" method="GET" class="d-flex flex-wrap gap-2 flex-grow-1">
            <input type="search" name="q" value="{{ $search }}" class="form-control form-control-sm" style="max-width: 260px;" placeholder="Cari nama paket...">
            <select name="category_id" aria-label="Filter kategori" class="form-select form-select-sm" style="max-width: 200px;">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ (string) $categoryId === (string) $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-outline-studio btn-sm">Filter</button>
            @if ($search !== '' || $categoryId)
                <a href="{{ route('admin.packages.index') }}" class="btn btn-link btn-sm text-muted-warm">Reset</a>
            @endif
        </form>
        <a href="{{ route('admin.packages.create') }}" class="btn btn-studio btn-sm text-nowrap">
            <i class="bi bi-plus-lg me-1"></i> Tambah Paket
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-studio">
            <thead>
                <tr>
                    <th>Paket</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Durasi / Foto</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($packages as $package)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <img src="{{ $package->image_url }}" alt="{{ $package->name }}" class="rounded border object-fit-cover" style="width: 64px; height: 48px;">
                                <div>
                                    <div class="fw-semibold">{{ $package->name }}</div>
                                    <div class="small text-muted-warm">/{{ $package->slug }}</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $package->category->name ?? '-' }}</td>
                        <td class="fw-semibold text-nowrap">{{ $package->formatted_price }}</td>
                        <td class="small text-muted-warm text-nowrap">
                            {{ $package->duration_minutes }} mnt &middot; {{ $package->included_photos }} foto
                        </td>
                        <td>
                            @if ($package->is_active)
                                <span class="badge-status badge-completed"><i class="bi bi-check-circle"></i> Aktif</span>
                            @else
                                <span class="badge-status badge-cancelled"><i class="bi bi-pause-circle"></i> Nonaktif</span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.packages.edit', $package) }}" class="btn btn-outline-studio btn-sm me-1">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <form action="{{ route('admin.packages.destroy', $package) }}" method="POST" class="d-inline" data-confirm="Hapus paket '{{ $package->name }}'?">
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
                            Belum ada paket foto. Tambahkan paket pertama untuk ditampilkan di katalog publik.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($packages->hasPages())
        <div class="p-3 border-top d-flex justify-content-end">
            {{ $packages->links() }}
        </div>
    @endif
</div>
@endsection
