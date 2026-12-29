<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Gallery extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'title',
        'image',
        'caption',
    ];

    /**
     * Relasi: foto galeri dapat terhubung ke satu kategori.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * URL gambar galeri yang aman dengan fallback default.
     */
    public function getImageUrlAttribute(): string
    {
        if ($this->image && Storage::disk('public')->exists($this->image)) {
            return asset('storage/' . $this->image);
        }

        return asset('images/hero-studio.jpg');
    }

    /**
     * Posisi fokus vertikal gambar agar wajah/produk utama tidak terpotong pada kartu 4:3.
     */
    public function getFocalPositionAttribute(): string
    {
        $filename = basename((string) $this->image);

        return match ($filename) {
            'galeri-prewed-1.jpg' => 'center 35%',
            'galeri-prewed-2.jpg' => 'center 52%',
            'galeri-wisuda-1.jpg' => 'center 78%',
            'galeri-wisuda-2.jpg' => 'center 35%',
            'galeri-keluarga-1.jpg' => 'center 28%',
            'galeri-keluarga-2.jpg' => 'center 32%',
            'galeri-produk-1.jpg' => 'center 55%',
            'galeri-produk-2.jpg' => 'center 70%',
            default => 'center 25%',
        };
    }
}
