@extends('layouts.app')

@section('title', 'Pesan Sesi Foto')

@section('content')
<section class="page-header-editorial">
    <div class="container">
        <span class="eyebrow">Reservasi Online</span>
        <h1>Pesan Sesi Pemotretan</h1>
        <p class="text-muted-warm mb-0" style="max-width: 600px;">
            Pilih paket foto, tanggal, dan jam sesi studio. Sistem kami secara otomatis memastikan jadwal bebas bentrok.
        </p>
    </div>
</section>

<section class="section-py-sm">
    <div class="container">
        @if ($errors->any())
            @include('partials.alerts')
        @endif

        @if ($packages->isEmpty())
            <div class="studio-card-static p-5 text-center">
                <i class="bi bi-camera fs-1 text-gold mb-2 d-block"></i>
                <h2 class="h4 mb-2">Belum Ada Paket Tersedia</h2>
                <p class="text-muted-warm small mb-0">Maaf, saat ini belum ada paket aktif yang dapat dipesan.</p>
            </div>
        @else
            <form action="{{ route('bookings.store') }}" method="POST" id="bookingForm">
                @csrf
                <div class="row g-4 align-items-start">
                    <div class="col-lg-7">
                        <div class="studio-card-static p-4 p-md-5">
                            <h2 class="h4 mb-4 pb-3 border-bottom">Detail Reservasi</h2>

                            <div class="mb-4">
                                <label for="package_id" class="form-label">Pilih Paket Foto <span class="text-danger">*</span></label>
                                <select
                                    id="package_id"
                                    name="package_id"
                                    class="form-select @error('package_id') is-invalid @enderror"
                                    required
                                >
                                    <option value="">-- Pilih Paket Fotografi --</option>
                                    @foreach ($packages as $package)
                                        <option
                                            value="{{ $package->id }}"
                                            data-name="{{ $package->name }}"
                                            data-category="{{ $package->category->name ?? 'Studio' }}"
                                            data-price="{{ $package->price }}"
                                            data-duration="{{ $package->duration_minutes }}"
                                            data-photos="{{ $package->included_photos }}"
                                            data-image="{{ $package->image_url }}"
                                            {{ (string) $selectedPackageId === (string) $package->id ? 'selected' : '' }}
                                        >
                                            {{ $package->name }} — {{ $package->formatted_price }} ({{ $package->duration_minutes }} mnt)
                                        </option>
                                    @endforeach
                                </select>
                                @error('package_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="booking_date" class="form-label">Tanggal Pemotretan <span class="text-danger">*</span></label>
                                <input
                                    type="date"
                                    id="booking_date"
                                    name="booking_date"
                                    min="{{ \Carbon\Carbon::today('Asia/Jakarta')->toDateString() }}"
                                    value="{{ $selectedDate }}"
                                    class="form-control @error('booking_date') is-invalid @enderror"
                                    required
                                >
                                <div class="form-text">Studio beroperasi setiap hari pukul 09.00 – 20.00 WIB.</div>
                                @error('booking_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <label class="form-label mb-0">Pilih Slot Jam Studio <span class="text-danger">*</span></label>
                                    <span id="slotStatusHint" class="small text-muted-warm">Slot tercoret berarti sudah terisi</span>
                                </div>
                                <div class="slot-radio-grid" id="slotGrid">
                                    @foreach ($timeSlots as $slot)
                                        @php
                                            $isBooked = in_array($slot, $bookedSlots, true);
                                            $slotId = 'slot_' . str_replace(':', '', $slot);
                                        @endphp
                                        <div>
                                            <input
                                                type="radio"
                                                name="booking_time"
                                                id="{{ $slotId }}"
                                                value="{{ $slot }}"
                                                class="slot-radio-input"
                                                {{ old('booking_time') === $slot && ! $isBooked ? 'checked' : '' }}
                                                {{ $isBooked ? 'disabled' : '' }}
                                                required
                                            >
                                            <label for="{{ $slotId }}" class="slot-radio-label" data-slot-label="{{ $slot }}">
                                                <i class="bi bi-clock"></i> {{ $slot }} WIB
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                                @error('booking_time')
                                    <div class="text-danger small mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="notes" class="form-label">Catatan Tambahan <span class="text-muted-warm fw-normal">(opsional)</span></label>
                                <textarea
                                    id="notes"
                                    name="notes"
                                    rows="4"
                                    class="form-control @error('notes') is-invalid @enderror"
                                    placeholder="Tuliskan preferensi warna backdrop, jumlah orang, konsep pakaian, atau permintaan khusus lainnya..."
                                >{{ old('notes') }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-studio btn-lg w-100">
                                <i class="bi bi-check2-circle me-2"></i> Konfirmasi Reservasi
                            </button>
                            <p class="small text-muted-warm text-center mt-3 mb-0">
                                <i class="bi bi-shield-check text-gold me-1"></i>
                                Total biaya dihitung secara aman oleh sistem berdasarkan tarif resmi paket.
                            </p>
                        </div>
                    </div>

                    <!-- Ringkasan Paket Real-Time -->
                    <div class="col-lg-5">
                        <div class="booking-summary-card">
                            <span class="eyebrow">Ringkasan Pesanan</span>

                            <div id="summaryPlaceholder" class="py-4 text-center text-muted-warm">
                                <i class="bi bi-camera fs-1 text-gold d-block mb-2"></i>
                                <p class="small mb-0">Pilih paket fotografi di samping untuk melihat estimasi biaya, durasi sesi, dan jumlah foto edit secara otomatis.</p>
                            </div>

                            <div id="summaryContent" class="d-none">
                                <div class="rounded overflow-hidden border ratio ratio-4x3 mb-3 bg-white">
                                    <img id="summaryImage" src="" alt="Preview paket" class="w-100 h-100 object-fit-cover">
                                </div>
                                <div id="summaryCategory" class="small text-uppercase text-gold fw-semibold" style="letter-spacing: 0.12em;"></div>
                                <h3 id="summaryName" class="h4 mb-3"></h3>

                                <div class="d-flex flex-column gap-2 small pb-3 mb-3 border-bottom">
                                    <div class="d-flex justify-content-between">
                                        <span class="text-muted-warm">Durasi Sesi</span>
                                        <span class="fw-semibold" id="summaryDuration">-</span>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <span class="text-muted-warm">Jumlah Foto Edit</span>
                                        <span class="fw-semibold" id="summaryPhotos">-</span>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <span class="text-muted-warm">Tanggal Sesi</span>
                                        <span class="fw-semibold" id="summaryDate">-</span>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <span class="text-muted-warm">Jam Sesi</span>
                                        <span class="fw-semibold" id="summaryTime">Belum dipilih</span>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between align-items-baseline">
                                    <span class="text-muted-warm small">Estimasi Total</span>
                                    <span class="font-serif h3 mb-0 fw-semibold" id="summaryPrice">Rp 0</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        @endif
    </div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const packageSelect = document.getElementById('package_id');
    const dateInput = document.getElementById('booking_date');
    const slotInputs = document.querySelectorAll('input[name="booking_time"]');
    const slotHint = document.getElementById('slotStatusHint');

    const summaryPlaceholder = document.getElementById('summaryPlaceholder');
    const summaryContent = document.getElementById('summaryContent');
    const summaryImage = document.getElementById('summaryImage');
    const summaryCategory = document.getElementById('summaryCategory');
    const summaryName = document.getElementById('summaryName');
    const summaryDuration = document.getElementById('summaryDuration');
    const summaryPhotos = document.getElementById('summaryPhotos');
    const summaryDate = document.getElementById('summaryDate');
    const summaryTime = document.getElementById('summaryTime');
    const summaryPrice = document.getElementById('summaryPrice');

    const formatTanggalIndo = (isoDate) => {
        if (!isoDate) return '-';
        const parts = isoDate.split('-');
        if (parts.length !== 3) return isoDate;
        const d = new Date(Number(parts[0]), Number(parts[1]) - 1, Number(parts[2]));
        return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
    };

    const updateSummary = () => {
        if (!packageSelect) return;
        const opt = packageSelect.options[packageSelect.selectedIndex];
        if (!opt || !opt.value) {
            summaryPlaceholder.classList.remove('d-none');
            summaryContent.classList.add('d-none');
            return;
        }

        summaryPlaceholder.classList.add('d-none');
        summaryContent.classList.remove('d-none');
        summaryImage.src = opt.getAttribute('data-image') || '';
        summaryCategory.textContent = opt.getAttribute('data-category') || 'Studio';
        summaryName.textContent = opt.getAttribute('data-name') || '';
        summaryDuration.textContent = (opt.getAttribute('data-duration') || '-') + ' menit';
        summaryPhotos.textContent = (opt.getAttribute('data-photos') || '-') + ' foto HD';
        summaryDate.textContent = formatTanggalIndo(dateInput ? dateInput.value : '');
        summaryPrice.textContent = window.formatRupiah(opt.getAttribute('data-price') || 0);

        const checkedSlot = document.querySelector('input[name="booking_time"]:checked');
        summaryTime.textContent = checkedSlot ? checkedSlot.value + ' WIB' : 'Belum dipilih';
    };

    const refreshSlotsForDate = async (dateStr) => {
        if (!dateStr) return;
        if (slotHint) slotHint.textContent = 'Memeriksa ketersediaan jadwal...';
        try {
            const url = @json(route('bookings.slots')) + '?date=' + encodeURIComponent(dateStr);
            const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
            if (!res.ok) return;
            const data = await res.json();
            const booked = Array.isArray(data.booked_slots) ? data.booked_slots : [];

            slotInputs.forEach((input) => {
                const isTaken = booked.includes(input.value);
                input.disabled = isTaken;
                if (isTaken && input.checked) {
                    input.checked = false;
                }
            });

            if (slotHint) {
                slotHint.textContent = booked.length > 0
                    ? booked.length + ' slot sudah terisi pada tanggal ini'
                    : 'Semua slot tersedia pada tanggal ini';
            }
            updateSummary();
        } catch {
            if (slotHint) slotHint.textContent = 'Slot tercoret berarti sudah terisi';
        }
    };

    if (packageSelect) packageSelect.addEventListener('change', updateSummary);
    slotInputs.forEach((inp) => inp.addEventListener('change', updateSummary));
    if (dateInput) {
        dateInput.addEventListener('change', () => {
            updateSummary();
            refreshSlotsForDate(dateInput.value);
        });
    }

    updateSummary();
});
</script>
@endpush
