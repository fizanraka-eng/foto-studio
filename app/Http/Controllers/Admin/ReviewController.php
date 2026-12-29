<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ReviewController extends Controller
{
    /**
     * Tampilkan seluruh ulasan pelanggan.
     */
    public function index(): View
    {
        $reviews = Review::with(['user', 'booking.package'])
            ->latest()
            ->paginate(10);

        $reviewStats = Review::selectRaw('COUNT(*) as total, AVG(rating) as avg_rating')->first();
        $totalReviews = (int) ($reviewStats->total ?? 0);
        $averageRating = $totalReviews > 0 ? round((float) $reviewStats->avg_rating, 1) : 0.0;

        return view('admin.reviews.index', compact('reviews', 'totalReviews', 'averageRating'));
    }

    /**
     * Hapus ulasan pelanggan.
     */
    public function destroy(Review $review): RedirectResponse
    {
        $review->delete();

        return redirect()
            ->route('admin.reviews.index')
            ->with('success', 'Ulasan berhasil dihapus.');
    }
}
