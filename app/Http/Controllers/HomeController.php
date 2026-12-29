<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Tampilkan halaman utama (Landing Page) Lumière Foto Studio.
     * Aman dipanggil meski tabel paket, galeri, atau ulasan belum dimigrasikan pada Tahap 1.
     */
    public function index(): View
    {
        $popularPackages = collect();
        $galleries = collect();
        $reviews = collect();
        $averageRating = null;
        $reviewCount = 0;

        if (Schema::hasTable('packages') && class_exists(\App\Models\Package::class)) {
            $popularPackages = \App\Models\Package::with('category')
                ->where('is_active', true)
                ->latest()
                ->take(3)
                ->get();
        }

        if (Schema::hasTable('galleries') && class_exists(\App\Models\Gallery::class)) {
            $galleries = \App\Models\Gallery::with('category')
                ->latest()
                ->take(6)
                ->get();
        }

        if (Schema::hasTable('reviews') && class_exists(\App\Models\Review::class)) {
            $reviews = \App\Models\Review::with(['user', 'booking.package'])
                ->latest()
                ->take(3)
                ->get();
            $reviewCount = \App\Models\Review::count();
            $averageRating = $reviewCount > 0 ? round((float) \App\Models\Review::avg('rating'), 1) : null;
        }

        return view('home', compact(
            'popularPackages',
            'galleries',
            'reviews',
            'averageRating',
            'reviewCount',
        ));
    }
}
