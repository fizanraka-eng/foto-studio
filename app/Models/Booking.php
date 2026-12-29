<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Booking extends Model
{
    use HasFactory;

    public const TIME_SLOTS = [
        '09:00',
        '11:00',
        '13:00',
        '15:00',
        '17:00',
        '19:00',
    ];

    public const STATUS_LABELS = [
        'pending' => 'Menunggu Konfirmasi',
        'confirmed' => 'Terkonfirmasi',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];

    public const STATUS_BADGES = [
        'pending' => 'badge-pending',
        'confirmed' => 'badge-confirmed',
        'completed' => 'badge-completed',
        'cancelled' => 'badge-cancelled',
    ];

    public const STATUS_ICONS = [
        'pending' => 'bi-hourglass-split',
        'confirmed' => 'bi-check2-circle',
        'completed' => 'bi-award',
        'cancelled' => 'bi-x-circle',
    ];

    protected $fillable = [
        'booking_code',
        'user_id',
        'package_id',
        'booking_date',
        'booking_time',
        'notes',
        'total_price',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'booking_date' => 'date',
            'total_price' => 'integer',
        ];
    }

    /**
     * Relasi: booking dimiliki oleh satu user (customer).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi: booking memilih satu paket foto.
     */
    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    /**
     * Relasi: satu booking memiliki maksimal satu ulasan.
     */
    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }

    /**
     * Generate kode booking unik dengan format FS-YYYYMMDD-XXXX.
     */
    public static function generateUniqueCode(string $date): string
    {
        $datePart = Carbon::parse($date)->format('Ymd');

        do {
            $suffix = strtoupper(Str::random(4));
            $code = "FS-{$datePart}-{$suffix}";
        } while (self::where('booking_code', $code)->exists());

        return $code;
    }

    /**
     * Ambil daftar slot jam (format H:i) yang sudah terisi pada tanggal tertentu.
     *
     * @return array<int, string>
     */
    public static function bookedSlotsForDate(string $date): array
    {
        return self::whereDate('booking_date', $date)
            ->whereIn('status', ['pending', 'confirmed'])
            ->pluck('booking_time')
            ->map(fn (string $time) => substr($time, 0, 5))
            ->unique()
            ->values()
            ->all();
    }

    /**
     * Cek apakah booking masih dapat dibatalkan oleh customer.
     */
    public function canBeCancelled(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Total harga berformat Rupiah.
     */
    public function getFormattedTotalPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->total_price, 0, ',', '.');
    }

    /**
     * Jam sesi berformat HH:MM.
     */
    public function getFormattedTimeAttribute(): string
    {
        return substr((string) $this->booking_time, 0, 5);
    }

    /**
     * Label status berbahasa Indonesia.
     */
    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? ucfirst($this->status);
    }

    /**
     * Class badge CSS untuk status booking.
     */
    public function getStatusBadgeClassAttribute(): string
    {
        return self::STATUS_BADGES[$this->status] ?? 'badge-pending';
    }

    /**
     * Class icon Bootstrap Icons untuk status booking.
     */
    public function getStatusIconAttribute(): string
    {
        return self::STATUS_ICONS[$this->status] ?? 'bi-dot';
    }
}
