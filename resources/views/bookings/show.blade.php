@extends('layouts.app')

@section('title', 'Detail Booking ' . $booking->booking_code)

@section('content')
<section class="page-header-editorial py-4 no-print">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb small mb-1">
                    @if (auth()->user()?->isAdmin())
                        <li class="breadcrumb-item"><a href="{{ route('admin.bookings.index') }}" class="text-decoration-none text-muted-warm">Manajemen Booking</a></li>
                    @else
                        <li class="breadcrumb-item"><a href="{{ route('bookings.index') }}" class="text-decoration-none text-muted-warm">Booking Saya</a></li>
                    @endif
                    <li class="breadcrumb-item active text-dark" aria-current="page">{{ $booking->booking_code }}</li>
                </ol>
            </nav>
            <h1 class="h2 mb-0">Bukti & Detail Reservasi</h1>
        </div>
        <div class="d-flex gap-2">
            <button type="button" onclick="window.print()" class="btn btn-outline-studio btn-sm">
                <i class="bi bi-printer me-1"></i> Cetak Struk
            </button>
            @if ($booking->canBeCancelled() && $booking->user_id === auth()->id())
                <form action="{{ route('bookings.cancel', $booking) }}" method="POST" data-confirm="Batalkan reservasi {{ $booking->booking_code }}? Jadwal akan dibuka kembali untuk pelanggan lain.">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-outline-danger btn-sm">
                        <i class="bi bi-x-circle me-1"></i> Batalkan Pesanan
                    </button>
                </form>
            @endif
        </div>
    </div>
</section>

