<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Package;
use App\Models\Review;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Tampilkan dashboard analitik admin dengan 4 KPI, grafik 6 bulan Chart.js, dan 5 booking terbaru.
     */
    public function index(): View
    {
        $totalBookings = Booking::count();
        $pendingBookings = Booking::where('status', 'pending')->count();
        $totalRevenue = (int) Booking::whereIn('status', ['confirmed', 'completed'])->sum('total_price');
        $activePackages = Package::where('is_active', true)->count();
        $reviewStats = Review::selectRaw('COUNT(*) as total, AVG(rating) as avg_rating')->first();
        $averageRating = ($reviewStats && (int) $reviewStats->total > 0)
            ? round((float) $reviewStats->avg_rating, 1)
            : 0.0;

        // Bangun data grafik 6 bulan terakhir secara portabel (kompatibel MySQL & SQLite)
        $now = Carbon::now('Asia/Jakarta')->startOfMonth();
        $startRange = $now->copy()->subMonths(5);

        $recentWindowBookings = Booking::whereDate('booking_date', '>=', $startRange->toDateString())
            ->whereDate('booking_date', '<=', $now->copy()->endOfMonth()->toDateString())
            ->get();

        $chartLabels = [];
        $chartBookingCounts = [];
        $chartRevenues = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now('Asia/Jakarta')->startOfMonth()->subMonths($i);
            $monthKey = $month->format('Y-m');

            $monthBookings = $recentWindowBookings->filter(
                fn (Booking $b) => $b->booking_date->format('Y-m') === $monthKey
            );

            $chartLabels[] = $month->translatedFormat('M Y');
            $chartBookingCounts[] = $monthBookings->count();
            $chartRevenues[] = (int) $monthBookings
                ->whereIn('status', ['confirmed', 'completed'])
                ->sum('total_price');
        }

        $latestBookings = Booking::with(['user', 'package'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalBookings',
            'pendingBookings',
            'totalRevenue',
            'activePackages',
            'averageRating',
            'chartLabels',
            'chartBookingCounts',
            'chartRevenues',
            'latestBookings',
        ));
    }
}
