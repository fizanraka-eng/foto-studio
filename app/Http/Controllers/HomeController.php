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

        $reviewStats = Review::selectRaw('COUNT(*) as total, AVG(rating) as avg_rating')->first();
        $reviewCount = (int) ($reviewStats->total ?? 0);
        $averageRating = $reviewCount > 0 ? round((float) $reviewStats->avg_rating, 1) : null;

        return view('home', compact(
            'popularPackages',
            'galleries',
            'reviews',
            'averageRating',
            'reviewCount',
        ));
    }
}
