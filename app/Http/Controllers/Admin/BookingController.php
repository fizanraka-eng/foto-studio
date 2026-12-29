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
                $pattern = '%' . str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $search) . '%';
                $query->where(function ($sub) use ($pattern) {
                    $sub->whereRaw("booking_code LIKE ? ESCAPE '!'", [$pattern])
                        ->orWhereHas('user', fn ($u) => $u->whereRaw("name LIKE ? ESCAPE '!'", [$pattern])
                            ->orWhereRaw("email LIKE ? ESCAPE '!'", [$pattern]))
                        ->orWhereHas('package', fn ($p) => $p->whereRaw("name LIKE ? ESCAPE '!'", [$pattern]));
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $groupedCounts = Booking::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $statusCounts = [
            'semua' => (int) $groupedCounts->sum(),
            'pending' => (int) ($groupedCounts['pending'] ?? 0),
            'confirmed' => (int) ($groupedCounts['confirmed'] ?? 0),
            'completed' => (int) ($groupedCounts['completed'] ?? 0),
            'cancelled' => (int) ($groupedCounts['cancelled'] ?? 0),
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
