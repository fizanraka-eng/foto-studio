<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PackageCatalogController extends Controller
{
    /**
     * Tampilkan katalog paket foto aktif dengan filter kategori dan pencarian.
     */
    public function index(Request $request): View
    {
        $activeCategorySlug = trim((string) $request->query('kategori', ''));
        $search = trim((string) $request->query('q', ''));

        $categories = Category::withCount(['packages' => fn ($q) => $q->where('is_active', true)])
            ->orderBy('name')
            ->get();

        $packages = Package::with('category')
            ->where('is_active', true)
            ->when($activeCategorySlug !== '', function ($query) use ($activeCategorySlug) {
                $query->whereHas('category', fn ($c) => $c->where('slug', $activeCategorySlug));
            })
            ->when($search !== '', function ($query) use ($search) {
                $pattern = '%' . str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $search) . '%';
                $query->where(function ($sub) use ($pattern) {
                    $sub->whereRaw("name LIKE ? ESCAPE '!'", [$pattern])
                        ->orWhereRaw("description LIKE ? ESCAPE '!'", [$pattern]);
                });
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('packages.index', compact('packages', 'categories', 'activeCategorySlug', 'search'));
    }

    /**
     * Tampilkan halaman detail satu paket foto.
     */
    public function show(string $slug): View
    {
        $package = Package::with('category')
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $relatedPackages = Package::with('category')
            ->where('is_active', true)
            ->where('category_id', $package->category_id)
            ->where('id', '!=', $package->id)
            ->take(3)
            ->get();

        return view('packages.show', compact('package', 'relatedPackages'));
    }
}
