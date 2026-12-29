@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard Analitik')
@section('page_subtitle', 'Ringkasan performa reservasi, pendapatan, dan aktivitas studio 6 bulan terakhir.')

@section('content')
<!-- 4 Kartu KPI -->
<div class="row g-3 g-md-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="kpi-card">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div class="small text-muted-warm fw-semibold text-uppercase" style="letter-spacing: 0.06em;">Total Booking</div>
                <span class="kpi-icon"><i class="bi bi-calendar2-check"></i></span>
            </div>
            <div class="kpi-value">{{ number_format($totalBookings, 0, ',', '.') }}</div>
            <div class="small text-muted-warm mt-2">Seluruh riwayat reservasi</div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="kpi-card">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div class="small text-muted-warm fw-semibold text-uppercase" style="letter-spacing: 0.06em;">Menunggu Konfirmasi</div>
                <span class="kpi-icon"><i class="bi bi-hourglass-split"></i></span>
            </div>
            <div class="kpi-value">{{ number_format($pendingBookings, 0, ',', '.') }}</div>
            <div class="small mt-2">
                <a href="{{ route('admin.bookings.index', ['status' => 'pending']) }}" class="text-gold text-decoration-none fw-semibold">
                    Tinjau sekarang <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="kpi-card">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div class="small text-muted-warm fw-semibold text-uppercase" style="letter-spacing: 0.06em;">Total Pendapatan</div>
                <span class="kpi-icon"><i class="bi bi-wallet2"></i></span>
            </div>
            <div class="kpi-value" style="font-size: 1.55rem;">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
            <div class="small text-muted-warm mt-2">Status terkonfirmasi & selesai</div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="kpi-card">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div class="small text-muted-warm fw-semibold text-uppercase" style="letter-spacing: 0.06em;">Paket Aktif</div>
                <span class="kpi-icon"><i class="bi bi-camera"></i></span>
            </div>
            <div class="kpi-value">{{ number_format($activePackages, 0, ',', '.') }}</div>
            <div class="small text-muted-warm mt-2">
                Rating rata-rata: <strong class="text-dark">{{ number_format($averageRating, 1) }}/5</strong>
            </div>
        </div>
    </div>
</div>

<!-- Grafik Analitik Chart.js -->
<div class="studio-card-static p-3 p-md-4 mb-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
        <div>
            <h2 class="h5 font-serif mb-0">Tren Booking & Pendapatan (6 Bulan Terakhir)</h2>
            <div class="small text-muted-warm">Perbandingan volume reservasi dengan total pendapatan terkonfirmasi/selesai.</div>
        </div>
        <span class="badge bg-light text-dark border fw-normal">Diperbarui otomatis</span>
    </div>
    <div style="position: relative; height: 320px;">
        <canvas id="studioAnalyticsChart"></canvas>
    </div>
</div>

<!-- 5 Booking Terbaru -->
<div class="studio-card-static overflow-hidden">
    <div class="p-3 p-md-4 border-bottom d-flex justify-content-between align-items-center">
        <div>
            <h2 class="h5 font-serif mb-0">5 Booking Terbaru</h2>
            <div class="small text-muted-warm">Reservasi terakhir yang masuk ke sistem.</div>
        </div>
        <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline-studio btn-sm">
            Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-studio">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Customer</th>
                    <th>Paket</th>
                    <th>Jadwal Sesi</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($latestBookings as $booking)
                    <tr>
                        <td class="font-monospace fw-semibold small">{{ $booking->booking_code }}</td>
                        <td>
                            <div class="fw-semibold">{{ $booking->user->name ?? '-' }}</div>
                            <div class="small text-muted-warm">{{ $booking->user->email ?? '' }}</div>
                        </td>
                        <td>{{ $booking->package->name ?? '-' }}</td>
                        <td class="text-nowrap">
                            <div>{{ $booking->booking_date->translatedFormat('d M Y') }}</div>
                            <div class="small text-muted-warm">{{ $booking->formatted_time }} WIB</div>
                        </td>
                        <td class="fw-semibold text-nowrap">{{ $booking->formatted_total_price }}</td>
                        <td>
                            <span class="badge-status {{ $booking->status_badge_class }}">
                                <i class="bi {{ $booking->status_icon }}"></i> {{ $booking->status_label }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted-warm">Belum ada data booking.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<!-- Chart.js 4.4 via CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const canvas = document.getElementById('studioAnalyticsChart');
    if (!canvas || typeof Chart === 'undefined') return;

    const labels = @json($chartLabels);
    const bookingCounts = @json($chartBookingCounts);
    const revenues = @json($chartRevenues);

    new Chart(canvas, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Pendapatan (Rp)',
                    data: revenues,
                    type: 'line',
                    yAxisID: 'yRevenue',
                    borderColor: '#a88246',
                    backgroundColor: 'rgba(168, 130, 70, 0.14)',
                    borderWidth: 2.5,
                    pointBackgroundColor: '#a88246',
                    pointRadius: 4,
                    tension: 0.35,
                    fill: true,
                    order: 1,
                },
                {
                    label: 'Jumlah Booking',
                    data: bookingCounts,
                    yAxisID: 'yCount',
                    backgroundColor: '#2a2723',
                    hoverBackgroundColor: '#454039',
                    borderRadius: 4,
                    barPercentage: 0.52,
                    order: 2,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'index',
                intersect: false,
            },
            plugins: {
                legend: {
                    position: 'top',
                    align: 'end',
                    labels: {
                        usePointStyle: true,
                        boxWidth: 8,
                        font: { family: "'Plus Jakarta Sans', sans-serif", size: 12 },
                    },
                },
                tooltip: {
                    backgroundColor: '#1e1c19',
                    padding: 12,
                    callbacks: {
                        label: (ctx) => {
                            if (ctx.dataset.yAxisID === 'yRevenue') {
                                return ' Pendapatan: Rp ' + Number(ctx.parsed.y || 0).toLocaleString('id-ID');
                            }
                            return ' Jumlah Booking: ' + ctx.parsed.y + ' sesi';
                        },
                    },
                },
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { font: { family: "'Plus Jakarta Sans', sans-serif", size: 12 } },
                },
                yCount: {
                    type: 'linear',
                    position: 'left',
                    beginAtZero: true,
                    ticks: { precision: 0, stepSize: 1 },
                    title: { display: true, text: 'Jumlah Sesi', font: { size: 11 } },
                    grid: { color: '#efe9df' },
                },
                yRevenue: {
                    type: 'linear',
                    position: 'right',
                    beginAtZero: true,
                    grid: { drawOnChartArea: false },
                    title: { display: true, text: 'Pendapatan (Rp)', font: { size: 11 } },
                    ticks: {
                        callback: (val) => {
                            if (val >= 1000000) return 'Rp ' + (val / 1000000).toFixed(1) + ' jt';
                            if (val >= 1000) return 'Rp ' + (val / 1000).toFixed(0) + ' rb';
                            return 'Rp ' + val;
                        },
                    },
                },
            },
        },
    });
});
</script>
@endpush
