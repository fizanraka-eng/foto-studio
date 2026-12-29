@extends('layouts.admin')

@section('title', 'Ulasan Pelanggan')
@section('page_title', 'Ulasan Pelanggan')
@section('page_subtitle', 'Pantau testimoni yang masuk dari customer setelah sesi pemotretan selesai.')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-md-4 col-lg-3">
        <div class="kpi-card">
            <div class="small text-muted-warm fw-semibold text-uppercase mb-1" style="letter-spacing: 0.06em;">Total Ulasan</div>
            <div class="kpi-value">{{ $totalReviews }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-md-4 col-lg-3">
        <div class="kpi-card">
            <div class="small text-muted-warm fw-semibold text-uppercase mb-1" style="letter-spacing: 0.06em;">Rating Rata-Rata</div>
            <div class="kpi-value d-flex align-items-center gap-2">
                {{ number_format($averageRating, 1) }}
                <i class="bi bi-star-fill text-gold fs-5"></i>
            </div>
        </div>
    </div>
</div>

<div class="studio-card-static overflow-hidden">
    <div class="table-responsive">
        <table class="table table-studio">
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Paket / Kode</th>
                    <th>Rating</th>
                    <th>Komentar</th>
                    <th>Tanggal</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($reviews as $review)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $review->user->name ?? '-' }}</div>
                            <div class="small text-muted-warm">{{ $review->user->email ?? '' }}</div>
                        </td>
                        <td>
                            <div>{{ $review->booking->package->name ?? '-' }}</div>
                            <div class="small font-monospace text-muted-warm">{{ $review->booking->booking_code ?? '' }}</div>
                        </td>
                        <td class="text-nowrap">
                            <span class="star-display">
                                @for ($i = 1; $i <= 5; $i++)
                                    <i class="bi {{ $i <= $review->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                                @endfor
                            </span>
                            <span class="small text-muted-warm ms-1">({{ $review->rating }}/5)</span>
                        </td>
                        <td style="max-width: 340px;">{{ $review->comment }}</td>
                        <td class="small text-muted-warm text-nowrap">{{ $review->created_at->translatedFormat('d M Y') }}</td>
                        <td class="text-end">
                            <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST" class="d-inline" data-confirm="Hapus ulasan dari {{ $review->user->name ?? 'customer ini' }}?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted-warm">
                            Belum ada ulasan dari pelanggan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($reviews->hasPages())
        <div class="p-3 border-top d-flex justify-content-end">
            {{ $reviews->links() }}
        </div>
    @endif
</div>
@endsection
