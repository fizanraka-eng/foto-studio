@extends('layouts.app')

@section('title', 'Riwayat Booking Saya')

@section('content')
<section class="page-header-editorial">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3">
        <div>
            <span class="eyebrow">Area Customer</span>
            <h1>Riwayat Booking Saya</h1>
            <p class="text-muted-warm mb-0">Pantau status reservasi, cetak bukti pemesanan, atau bagikan ulasan setelah sesi selesai.</p>
        </div>
        <a href="{{ route('bookings.create') }}" class="btn btn-studio">
            <i class="bi bi-plus-lg me-1"></i> Pesan Sesi Baru
        </a>
    </div>
</section>

<section class="section-py-sm">
    <div class="container">
        <div class="studio-card-static overflow-hidden">
            <div class="table-responsive">
                <table class="table table-studio">
                    <thead>
                        <tr>
                            <th>Kode Booking</th>
                            <th>Paket Foto</th>
                            <th>Jadwal Sesi</th>
                            <th>Total Harga</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($bookings as $booking)
                            <tr>
                                <td>
                                    <a href="{{ route('bookings.show', $booking) }}" class="fw-semibold text-decoration-none font-monospace">
                                        {{ $booking->booking_code }}
                                    </a>
                                    <div class="small text-muted-warm">
                                        Dipesan {{ $booking->created_at->translatedFormat('d M Y') }}
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $booking->package->name ?? '-' }}</div>
                                    <div class="small text-muted-warm">{{ $booking->package->category->name ?? '' }}</div>
                                </td>
                                <td class="text-nowrap">
                                    <div>{{ $booking->booking_date->translatedFormat('d F Y') }}</div>
                                    <div class="small text-muted-warm"><i class="bi bi-clock me-1"></i> {{ $booking->formatted_time }} WIB</div>
                                </td>
                                <td class="fw-semibold text-nowrap">{{ $booking->formatted_total_price }}</td>
                                <td>
                                    <span class="badge-status {{ $booking->status_badge_class }}">
                                        <i class="bi {{ $booking->status_icon }}"></i>
                                        {{ $booking->status_label }}
                                    </span>
                                </td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('bookings.show', $booking) }}" class="btn btn-outline-studio btn-sm me-1">
                                        <i class="bi bi-receipt"></i> Detail
                                    </a>

                                    @if ($booking->canBeCancelled())
                                        <form action="{{ route('bookings.cancel', $booking) }}" method="POST" class="d-inline" data-confirm="Apakah Anda yakin ingin membatalkan reservasi {{ $booking->booking_code }}?">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                                Batalkan
                                            </button>
                                        </form>
                                    @elseif ($booking->status === 'completed' && Route::has('reviews.store') && ! $booking->review)
                                        <a href="{{ route('bookings.show', $booking) }}#ulasan" class="btn btn-gold btn-sm">
                                            <i class="bi bi-star"></i> Ulas
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <i class="bi bi-calendar2-x fs-1 text-gold d-block mb-2"></i>
                                    <div class="fw-semibold mb-1">Belum Ada Reservasi</div>
                                    <p class="small text-muted-warm mb-3">Anda belum pernah memesan sesi foto di Lumière Foto Studio.</p>
                                    <a href="{{ route('bookings.create') }}" class="btn btn-studio btn-sm">Pesan Sesi Pertama</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($bookings->hasPages())
                <div class="p-3 border-top d-flex justify-content-end">
                    {{ $bookings->links() }}
                </div>
            @endif
        </div>
    </div>
</section>
@endsection
