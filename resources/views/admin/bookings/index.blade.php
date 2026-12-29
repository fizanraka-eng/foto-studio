@extends('layouts.admin')

@section('title', 'Manajemen Booking')
@section('page_title', 'Manajemen Booking')
@section('page_subtitle', 'Moderasi seluruh reservasi masuk: konfirmasi, selesaikan, batalkan, atau hapus data.')

@section('content')
<!-- Filter Status Tab -->
<div class="d-flex flex-wrap gap-2 mb-3">
    @php
        $tabs = [
            'semua' => 'Semua',
            'pending' => 'Menunggu',
            'confirmed' => 'Terkonfirmasi',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
        ];
    @endphp
    @foreach ($tabs as $key => $label)
        <a
            href="{{ route('admin.bookings.index', array_filter(['status' => $key === 'semua' ? null : $key, 'q' => $search])) }}"
            class="filter-pill {{ $status === $key ? 'active' : '' }}"
        >
            {{ $label }} <span class="opacity-75 ms-1">({{ $statusCounts[$key] ?? 0 }})</span>
        </a>
    @endforeach
</div>

<div class="studio-card-static overflow-hidden">
    <div class="p-3 p-md-4 border-bottom d-flex flex-column flex-md-row gap-3 justify-content-between align-items-md-center">
        <form action="{{ route('admin.bookings.index') }}" method="GET" class="d-flex gap-2 flex-grow-1" style="max-width: 460px;">
            @if ($status !== 'semua')
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            <input type="search" name="q" value="{{ $search }}" class="form-control form-control-sm" placeholder="Cari kode booking, nama customer, atau paket...">
            <button type="submit" class="btn btn-studio btn-sm">Cari</button>
            @if ($search !== '' || $status !== 'semua')
                <a href="{{ route('admin.bookings.index') }}" class="btn btn-link btn-sm text-muted-warm">Reset</a>
            @endif
        </form>
        <div class="small text-muted-warm">Menampilkan {{ $bookings->total() }} reservasi</div>
    </div>

    <div class="table-responsive">
        <table class="table table-studio">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Customer</th>
                    <th>Paket</th>
                    <th>Jadwal</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th class="text-end">Aksi Cepat</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bookings as $booking)
                    <tr>
                        <td>
                            <a href="{{ route('bookings.show', $booking) }}" class="font-monospace fw-semibold small text-decoration-none">
                                {{ $booking->booking_code }}
                            </a>
                            <div class="small text-muted-warm">{{ $booking->created_at->translatedFormat('d M Y') }}</div>
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $booking->user->name ?? '-' }}</div>
                            <div class="small text-muted-warm">{{ $booking->user->phone ?? ($booking->user->email ?? '') }}</div>
                        </td>
                        <td>
                            <div>{{ $booking->package->name ?? '-' }}</div>
                            <div class="small text-muted-warm">{{ $booking->package->category->name ?? '' }}</div>
                        </td>
                        <td class="text-nowrap">
                            <div>{{ $booking->booking_date->translatedFormat('d F Y') }}</div>
                            <div class="small text-muted-warm">{{ $booking->formatted_time }} WIB</div>
                        </td>
                        <td class="fw-semibold text-nowrap">{{ $booking->formatted_total_price }}</td>
                        <td>
                            <span class="badge-status {{ $booking->status_badge_class }}">
                                <i class="bi {{ $booking->status_icon }}"></i> {{ $booking->status_label }}
                            </span>
                        </td>
                        <td class="text-end text-nowrap">
                            <div class="d-inline-flex gap-1 align-items-center">
                                @if ($booking->status === 'pending')
                                    <form action="{{ route('admin.bookings.status', $booking) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="confirmed">
                                        <button type="submit" class="btn btn-sm btn-outline-primary" title="Konfirmasi jadwal">
                                            <i class="bi bi-check2"></i> Konfirmasi
                                        </button>
                                    </form>
                                @endif

                                @if (in_array($booking->status, ['pending', 'confirmed'], true))
                                    <form action="{{ route('admin.bookings.status', $booking) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="completed">
                                        <button type="submit" class="btn btn-sm btn-outline-success" title="Tandai selesai">
                                            <i class="bi bi-award"></i> Selesaikan
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.bookings.status', $booking) }}" method="POST" class="d-inline" data-confirm="Batalkan reservasi {{ $booking->booking_code }}?">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="cancelled">
                                        <button type="submit" class="btn btn-sm btn-outline-warning" title="Batalkan booking">
                                            Batalkan
                                        </button>
                                    </form>
                                @endif

                                <form action="{{ route('admin.bookings.destroy', $booking) }}" method="POST" class="d-inline" data-confirm="Hapus permanen data booking {{ $booking->booking_code }}? Tindakan ini tidak dapat dibatalkan.">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Hapus booking" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted-warm">
                            Tidak ada data booking yang sesuai dengan filter saat ini.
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
@endsection
