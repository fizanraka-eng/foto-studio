<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Gallery;
use App\Models\Package;
use App\Models\Review;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed data realistis Lumière Foto Studio beserta gambar JPEG editorial offline (PHP GD).
     */
    public function run(): void
    {
        Storage::disk('public')->makeDirectory('packages');
        Storage::disk('public')->makeDirectory('galleries');

        // 1. Akun Demo (1 Admin + 2 Customer)
        $admin = User::firstOrNew(['email' => 'admin@fotostudio.test']);
        $admin->fill([
            'name' => 'Admin Lumière',
            'phone' => '0812-2000-0001',
            'password' => Hash::make('password'),
        ]);
        $admin->role = 'admin';
        $admin->email_verified_at = now();
        $admin->save();

        $customer1 = User::firstOrNew(['email' => 'customer@fotostudio.test']);
        $customer1->fill([
            'name' => 'Raka Pratama',
            'phone' => '0812-3456-7890',
            'password' => Hash::make('password'),
        ]);
        $customer1->role = 'customer';
        $customer1->email_verified_at = now();
        $customer1->save();

        $customer2 = User::firstOrNew(['email' => 'nadia@fotostudio.test']);
        $customer2->fill([
            'name' => 'Nadia Larasati',
            'phone' => '0813-9876-5432',
            'password' => Hash::make('password'),
        ]);
        $customer2->role = 'customer';
        $customer2->email_verified_at = now();
        $customer2->save();

        // 2. 4 Kategori Layanan
        $categoriesData = [
            [
                'name' => 'Prewedding',
                'description' => 'Konsep romantis editorial untuk pasangan di ruang studio berlangit-langit tinggi dengan tata cahaya hangat.',
            ],
            [
                'name' => 'Wisuda',
                'description' => 'Potret selebrasi kelulusan yang elegan, rapi, dan abadi bersama keluarga maupun sahabat terdekat.',
            ],
            [
                'name' => 'Keluarga',
                'description' => 'Mengabadikan kehangatan lintas generasi dalam suasana nyaman, akrab, dan natural.',
            ],
            [
                'name' => 'Produk & Komersial',
                'description' => 'Fotografi katalog brand, kuliner, skincare, dan fashion untuk memperkuat citra visual bisnis Anda.',
            ],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $slug = Str::slug($cat['name']);
            $categories[$slug] = Category::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $cat['name'],
                    'description' => $cat['description'],
                ]
            );
        }

        // 3. 6 Paket Foto dipetakan ke foto studio asli (dengan fallback GD aman)
        $packagesData = [
            [
                'category' => 'prewedding',
                'name' => 'Prewedding Classic Studio',
                'description' => "Sesi pemotretan intim untuk pasangan dengan 2 tema backdrop hangat dan tata cahaya sinematik. Sudah termasuk arahan pose profesional, ruang ganti privat, 25 foto hasil color grading editorial, dan cetak bingkai galeri minimalis siap pajang.",
                'price' => 1450000,
                'duration_minutes' => 120,
                'included_photos' => 25,
                'source_asset' => 'prewed-1.jpg',
                'image_file' => 'packages/prewedding-classic.jpg',
                'palette' => [[42, 36, 31], [110, 92, 74], [202, 169, 114]],
                'tag' => 'PREWEDDING',
            ],
            [
                'category' => 'prewedding',
                'name' => 'Prewedding Royal Editorial',
                'description' => "Pengalaman prewedding eksklusif half-day bernuansa outdoor alami maupun indoor editorial. Termasuk konsultasi busana, makeup touch-up, 40 foto retouching fine art, album linen hardcover, serta seluruh file pilihan resolusi tinggi.",
                'price' => 2450000,
                'duration_minutes' => 180,
                'included_photos' => 40,
                'source_asset' => 'prewed-2.jpg',
                'image_file' => 'packages/prewedding-royal.jpg',
                'palette' => [[58, 46, 37], [142, 114, 86], [218, 189, 138]],
                'tag' => 'PREWEDDING',
            ],
            [
                'category' => 'wisuda',
                'name' => 'Wisuda Personal Signature',
                'description' => "Abadikan pencapaian akademik Anda dengan potret kelulusan tajam, hangat, dan penuh ekspresi. Cocok untuk individu maupun bersama keluarga inti di studio atau area taman kampus, termasuk 12 foto hasil editing halus.",
                'price' => 350000,
                'duration_minutes' => 45,
                'included_photos' => 12,
                'source_asset' => 'wisuda-1.jpg',
                'image_file' => 'packages/wisuda-personal.jpg',
                'palette' => [[34, 42, 52], [78, 92, 108], [198, 168, 118]],
                'tag' => 'WISUDA',
            ],
            [
                'category' => 'wisuda',
                'name' => 'Wisuda Keluarga & Sahabat',
                'description' => "Sesi perayaan kelulusan hangat untuk maksimal 6 orang (keluarga besar atau grup sahabat). Dilengkapi arahan komposisi grup maupun personal, nuansa klasik elegan, serta 20 foto resolusi tinggi siap cetak.",
                'price' => 650000,
                'duration_minutes' => 60,
                'included_photos' => 20,
                'source_asset' => 'wisuda-2.jpg',
                'image_file' => 'packages/wisuda-keluarga.jpg',
                'palette' => [[54, 44, 40], [122, 100, 88], [208, 178, 128]],
                'tag' => 'WISUDA',
            ],
            [
                'category' => 'keluarga',
                'name' => 'Keluarga Hangat Intimate',
                'description' => "Sesi santai hingga 8 anggota keluarga di ruang utama Lumière yang ramah anak dan lansia. Fokus pada ekspresi natural dan kehangatan lintas generasi, sudah termasuk 25 foto hasil editing warna hangat serta 2 cetak bingkai klasik.",
                'price' => 850000,
                'duration_minutes' => 90,
                'included_photos' => 25,
                'source_asset' => 'keluarga-1.jpg',
                'image_file' => 'packages/keluarga-intimate.jpg',
                'palette' => [[68, 60, 49], [148, 132, 110], [216, 192, 146]],
                'tag' => 'KELUARGA',
            ],
            [
                'category' => 'produk-komersial',
                'name' => 'Katalog Produk & Brand Lookbook',
                'description' => "Layanan pemotretan komersial untuk hingga 15 SKU produk skincare, parfum, aksesori, atau fashion. Menggunakan setup pencahayaan presisi, properti batu travertine/kayu alami, dan 30 foto siap tayang di marketplace maupun media sosial.",
                'price' => 1150000,
                'duration_minutes' => 120,
                'included_photos' => 30,
                'source_asset' => 'produk-1.jpg',
                'image_file' => 'packages/produk-lookbook.jpg',
                'palette' => [[38, 46, 42], [92, 110, 98], [204, 176, 124]],
                'tag' => 'KOMERSIAL',
            ],
        ];

        $packages = [];
        foreach ($packagesData as $pkg) {
            $this->copyAssetOrFallback(
                $pkg['source_asset'],
                $pkg['image_file'],
                $pkg['tag'],
                $pkg['name'],
                'Rp ' . number_format($pkg['price'], 0, ',', '.') . '  •  ' . $pkg['duration_minutes'] . ' Menit',
                $pkg['palette']
            );

            $slug = Str::slug($pkg['name']);
            $packages[$slug] = Package::updateOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => $categories[$pkg['category']]->id,
                    'name' => $pkg['name'],
                    'description' => $pkg['description'],
                    'price' => $pkg['price'],
                    'duration_minutes' => $pkg['duration_minutes'],
                    'included_photos' => $pkg['included_photos'],
                    'image' => $pkg['image_file'],
                    'is_active' => true,
                ]
            );
        }

        // 4. 8 Item Galeri Portofolio dipetakan 1-ke-1 dengan 8 foto studio asli
        $galleriesData = [
            [
                'category' => 'prewedding',
                'title' => 'Prewedding Studio Nuansa Hangat',
                'caption' => 'Ekspresi ceria dan intim pasangan dalam balutan busana krem di depan backdrop studio beige minimalis.',
                'source_asset' => 'prewed-1.jpg',
                'image_file' => 'galleries/galeri-prewed-1.jpg',
                'palette' => [[48, 38, 32], [134, 102, 74], [224, 190, 134]],
            ],
            [
                'category' => 'prewedding',
                'title' => 'Prewedding Outdoor Nuansa Alam',
                'caption' => 'Momen penuh tawa pasangan dalam balutan busana putih dan krem di bawah rindangnya pepohonan.',
                'source_asset' => 'prewed-2.jpg',
                'image_file' => 'galleries/galeri-prewed-2.jpg',
                'palette' => [[28, 28, 27], [78, 76, 72], [198, 174, 132]],
            ],
            [
                'category' => 'wisuda',
                'title' => 'Selebrasi Wisuda Bersama Keluarga',
                'caption' => 'Momen lempar toga penuh kebahagiaan dengan pencahayaan alami di area taman kampus.',
                'source_asset' => 'wisuda-1.jpg',
                'image_file' => 'galleries/galeri-wisuda-1.jpg',
                'palette' => [[32, 40, 50], [82, 98, 118], [210, 182, 132]],
            ],
            [
                'category' => 'wisuda',
                'title' => 'Wisuda Grup & Keluarga Besar',
                'caption' => 'Langkah penuh kebanggaan bersama keluarga besar berbusana batik di koridor arsitektur batu klasik.',
                'source_asset' => 'wisuda-2.jpg',
                'image_file' => 'galleries/galeri-wisuda-2.jpg',
                'palette' => [[60, 48, 42], [128, 104, 88], [218, 188, 138]],
            ],
            [
                'category' => 'keluarga',
                'title' => 'Potret Keluarga Inti Kasual',
                'caption' => 'Kehangatan dan tawa lepas keluarga enam anggota dalam palet busana netral putih dan krem di studio.',
                'source_asset' => 'keluarga-1.jpg',
                'image_file' => 'galleries/galeri-keluarga-1.jpg',
                'palette' => [[64, 58, 48], [142, 128, 108], [222, 200, 158]],
            ],
            [
                'category' => 'keluarga',
                'title' => 'Potret Keluarga Formal Klasik',
                'caption' => 'Komposisi elegan keluarga dalam busana jas dan kebaya berlatar kanvas hijau sage klasik.',
                'source_asset' => 'keluarga-2.jpg',
                'image_file' => 'galleries/galeri-keluarga-2.jpg',
                'palette' => [[82, 66, 54], [156, 132, 110], [230, 204, 160]],
            ],
            [
                'category' => 'produk-komersial',
                'title' => 'Fotografi Produk Skincare & Serum',
                'caption' => 'Penataan produk komersial di atas batu travertine berlatar amber hangat untuk tampilan katalog modern.',
                'source_asset' => 'produk-1.jpg',
                'image_file' => 'galleries/galeri-produk-1.jpg',
                'palette' => [[36, 48, 42], [90, 114, 98], [214, 188, 136]],
            ],
            [
                'category' => 'produk-komersial',
                'title' => 'Fotografi Produk Parfum Editorial',
                'caption' => 'Eksplorasi tekstur kayu alami dan botol kaca buram dengan pencahayaan studio lembut.',
                'source_asset' => 'produk-2.jpg',
                'image_file' => 'galleries/galeri-produk-2.jpg',
                'palette' => [[58, 42, 34], [124, 88, 66], [216, 182, 126]],
            ],
        ];

        foreach ($galleriesData as $item) {
            $catModel = $categories[$item['category']];
            $this->copyAssetOrFallback(
                $item['source_asset'],
                $item['image_file'],
                strtoupper($catModel->name),
                $item['title'],
                'LUMIÈRE PORTOFOLIO ARCHIVE',
                $item['palette']
            );

            Gallery::updateOrCreate(
                ['image' => $item['image_file']],
                [
                    'category_id' => $catModel->id,
                    'title' => $item['title'],
                    'caption' => $item['caption'],
                ]
            );
        }

        // 5. 10 Data Booking tersebar 6 bulan terakhir (4 completed, 3 confirmed, 2 pending, 1 cancelled)
        $now = Carbon::now('Asia/Jakarta');
        $bookingsSeed = [
            [
                'suffix' => 'A101',
                'user' => $customer1,
                'package' => $packages['wisuda-personal-signature'],
                'date' => $now->copy()->subMonths(5)->day(18)->toDateString(),
                'time' => '09:00:00',
                'status' => 'completed',
                'notes' => 'Menggunakan toga warna navy, request latar abu-abu muda.',
            ],
            [
                'suffix' => 'B202',
                'user' => $customer2,
                'package' => $packages['prewedding-classic-studio'],
                'date' => $now->copy()->subMonths(4)->day(12)->toDateString(),
                'time' => '13:00:00',
                'status' => 'completed',
                'notes' => 'Dua pasang busana formal dan kasual linen.',
            ],
            [
                'suffix' => 'C303',
                'user' => $customer1,
                'package' => $packages['keluarga-hangat-intimate'],
                'date' => $now->copy()->subMonths(3)->day(21)->toDateString(),
                'time' => '11:00:00',
                'status' => 'completed',
                'notes' => 'Total 6 orang termasuk kakek dan nenek.',
            ],
            [
                'suffix' => 'D404',
                'user' => $customer2,
                'package' => $packages['katalog-produk-brand-lookbook'],
                'date' => $now->copy()->subMonths(2)->day(15)->toDateString(),
                'time' => '15:00:00',
                'status' => 'completed',
                'notes' => 'Membawa 12 SKU produk parfum & lilin aromaterapi.',
            ],
            [
                'suffix' => 'E505',
                'user' => $customer2,
                'package' => $packages['prewedding-royal-editorial'],
                'date' => $now->copy()->subMonths(1)->day(10)->toDateString(),
                'time' => '13:00:00',
                'status' => 'confirmed',
                'notes' => 'Mohon siapkan properti kursi kayu dan bunga kering.',
            ],
            [
                'suffix' => 'F606',
                'user' => $customer1,
                'package' => $packages['wisuda-keluarga-sahabat'],
                'date' => $now->copy()->subMonths(1)->day(24)->toDateString(),
                'time' => '17:00:00',
                'status' => 'cancelled',
                'notes' => 'Dibatalkan karena jadwal wisuda kampus diundur.',
            ],
            [
                'suffix' => 'G707',
                'user' => $customer1,
                'package' => $packages['keluarga-hangat-intimate'],
                'date' => $now->copy()->startOfMonth()->addDays(5)->toDateString(),
                'time' => '09:00:00',
                'status' => 'confirmed',
                'notes' => 'Tema warna earth tone cokelat muda dan ivory.',
            ],
            [
                'suffix' => 'H808',
                'user' => $customer2,
                'package' => $packages['katalog-produk-brand-lookbook'],
                'date' => $now->copy()->startOfMonth()->addDays(17)->toDateString(),
                'time' => '11:00:00',
                'status' => 'confirmed',
                'notes' => 'Foto katalog koleksi akhir tahun untuk media sosial.',
            ],
            [
                'suffix' => 'J909',
                'user' => $customer1,
                'package' => $packages['wisuda-personal-signature'],
                'date' => $now->copy()->addDays(5)->toDateString(),
                'time' => '13:00:00',
                'status' => 'pending',
                'notes' => 'Sesi sore menjelang acara keluarga.',
            ],
            [
                'suffix' => 'K010',
                'user' => $customer2,
                'package' => $packages['prewedding-classic-studio'],
                'date' => $now->copy()->addDays(8)->toDateString(),
                'time' => '15:00:00',
                'status' => 'pending',
                'notes' => 'Menunggu konfirmasi ketersediaan ruang rias tambahan.',
            ],
        ];

        $seededBookings = [];
        foreach ($bookingsSeed as $row) {
            $bookingCode = 'FS-' . Carbon::parse($row['date'], 'Asia/Jakarta')->format('Ymd') . '-' . $row['suffix'];
            $createdAt = Carbon::parse($row['date'], 'Asia/Jakarta')->subDays(7);
            if ($createdAt->greaterThan($now)) {
                $createdAt = $now->copy()->subDays(1);
            }

            $booking = Booking::updateOrCreate(
                ['booking_code' => $bookingCode],
                [
                    'user_id' => $row['user']->id,
                    'package_id' => $row['package']->id,
                    'booking_date' => $row['date'],
                    'booking_time' => $row['time'],
                    'notes' => $row['notes'],
                    'total_price' => $row['package']->price,
                    'status' => $row['status'],
                ]
            );
            $booking->timestamps = false;
            $booking->created_at = $createdAt;
            $booking->updated_at = $createdAt;
            $booking->save();
            $booking->timestamps = true;

            $seededBookings[$row['suffix']] = $booking;
        }

        // 6. 4 Data Ulasan untuk 4 booking berstatus completed
        $reviewsSeed = [
            [
                'suffix' => 'A101',
                'rating' => 5,
                'comment' => 'Hasil foto wisuda terlihat sangat elegan dan tidak kaku. Arahan pose fotografer membuat saya jauh lebih percaya diri di depan kamera.',
            ],
            [
                'suffix' => 'B202',
                'rating' => 5,
                'comment' => 'Pencahayaan alami di balik tirai linennya benar-benar magis! Warna foto hangat, natural, dan album cetaknya terasa sangat eksklusif.',
            ],
            [
                'suffix' => 'C303',
                'rating' => 4,
                'comment' => 'Ruang studionya luas dan nyaman sekali untuk orang tua kami. Proses booking online rapi dan jadwal tepat waktu tanpa menunggu lama.',
            ],
            [
                'suffix' => 'D404',
                'rating' => 5,
                'comment' => 'Sangat puas dengan hasil katalog produk kami. Properti travertine dan tata bayangan membuat brand terlihat lebih premium.',
            ],
        ];

        foreach ($reviewsSeed as $rev) {
            $booking = $seededBookings[$rev['suffix']] ?? null;
            if (! $booking) {
                continue;
            }
            Review::updateOrCreate(
                ['booking_id' => $booking->id],
                [
                    'user_id' => $booking->user_id,
                    'rating' => $rev['rating'],
                    'comment' => $rev['comment'],
                ]
            );
        }
    }

    /**
     * Salin foto studio asli dari database/seeders/assets/ ke storage publik,
     * atau fallback ke generator JPEG GD bila file sumber tidak tersedia.
     *
     * @param array<int, array<int, int>> $palette [bgStartRGB, bgEndRGB, accentRGB]
     */
    private function copyAssetOrFallback(
        string $sourceAsset,
        string $destinationRelativePath,
        string $eyebrow,
        string $title,
        string $subtitle,
        array $palette
    ): void {
        $sourcePath = database_path('seeders/assets/' . $sourceAsset);
        $destinationPath = storage_path('app/public/' . $destinationRelativePath);
        $dir = dirname($destinationPath);

        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        if (is_file($sourcePath)) {
            copy($sourcePath, $destinationPath);
            return;
        }

        $this->generateEditorialJpeg($destinationPath, $eyebrow, $title, $subtitle, $palette, 1000, 750);
    }

    /**
     * Buat file gambar JPEG editorial menggunakan PHP GD sebagai fallback bila aset asli belum tersedia.
     *
     * @param array<int, array<int, int>> $palette [bgStartRGB, bgEndRGB, accentRGB]
     */
    private function generateEditorialJpeg(
        string $absolutePath,
        string $eyebrow,
        string $title,
        string $subtitle,
        array $palette,
        int $width = 1000,
        int $height = 750
    ): void {
        if (! function_exists('imagecreatetruecolor')) {
            return;
        }

        $img = imagecreatetruecolor($width, $height);
        if (function_exists('imageantialias')) {
            imageantialias($img, true);
        }

        [$r1, $g1, $b1] = $palette[0];
        [$r2, $g2, $b2] = $palette[1];
        [$ar, $ag, $ab] = $palette[2];

        // Gradien diagonal lembut menyerupai backdrop studio fotografi
        for ($y = 0; $y < $height; $y++) {
            $ratioY = $y / max(1, $height - 1);
            $r = (int) round($r1 + ($r2 - $r1) * $ratioY * 0.85);
            $g = (int) round($g1 + ($g2 - $g1) * $ratioY * 0.85);
            $b = (int) round($b1 + ($b2 - $b1) * $ratioY * 0.85);
            $lineColor = imagecolorallocate($img, $r, $g, $b);
            imageline($img, 0, $y, $width, $y, $lineColor);
        }

        // Efek spotlight studio hangat halus (radial rings transparan)
        imagealphablending($img, true);
        $spotX = (int) ($width * 0.5);
        $spotY = (int) ($height * 0.42);
        for ($step = 26; $step >= 1; $step--) {
            $alpha = 119 + (int) (($step / 26) * 7);
            $alpha = min(126, max(108, $alpha));
            $glow = imagecolorallocatealpha($img, min(255, $ar + 30), min(255, $ag + 25), min(255, $ab + 20), $alpha);
            $size = $step * 42;
            imagefilledellipse($img, $spotX, $spotY, $size, (int) ($size * 0.82), $glow);
        }

        // Lapisan dekorasi lingkaran halus gaya lensa/aperture
        $ringColor = imagecolorallocatealpha($img, $ar, $ag, $ab, 96);
        imageellipse($img, (int) ($width * 0.5), (int) ($height * 0.42), 420, 420, $ringColor);
        $ringSoft = imagecolorallocatealpha($img, 248, 244, 236, 110);
        imageellipse($img, (int) ($width * 0.5), (int) ($height * 0.42), 540, 540, $ringSoft);

        // Bingkai ganda hairline emas & ivory khas cetak fine-art
        $goldLine = imagecolorallocatealpha($img, $ar, $ag, $ab, 42);
        $ivorySoft = imagecolorallocatealpha($img, 250, 246, 238, 86);
        imagerectangle($img, 36, 36, $width - 37, $height - 37, $goldLine);
        imagerectangle($img, 48, 48, $width - 49, $height - 49, $ivorySoft);

        // Tanda crop / viewfinder corner marks
        $mark = imagecolorallocatealpha($img, $ar, $ag, $ab, 15);
        $m = 72;
        $len = 22;
        // Kiri atas
        imageline($img, $m, $m, $m + $len, $m, $mark);
        imageline($img, $m, $m, $m, $m + $len, $mark);
        // Kanan atas
        imageline($img, $width - $m, $m, $width - $m - $len, $m, $mark);
        imageline($img, $width - $m, $m, $width - $m, $m + $len, $mark);
        // Kiri bawah
        imageline($img, $m, $height - $m, $m + $len, $height - $m, $mark);
        imageline($img, $m, $height - $m, $m, $height - $m - $len, $mark);
        // Kanan bawah
        imageline($img, $width - $m, $height - $m, $width - $m - $len, $height - $m, $mark);
        imageline($img, $width - $m, $height - $m, $width - $m, $height - $m - $len, $mark);

        // Tipografi editorial (TTF jika tersedia di Linux/Windows Laragon, fallback imagestring)
        $serifFont = $this->findFont([
            '/usr/share/fonts/truetype/dejavu/DejaVuSerif.ttf',
            '/usr/share/fonts/truetype/freefont/FreeSerif.ttf',
            'C:\\Windows\\Fonts\\georgia.ttf',
            'C:\\Windows\\Fonts\\times.ttf',
        ]);
        $sansFont = $this->findFont([
            '/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf',
            '/usr/share/fonts/truetype/freefont/FreeSans.ttf',
            'C:\\Windows\\Fonts\\arial.ttf',
            'C:\\Windows\\Fonts\\segoeui.ttf',
        ]);

        $ivory = imagecolorallocate($img, 248, 244, 238);
        $mutedIvory = imagecolorallocate($img, 222, 214, 200);
        $goldText = imagecolorallocate($img, min(255, $ar + 16), min(255, $ag + 14), min(255, $ab + 10));

        if ($serifFont && $sansFont && function_exists('imagettftext')) {
            // Logo kecil di atas
            $this->drawCenteredTtf($img, 12, $sansFont, 'LUMIÈRE FOTO STUDIO', (int) ($height * 0.24), $mutedIvory);

            // Garis aksen horizontal kecil
            imageline($img, (int) ($width * 0.44), (int) ($height * 0.28), (int) ($width * 0.56), (int) ($height * 0.28), $goldText);

            // Eyebrow kategori
            $this->drawCenteredTtf($img, 13, $sansFont, $eyebrow, (int) ($height * 0.37), $goldText);

            // Judul (bungkus baris otomatis jika panjang)
            $lines = $this->wrapWords($title, 22);
            $startY = (int) ($height * 0.49) - (count($lines) > 1 ? 24 : 0);
            foreach ($lines as $idx => $line) {
                $this->drawCenteredTtf($img, 36, $serifFont, $line, $startY + ($idx * 56), $ivory);
            }

            // Subtitle bawah
            $this->drawCenteredTtf($img, 13, $sansFont, $subtitle, (int) ($height * 0.72), $mutedIvory);
        } else {
            $asciiBrand = 'LUMIERE FOTO STUDIO';
            $asciiSubtitle = str_replace(['È', '•'], ['E', '|'], $subtitle);
            imagestring($img, 2, (int) ($width / 2 - strlen($asciiBrand) * 3), (int) ($height * 0.24), $asciiBrand, $mutedIvory);
            imagestring($img, 3, (int) ($width / 2 - strlen($eyebrow) * 3.5), (int) ($height * 0.38), $eyebrow, $goldText);
            imagestring($img, 5, (int) ($width / 2 - strlen($title) * 4.5), (int) ($height * 0.48), $title, $ivory);
            imagestring($img, 3, (int) ($width / 2 - strlen($asciiSubtitle) * 3.5), (int) ($height * 0.60), $asciiSubtitle, $mutedIvory);
        }

        // Pastikan folder tujuan ada dan simpan sebagai JPEG berkualitas baik
        $dir = dirname($absolutePath);
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        imagejpeg($img, $absolutePath, 90);
        imagedestroy($img);
    }

    /**
     * Cari file font TTF pertama yang tersedia di sistem (Windows/Linux).
     *
     * @param array<int, string> $candidates
     */
    private function findFont(array $candidates): ?string
    {
        foreach ($candidates as $path) {
            if (is_file($path)) {
                return $path;
            }
        }
        return null;
    }

    /**
     * Gambar teks TTF rata tengah secara horizontal.
     */
    private function drawCenteredTtf(\GdImage $img, float $size, string $font, string $text, int $y, int $color): void
    {
        $bbox = imagettfbbox($size, 0, $font, $text);
        if ($bbox === false) {
            return;
        }
        $textWidth = abs($bbox[4] - $bbox[0]);
        $x = (int) round((imagesx($img) - $textWidth) / 2);
        imagettftext($img, $size, 0, $x, $y, $color, $font, $text);
    }

    /**
     * Pecah judul panjang menjadi beberapa baris rapi.
     *
     * @return array<int, string>
     */
    private function wrapWords(string $text, int $maxChars): array
    {
        $wrapped = wordwrap($text, $maxChars, "\n", true);
        return explode("\n", $wrapped);
    }
}
