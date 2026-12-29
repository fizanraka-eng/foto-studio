<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Package;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PackageController extends Controller
{
    /**
     * Tampilkan daftar paket foto untuk admin.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $categoryId = $request->query('category_id');

        $categories = Category::orderBy('name')->get();

        $packages = Package::with('category')
            ->when($search !== '', function ($query) use ($search) {
                $pattern = '%' . str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $search) . '%';
                $query->where(function ($sub) use ($pattern) {
                    $sub->whereRaw("name LIKE ? ESCAPE '!'", [$pattern])
                        ->orWhereRaw("description LIKE ? ESCAPE '!'", [$pattern]);
                });
            })
            ->when($categoryId, fn ($query) => $query->where('category_id', $categoryId))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.packages.index', compact('packages', 'categories', 'search', 'categoryId'));
    }

    /**
     * Tampilkan form tambah paket foto.
     */
    public function create(): View
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.packages.create', compact('categories'));
    }

    /**
     * Simpan paket foto baru beserta upload gambar.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:2000'],
            'price' => ['required', 'integer', 'min:0', 'max:1000000000'],
            'duration_minutes' => ['required', 'integer', 'min:15', 'max:1440'],
            'included_photos' => ['required', 'integer', 'min:1', 'max:2000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
        ], $this->validationMessages());

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('packages', 'public');
        }

        Package::create([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'slug' => $this->generateUniqueSlug($validated['name']),
            'description' => $validated['description'],
            'price' => $validated['price'],
            'duration_minutes' => $validated['duration_minutes'],
            'included_photos' => $validated['included_photos'],
            'image' => $imagePath,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('admin.packages.index')
            ->with('success', 'Paket foto baru berhasil ditambahkan.');
    }

    /**
     * Tampilkan form edit paket foto.
     */
    public function edit(Package $package): View
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.packages.edit', compact('package', 'categories'));
    }

    /**
     * Perbarui paket foto dan ganti gambar lama jika ada unggahan baru.
     */
    public function update(Request $request, Package $package): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:2000'],
            'price' => ['required', 'integer', 'min:0', 'max:1000000000'],
            'duration_minutes' => ['required', 'integer', 'min:15', 'max:1440'],
            'included_photos' => ['required', 'integer', 'min:1', 'max:2000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
        ], $this->validationMessages());

        $imagePath = $package->image;
        if ($request->hasFile('image')) {
            if ($package->image && Storage::disk('public')->exists($package->image)) {
                Storage::disk('public')->delete($package->image);
            }
            $imagePath = $request->file('image')->store('packages', 'public');
        }

        $slug = $package->name !== $validated['name']
            ? $this->generateUniqueSlug($validated['name'], $package->id)
            : $package->slug;

        $package->update([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'],
            'price' => $validated['price'],
            'duration_minutes' => $validated['duration_minutes'],
            'included_photos' => $validated['included_photos'],
            'image' => $imagePath,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.packages.index')
            ->with('success', 'Paket foto "' . $package->name . '" berhasil diperbarui.');
    }

    /**
     * Hapus paket foto beserta file gambar di storage.
     */
    public function destroy(Package $package): RedirectResponse
    {
        $name = $package->name;
        $image = $package->image;

        if ($package->bookings()->exists()) {
            return redirect()
                ->route('admin.packages.index')
                ->with('error', 'Paket "' . $name . '" tidak dapat dihapus karena sudah memiliki riwayat booking.');
        }

        try {
            $package->delete();
        } catch (QueryException) {
            return redirect()
                ->route('admin.packages.index')
                ->with('error', 'Paket "' . $name . '" tidak dapat dihapus karena sudah memiliki riwayat booking.');
        }

        if ($image && Storage::disk('public')->exists($image)) {
            Storage::disk('public')->delete($image);
        }

        return redirect()
            ->route('admin.packages.index')
            ->with('success', 'Paket foto "' . $name . '" berhasil dihapus.');
    }

    /**
     * Pesan validasi berbahasa Indonesia.
     *
     * @return array<string, string>
     */
    private function validationMessages(): array
    {
        return [
            'category_id.required' => 'Kategori paket wajib dipilih.',
            'category_id.exists' => 'Kategori yang dipilih tidak ditemukan.',
            'name.required' => 'Nama paket wajib diisi.',
            'name.max' => 'Nama paket maksimal 120 karakter.',
            'description.required' => 'Deskripsi paket wajib diisi.',
            'price.required' => 'Harga paket wajib diisi.',
            'price.integer' => 'Harga harus berupa angka bulat.',
            'price.min' => 'Harga tidak boleh negatif.',
            'duration_minutes.required' => 'Durasi sesi wajib diisi.',
            'duration_minutes.integer' => 'Durasi sesi harus berupa angka menit.',
            'duration_minutes.min' => 'Durasi sesi minimal 15 menit.',
            'included_photos.required' => 'Jumlah foto termasuk wajib diisi.',
            'included_photos.min' => 'Minimal mencakup 1 foto hasil edit.',
            'image.image' => 'Berkas yang diunggah harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ];
    }

    /**
     * Buat slug unik untuk paket foto.
     */
    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'paket-foto';
        $slug = $base;
        $counter = 2;

        while (
            Package::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
