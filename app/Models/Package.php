<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Package extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'duration_minutes',
        'included_photos',
        'image',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'duration_minutes' => 'integer',
            'included_photos' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Relasi: paket foto dimiliki oleh satu kategori.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Relasi: paket foto dapat memiliki banyak booking.
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Format harga dalam mata uang Rupiah.
     */
    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    /**
     * URL gambar paket yang aman dengan fallback default.
     */
    public function getImageUrlAttribute(): string
    {
        if ($this->image && Storage::disk('public')->exists($this->image)) {
            return asset('storage/' . $this->image);
        }

        return asset('images/about-studio.jpg');
    }

    /**
     * Posisi fokus vertikal gambar agar wajah/produk utama tidak terpotong pada kartu 4:3.
     */
    public function getFocalPositionAttribute(): string
    {
        $filename = basename((string) $this->image);

        return match ($filename) {
            'prewedding-classic.jpg' => 'center 35%',
            'prewedding-royal.jpg' => 'center 52%',
            'wisuda-personal.jpg' => 'center 78%',
            'wisuda-keluarga.jpg' => 'center 35%',
            'keluarga-intimate.jpg' => 'center 28%',
            'produk-lookbook.jpg' => 'center 55%',
            default => 'center 25%',
        };
    }
}
