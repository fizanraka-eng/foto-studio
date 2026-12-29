<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookingController extends Controller
{
    /**
     * Tampilkan daftar seluruh booking dengan filter status, pencarian, dan pagination.
     */
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', 'semua');
        $search = trim((string) $request->query('q', ''));
        $allowedStatuses = ['pending', 'confirmed', 'completed', 'cancelled'];

        $bookings = Booking::with(['user', 'package.category', 'review'])
            ->when(in_array($status, $allowedStatuses, true), fn ($q) => $q->where('status', $status))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('booking_code', 'like', '%' . $search . '%')
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', '%' . $search . '%')
                            ->orWhere('email', 'like', '%' . $search . '%'))
                        ->orWhereHas('package', fn ($p) => $p->where('name', 'like', '%' . $search . '%'));
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $statusCounts = [
            'semua' => Booking::count(),
            'pending' => Booking::where('status', 'pending')->count(),
            'confirmed' => Booking::where('status', 'confirmed')->count(),
            'completed' => Booking::where('status', 'completed')->count(),
            'cancelled' => Booking::where('status', 'cancelled')->count(),
        ];

        return view('admin.bookings.index', compact('bookings', 'status', 'search', 'statusCounts'));
    }

    /**
     * Perbarui status booking (Konfirmasi, Selesaikan, Batalkan).
     */
    public function updateStatus(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['pending', 'confirmed', 'completed', 'cancelled'])],
        ], [
            'status.required' => 'Status baru wajib dipilih.',
            'status.in' => 'Status booking tidak valid.',
        ]);

        $booking->update(['status' => $validated['status']]);

        return back()->with(
            'success',
            'Status reservasi ' . $booking->booking_code . ' berhasil diubah menjadi "' . $booking->status_label . '".'
        );
    }

    /**
     * Hapus data booking.
     */
    public function destroy(Booking $booking): RedirectResponse
    {
        $code = $booking->booking_code;
        $booking->delete();

        return redirect()
            ->route('admin.bookings.index')
            ->with('success', 'Data booking ' . $code . ' berhasil dihapus.');
    }
}
