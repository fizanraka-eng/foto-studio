<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /**
     * Simpan ulasan customer untuk booking miliknya yang telah berstatus completed.
     */
    public function store(Request $request, Booking $booking): RedirectResponse
    {
        if ($booking->user_id !== $request->user()->id) {
            abort(403, 'Anda tidak berhak memberikan ulasan pada reservasi milik pengguna lain.');
        }

        if ($booking->status !== 'completed') {
            return back()->with('error', 'Ulasan hanya dapat dikirimkan setelah sesi pemotretan selesai.');
        }

        if ($booking->review()->exists()) {
            return back()->with('warning', 'Anda sudah pernah mengirimkan ulasan untuk reservasi ini.');
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'rating.required' => 'Silakan pilih nilai bintang (1–5).',
            'rating.integer' => 'Rating harus berupa angka bulat.',
            'rating.between' => 'Rating harus berada di antara 1 sampai 5 bintang.',
            'comment.required' => 'Komentar ulasan wajib diisi.',
            'comment.min' => 'Komentar ulasan minimal terdiri dari 5 karakter.',
            'comment.max' => 'Komentar ulasan maksimal 1000 karakter.',
        ]);

        Review::create([
            'booking_id' => $booking->id,
            'user_id' => $request->user()->id,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'],
        ]);

        return redirect()
            ->route('bookings.show', $booking)
            ->with('success', 'Terima kasih! Ulasan Anda berhasil disimpan dan tampil di halaman utama.');
    }
}
