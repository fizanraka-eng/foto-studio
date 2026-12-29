<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Gallery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class GalleryController extends Controller
{
    /**
     * Tampilkan daftar foto galeri portofolio.
     */
    public function index(Request $request): View
    {
        $categoryId = $request->query('category_id');
        $categories = Category::orderBy('name')->get();

        $galleries = Gallery::with('category')
            ->when($categoryId, fn ($query) => $query->where('category_id', $categoryId))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.galleries.index', compact('galleries', 'categories', 'categoryId'));
    }

    /**
     * Tampilkan form tambah foto galeri.
     */
    public function create(): View
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.galleries.create', compact('categories'));
    }

    /**
     * Simpan item galeri baru dan unggah foto ke storage publik.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['nullable', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:120'],
            'caption' => ['nullable', 'string', 'max:255'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'category_id.exists' => 'Kategori tidak valid.',
            'title.required' => 'Judul foto wajib diisi.',
            'title.max' => 'Judul foto maksimal 120 karakter.',
            'caption.max' => 'Keterangan singkat maksimal 255 karakter.',
            'image.required' => 'File gambar wajib diunggah.',
            'image.image' => 'Berkas harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $path = $request->file('image')->store('galleries', 'public');

        Gallery::create([
            'category_id' => $validated['category_id'] ?? null,
            'title' => $validated['title'],
            'caption' => $validated['caption'] ?? null,
            'image' => $path,
        ]);

        return redirect()
            ->route('admin.galleries.index')
            ->with('success', 'Foto berhasil ditambahkan ke galeri portofolio.');
    }

    /**
     * Tampilkan form edit foto galeri.
     */
    public function edit(Gallery $gallery): View
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.galleries.edit', compact('gallery', 'categories'));
    }

    /**
     * Perbarui foto galeri.
     */
    public function update(Request $request, Gallery $gallery): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['nullable', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:120'],
            'caption' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'category_id.exists' => 'Kategori tidak valid.',
            'title.required' => 'Judul foto wajib diisi.',
            'title.max' => 'Judul foto maksimal 120 karakter.',
            'caption.max' => 'Keterangan singkat maksimal 255 karakter.',
            'image.image' => 'Berkas harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $path = $gallery->image;
        if ($request->hasFile('image')) {
            if ($gallery->image && Storage::disk('public')->exists($gallery->image)) {
                Storage::disk('public')->delete($gallery->image);
            }
            $path = $request->file('image')->store('galleries', 'public');
        }

        $gallery->update([
            'category_id' => $validated['category_id'] ?? null,
            'title' => $validated['title'],
            'caption' => $validated['caption'] ?? null,
            'image' => $path,
        ]);

        return redirect()
            ->route('admin.galleries.index')
            ->with('success', 'Item galeri berhasil diperbarui.');
    }

    /**
     * Hapus item galeri dan file gambarnya dari storage.
     */
    public function destroy(Gallery $gallery): RedirectResponse
    {
        $title = $gallery->title;
        $image = $gallery->image;

        $gallery->delete();

        if ($image && Storage::disk('public')->exists($image)) {
            Storage::disk('public')->delete($image);
        }

        return redirect()
            ->route('admin.galleries.index')
            ->with('success', 'Foto "' . $title . '" berhasil dihapus dari galeri.');
    }
}