<section class="section-py-sm">
    <div class="container">
        <div class="receipt-card mb-4">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start gap-3 pb-4 mb-4 border-bottom">
                <div>
                    <div class="brand-mark mb-1">
                        <span>Lumière<span class="brand-mark-dot ms-1"></span></span>
                    </div>
                    <div class="small text-muted-warm">Jl. Dipati Ukur No. 48, Bandung &middot; +62 812-2345-6789</div>
                </div>
                <div class="text-sm-end">
                    <div class="small text-muted-warm text-uppercase" style="letter-spacing: 0.1em;">Kode Reservasi</div>
                    <div class="font-monospace fw-bold fs-5">{{ $booking->booking_code }}</div>
                    <div class="mt-2">
                        <span class="badge-status {{ $booking->status_badge_class }}">
                            <i class="bi {{ $booking->status_icon }}"></i> {{ $booking->status_label }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-md-6">
                    <div class="small text-uppercase text-muted-warm fw-semibold mb-2" style="letter-spacing: 0.08em;">Data Pemesan</div>
                    <div class="fw-semibold">{{ $booking->user->name ?? '-' }}</div>
                    <div class="small text-muted-warm">{{ $booking->user->email ?? '-' }}</div>
                    @if ($booking->user?->phone)
                        <div class="small text-muted-warm">{{ $booking->user->phone }}</div>
                    @endif
                </div>
                <div class="col-md-6">
                    <div class="small text-uppercase text-muted-warm fw-semibold mb-2" style="letter-spacing: 0.08em;">Jadwal Pemotretan</div>
                    <div class="fw-semibold">{{ $booking->booking_date->translatedFormat('l, d F Y') }}</div>
                    <div class="small text-muted-warm">Pukul {{ $booking->formatted_time }} WIB ({{ $booking->package->duration_minutes ?? '-' }} menit)</div>
                    <div class="small text-muted-warm">Dipesan pada {{ $booking->created_at->translatedFormat('d F Y, H:i') }} WIB</div>
                </div>
            </div>

            <div class="table-responsive mb-4">
                <table class="table table-bordered align-middle mb-0">
                    <thead class="table-light">
                        <tr class="small text-uppercase text-muted-warm">
                            <th>Layanan / Paket Foto</th>
                            <th class="text-center">Durasi</th>
                            <th class="text-center">Foto Edit</th>
                            <th class="text-end">Total Biaya</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $booking->package->name ?? '-' }}</div>
                                <div class="small text-muted-warm">{{ $booking->package->category->name ?? '' }}</div>
                            </td>
                            <td class="text-center">{{ $booking->package->duration_minutes ?? '-' }} mnt</td>
                            <td class="text-center">{{ $booking->package->included_photos ?? '-' }} foto</td>
                            <td class="text-end fw-semibold">{{ $booking->formatted_total_price }}</td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3" class="text-end">Total Pembayaran</th>
                            <th class="text-end font-serif fs-5">{{ $booking->formatted_total_price }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>

            @if ($booking->notes)
                <div class="p-3 bg-linen rounded border mb-4">
                    <div class="small fw-semibold text-uppercase text-muted-warm mb-1" style="letter-spacing: 0.06em;">Catatan Tambahan</div>
                    <div class="small">{{ $booking->notes }}</div>
                </div>
            @endif

            <div class="small text-muted-warm border-top pt-3 d-flex justify-content-between flex-wrap gap-2">
                <span>Harap hadir 15 menit sebelum sesi dimulai.</span>
                <span>Terima kasih telah mempercayakan momen Anda pada Lumière Foto Studio.</span>
            </div>
        </div>

        {{-- Seksi Ulasan (aktif penuh setelah Tahap 4) --}}
        @if ($booking->status === 'completed' && Route::has('reviews.store'))
            <div id="ulasan" class="receipt-card no-print">
                @if ($booking->review)
                    <span class="eyebrow">Ulasan Anda</span>
                    <h2 class="h4 mb-2">Terima kasih atas penilaian Anda!</h2>
                    <div class="star-display mb-2">
                        @for ($i = 1; $i <= 5; $i++)
                            <i class="bi {{ $i <= $booking->review->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                        @endfor
                        <span class="small text-muted-warm ms-1">({{ $booking->review->rating }}/5)</span>
                    </div>
                    <p class="mb-1" style="font-style: italic;">&ldquo;{{ $booking->review->comment }}&rdquo;</p>
                    <div class="small text-muted-warm">Dikirim pada {{ $booking->review->created_at->translatedFormat('d F Y') }}</div>
                @elseif ($booking->user_id === auth()->id())
                    <span class="eyebrow">Bagikan Pengalaman</span>
                    <h2 class="h4 mb-2">Beri Ulasan untuk Sesi Ini</h2>
                    <p class="small text-muted-warm mb-4">Ceritakan pengalaman pemotretan Anda agar membantu calon pelanggan lainnya.</p>

                    <form action="{{ route('reviews.store', $booking) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label d-block">Rating Bintang <span class="text-danger">*</span></label>
                            <div class="star-picker" role="radiogroup" aria-label="Pilih rating bintang">
                                @for ($star = 5; $star >= 1; $star--)
                                    <input type="radio" id="star{{ $star }}" name="rating" value="{{ $star }}" {{ (int) old('rating', 5) === $star ? 'checked' : '' }} required>
                                    <label for="star{{ $star }}" title="{{ $star }} bintang"><i class="bi bi-star-fill"></i></label>
                                @endfor
                            </div>
                            <span id="ratingText" class="small text-muted-warm ms-2 fw-semibold">Sangat Memuaskan (5/5)</span>
                            @error('rating')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="comment" class="form-label">Komentar Ulasan <span class="text-danger">*</span></label>
                            <textarea
                                id="comment"
                                name="comment"
                                rows="3"
                                class="form-control @error('comment') is-invalid @enderror"
                                placeholder="Bagikan kesan Anda mengenai pencahayaan, arahan fotografer, kenyamanan studio, atau hasil foto..."
                                required
                            >{{ old('comment') }}</textarea>
                            @error('comment')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-gold">
                            <i class="bi bi-send me-1"></i> Kirim Ulasan
                        </button>
                    </form>
                @endif
            </div>
        @endif
    </div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const ratingLabels = {
        1: 'Kurang Memuaskan (1/5)',
        2: 'Cukup (2/5)',
        3: 'Baik (3/5)',
        4: 'Memuaskan (4/5)',
        5: 'Sangat Memuaskan (5/5)',
    };
    const ratingText = document.getElementById('ratingText');
    document.querySelectorAll('input[name="rating"]').forEach((radio) => {
        radio.addEventListener('change', () => {
            if (ratingText) ratingText.textContent = ratingLabels[radio.value] || '';
        });
    });
});
</script>
@endpush
