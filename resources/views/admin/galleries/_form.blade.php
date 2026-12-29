<div class="row g-4">
    <div class="col-lg-7">
        <div class="mb-3">
            <label for="title" class="form-label">Judul Foto <span class="text-danger">*</span></label>
            <input
                type="text"
                id="title"
                name="title"
                value="{{ old('title', $gallery->title ?? '') }}"
                class="form-control @error('title') is-invalid @enderror"
                placeholder="Contoh: Senja di Balik Tirai Linen"
                required
            >
            @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="category_id" class="form-label">Kategori <span class="text-muted-warm fw-normal">(opsional)</span></label>
            <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                <option value="">-- Tanpa Kategori --</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ (string) old('category_id', $gallery->category_id ?? '') === (string) $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label for="caption" class="form-label">Keterangan / Caption <span class="text-muted-warm fw-normal">(opsional)</span></label>
            <textarea
                id="caption"
                name="caption"
                rows="3"
                class="form-control @error('caption') is-invalid @enderror"
                placeholder="Ceritakan singkat tentang konsep pencahayaan atau momen pada foto ini..."
            >{{ old('caption', $gallery->caption ?? '') }}</textarea>
            @error('caption')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-lg-5">
        <label for="image" class="form-label">
            File Foto
            @if (isset($gallery))
                <span class="text-muted-warm fw-normal">(biarkan kosong jika tidak diubah)</span>
            @else
                <span class="text-danger">*</span>
            @endif
        </label>
        <div class="border rounded bg-linen overflow-hidden ratio ratio-4x3 mb-2 d-flex align-items-center justify-content-center">
            @php
                $hasExisting = isset($gallery) && $gallery->image;
            @endphp
            <img
                id="galleryImagePreview"
                src="{{ $hasExisting ? $gallery->image_url : '' }}"
                alt="Preview foto galeri"
                class="w-100 h-100 object-fit-cover {{ $hasExisting ? '' : 'd-none' }}"
            >
            <div id="galleryImagePlaceholder" class="d-flex flex-column align-items-center justify-content-center text-muted-warm small {{ $hasExisting ? 'd-none' : '' }}">
                <i class="bi bi-image fs-2 mb-1"></i>
                <span>Pratinjau foto</span>
            </div>
        </div>
        <input
            type="file"
            id="image"
            name="image"
            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
            class="form-control form-control-sm @error('image') is-invalid @enderror"
            data-preview-target="#galleryImagePreview"
            data-preview-placeholder="#galleryImagePlaceholder"
            {{ isset($gallery) ? '' : 'required' }}
        >
        <div class="form-text">Format JPG, PNG, atau WEBP. Maksimal 2 MB.</div>
        @error('image')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="d-flex gap-2 pt-3 border-top">
    <button type="submit" class="btn btn-studio">
        <i class="bi bi-check-lg me-1"></i> {{ $submitLabel ?? 'Simpan Foto' }}
    </button>
    <a href="{{ route('admin.galleries.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>
