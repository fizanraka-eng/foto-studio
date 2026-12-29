<div class="row g-4">
    <div class="col-lg-8">
        <div class="mb-3">
            <label for="name" class="form-label">Nama Paket <span class="text-danger">*</span></label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $package->name ?? '') }}"
                class="form-control @error('name') is-invalid @enderror"
                placeholder="Contoh: Prewedding Royal Studio"
                required
            >
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="category_id" class="form-label">Kategori <span class="text-danger">*</span></label>
            <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                <option value="">-- Pilih Kategori --</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ (string) old('category_id', $package->category_id ?? '') === (string) $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <label for="price" class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
                <input
                    type="number"
                    id="price"
                    name="price"
                    min="0"
                    step="1000"
                    value="{{ old('price', $package->price ?? '') }}"
                    class="form-control @error('price') is-invalid @enderror"
                    placeholder="750000"
                    required
                >
                @error('price')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-4">
                <label for="duration_minutes" class="form-label">Durasi (Menit) <span class="text-danger">*</span></label>
                <input
                    type="number"
                    id="duration_minutes"
                    name="duration_minutes"
                    min="15"
                    step="15"
                    value="{{ old('duration_minutes', $package->duration_minutes ?? 60) }}"
                    class="form-control @error('duration_minutes') is-invalid @enderror"
                    required
                >
                @error('duration_minutes')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-4">
                <label for="included_photos" class="form-label">Foto Edit <span class="text-danger">*</span></label>
                <input
                    type="number"
                    id="included_photos"
                    name="included_photos"
                    min="1"
                    value="{{ old('included_photos', $package->included_photos ?? 10) }}"
                    class="form-control @error('included_photos') is-invalid @enderror"
                    required
                >
                @error('included_photos')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Deskripsi Paket <span class="text-danger">*</span></label>
            <textarea
                id="description"
                name="description"
                rows="5"
                class="form-control @error('description') is-invalid @enderror"
                placeholder="Rincian fasilitas, latar studio, kostum, cetak, atau ketentuan sesi..."
                required
            >{{ old('description', $package->description ?? '') }}</textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-check form-switch mb-4">
            <input type="hidden" name="is_active" value="0">
            <input
                class="form-check-input"
                type="checkbox"
                role="switch"
                id="is_active"
                name="is_active"
                value="1"
                {{ old('is_active', $package->is_active ?? true) ? 'checked' : '' }}
            >
            <label class="form-check-label" for="is_active">Aktifkan paket (tampil di katalog publik)</label>
        </div>
    </div>

    <div class="col-lg-4">
        <label for="image" class="form-label">Foto Sampul Paket</label>
        <div class="border rounded bg-linen overflow-hidden ratio ratio-4x3 mb-2 d-flex align-items-center justify-content-center">
            @php
                $hasExisting = isset($package) && $package->image;
            @endphp
            <img
                id="packageImagePreview"
                src="{{ $hasExisting ? $package->image_url : '' }}"
                alt="Preview foto paket"
                class="w-100 h-100 object-fit-cover {{ $hasExisting ? '' : 'd-none' }}"
            >
            <div id="packageImagePlaceholder" class="d-flex flex-column align-items-center justify-content-center text-muted-warm small {{ $hasExisting ? 'd-none' : '' }}">
                <i class="bi bi-image fs-2 mb-1"></i>
                <span>Pratinjau gambar</span>
            </div>
        </div>
        <input
            type="file"
            id="image"
            name="image"
            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
            class="form-control form-control-sm @error('image') is-invalid @enderror"
            data-preview-target="#packageImagePreview"
            data-preview-placeholder="#packageImagePlaceholder"
        >
        <div class="form-text">Format JPG, PNG, atau WEBP. Maksimal 2 MB.</div>
        @error('image')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="d-flex gap-2 pt-3 border-top">
    <button type="submit" class="btn btn-studio">
        <i class="bi bi-check-lg me-1"></i> {{ $submitLabel ?? 'Simpan Paket' }}
    </button>
    <a href="{{ route('admin.packages.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>
