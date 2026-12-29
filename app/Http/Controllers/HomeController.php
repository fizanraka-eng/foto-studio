<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\Package;
use App\Models\Review;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Tampilkan halaman utama (Landing Page) Lumière Foto Studio.
     */
    public function index(): View
    {
        $popularPackages = Package::with('category')
            ->where('is_active', true)
            ->latest()
            ->take(3)
            ->get();

        $galleries = Gallery::with('category')
            ->latest()
            ->take(6)
            ->get();

        $reviews = Review::with(['user', 'booking.package'])
            ->latest()
            ->take(3)
            ->get();

        $reviewCount = Review::count();
        $averageRating = $reviewCount > 0 ? round((float) Review::avg('rating'), 1) : null;

        return view('home', compact(
            'popularPackages',
            'galleries',
            'reviews',
            'averageRating',
            'reviewCount',
        ));
    }
}
