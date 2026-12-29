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

        $totalReviews = Review::count();
        $averageRating = $totalReviews > 0 ? round((float) Review::avg('rating'), 1) : 0.0;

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
