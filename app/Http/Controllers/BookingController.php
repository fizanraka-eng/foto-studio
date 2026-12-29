<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Package;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookingController extends Controller
{
    /**
     * Tampilkan riwayat booking milik customer yang sedang login.
     */
    public function index(Request $request): View
    {
        $withRelations = ['package.category'];
        if (Schema::hasTable('reviews') && method_exists(Booking::class, 'review')) {
            $withRelations[] = 'review';
        }

        $bookings = Booking::with($withRelations)
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('bookings.index', compact('bookings'));
    }

    /**
     * Tampilkan form pembuatan reservasi sesi foto.
     */
    public function create(Request $request): View
    {
        $packages = Package::with('category')
            ->where('is_active', true)
            ->orderBy('price')
            ->get();

        $selectedPackageId = old('package_id', $request->query('package_id'));
        $selectedDate = (string) old('booking_date', Carbon::today('Asia/Jakarta')->toDateString());
        $bookedSlots = Booking::bookedSlotsForDate($selectedDate);
        $timeSlots = Booking::TIME_SLOTS;

        return view('bookings.create', compact(
            'packages',
            'selectedPackageId',
            'selectedDate',
            'bookedSlots',
            'timeSlots',
        ));
    }

    /**
     * Endpoint JSON untuk mengecek slot jam yang sudah terisi pada tanggal pilihan.
     */
    public function availableSlots(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'date' => ['required', 'date_format:Y-m-d'],
        ], [
            'date.required' => 'Parameter tanggal wajib diisi.',
            'date.date_format' => 'Format tanggal harus YYYY-MM-DD.',
        ]);

        return response()->json([
            'date' => $validated['date'],
            'booked_slots' => Booking::bookedSlotsForDate($validated['date']),
        ]);
    }

    /**
     * Simpan reservasi booking baru dengan validasi anti-bentrok di backend.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'package_id' => [
                'required',
                Rule::exists('packages', 'id')->where(fn ($q) => $q->where('is_active', true)),
            ],
            'booking_date' => ['required', 'date', 'after_or_equal:today'],
            'booking_time' => ['required', Rule::in(Booking::TIME_SLOTS)],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'package_id.required' => 'Silakan pilih paket foto terlebih dahulu.',
            'package_id.exists' => 'Paket foto yang dipilih tidak tersedia atau sudah tidak aktif.',
            'booking_date.required' => 'Tanggal sesi foto wajib dipilih.',
            'booking_date.date' => 'Format tanggal tidak valid.',
            'booking_date.after_or_equal' => 'Tanggal sesi foto tidak boleh berada di masa lalu.',
            'booking_time.required' => 'Silakan pilih slot jam pemotretan.',
            'booking_time.in' => 'Slot jam yang dipilih tidak tersedia dalam jadwal studio.',
            'notes.max' => 'Catatan tambahan maksimal 1000 karakter.',
        ]);

        $date = Carbon::parse($validated['booking_date'])->toDateString();
        $timeShort = $validated['booking_time'];
        $timeFull = $timeShort . ':00';

        // Validasi anti-bentrok jadwal dan kalkulasi harga di sisi server dalam transaksi
        $result = DB::transaction(function () use ($request, $validated, $date, $timeShort, $timeFull) {
            $hasConflict = Booking::whereDate('booking_date', $date)
                ->whereIn('booking_time', [$timeShort, $timeFull])
                ->whereIn('status', ['pending', 'confirmed'])
                ->lockForUpdate()
                ->exists();

            if ($hasConflict) {
                return null;
            }

            $package = Package::where('id', $validated['package_id'])
                ->where('is_active', true)
                ->firstOrFail();

            return Booking::create([
                'booking_code' => Booking::generateUniqueCode($date),
                'user_id' => $request->user()->id,
                'package_id' => $package->id,
                'booking_date' => $date,
                'booking_time' => $timeFull,
                'notes' => $validated['notes'] ?? null,
                // Harga selalu diambil langsung dari database, bukan dari input client
                'total_price' => $package->price,
                'status' => 'pending',
            ]);
        });

        if (! $result) {
            return back()
                ->withInput()
                ->withErrors([
                    'booking_time' => 'Maaf, jadwal tanggal ' . Carbon::parse($date)->translatedFormat('d F Y') . ' pukul ' . $timeShort . ' WIB sudah dipesan oleh pelanggan lain. Silakan pilih slot jam atau tanggal berbeda.',
                ]);
        }

        return redirect()
            ->route('bookings.show', $result)
            ->with('success', 'Reservasi berhasil dibuat dengan kode ' . $result->booking_code . '. Tim kami akan segera mengonfirmasi jadwal Anda.');
    }

    /**
     * Tampilkan detail booking & struk cetak (proteksi anti-IDOR).
     */
    public function show(Request $request, Booking $booking): View
    {
        $user = $request->user();

        if ($booking->user_id !== $user->id && ! $user->isAdmin()) {
            abort(403, 'Anda tidak berhak melihat detail reservasi milik pengguna lain.');
        }

        $withRelations = ['package.category', 'user'];
        if (Schema::hasTable('reviews') && method_exists(Booking::class, 'review')) {
            $withRelations[] = 'review';
        }
        $booking->load($withRelations);

        return view('bookings.show', compact('booking'));
    }

    /**
     * Batalkan booking milik sendiri jika masih berstatus pending.
     */
    public function cancel(Request $request, Booking $booking): RedirectResponse
    {
        if ($booking->user_id !== $request->user()->id) {
            abort(403, 'Anda tidak berhak membatalkan reservasi milik pengguna lain.');
        }

        if (! $booking->canBeCancelled()) {
            return back()->with('error', 'Reservasi ini tidak dapat dibatalkan karena statusnya sudah "' . $booking->status_label . '".');
        }

        $booking->update(['status' => 'cancelled']);

        return redirect()
            ->route('bookings.index')
            ->with('success', 'Reservasi ' . $booking->booking_code . ' telah berhasil dibatalkan.');
    }
}
