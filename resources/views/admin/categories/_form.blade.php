<div class="mb-3">
    <label for="name" class="form-label">Nama Kategori <span class="text-danger">*</span></label>
    <input
        type="text"
        id="name"
        name="name"
        value="{{ old('name', $category->name ?? '') }}"
        class="form-control @error('name') is-invalid @enderror"
        placeholder="Contoh: Prewedding"
        required
    >
    <div class="form-text">Slug URL akan dibuat secara otomatis dari nama kategori.</div>
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-4">
    <label for="description" class="form-label">Deskripsi Singkat</label>
    <textarea
        id="description"
        name="description"
        rows="3"
        class="form-control @error('description') is-invalid @enderror"
        placeholder="Jelaskan jenis pemotretan dalam kategori ini..."
    >{{ old('description', $category->description ?? '') }}</textarea>
    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-studio">
        <i class="bi bi-check-lg me-1"></i> {{ $submitLabel ?? 'Simpan' }}
    </button>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>
