<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Gallery;
use App\Models\Package;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CatalogAndGalleryTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        $admin = User::factory()->create();
        $admin->role = 'admin';
        $admin->save();

        return $admin;
    }

    private function createCustomer(): User
    {
        $customer = User::factory()->create();
        $customer->role = 'customer';
        $customer->save();

        return $customer;
    }

    public function test_admin_crud_categories_packages_and_galleries_manages_files_properly(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();
        $this->actingAs($admin);

        // Create Category
        $this->post(route('admin.categories.store'), [
            'name' => 'Prewedding',
            'description' => 'Konsep romantis studio',
        ])->assertRedirect(route('admin.categories.index'));

        $category = Category::where('slug', 'prewedding')->firstOrFail();

        // Duplicate name creates unique slug
        $this->post(route('admin.categories.store'), [
            'name' => 'Prewedding',
        ])->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseHas('categories', ['slug' => 'prewedding-2']);

        // Update Category
        $this->put(route('admin.categories.update', $category), [
            'name' => 'Prewedding Editorial',
            'description' => 'Deskripsi terbaru',
        ])->assertRedirect(route('admin.categories.index'));
        $category->refresh();
        $this->assertSame('prewedding-editorial', $category->slug);

        // Create Package with image upload
        $img1 = UploadedFile::fake()->image('paket-awal.jpg', 800, 600);
        $this->post(route('admin.packages.store'), [
            'category_id' => $category->id,
            'name' => 'Royal Prewed',
            'description' => 'Deskripsi lengkap paket royal.',
            'price' => 1500000,
            'duration_minutes' => 120,
            'included_photos' => 25,
            'image' => $img1,
            'is_active' => '1',
        ])->assertRedirect(route('admin.packages.index'));

        $package = Package::where('slug', 'royal-prewed')->firstOrFail();
        $oldPackageImg = $package->image;
        $this->assertNotNull($oldPackageImg);
        Storage::disk('public')->assertExists($oldPackageImg);

        // Update Package replaces image & deletes old file
        $img2 = UploadedFile::fake()->image('paket-baru.png', 800, 600);
        $this->put(route('admin.packages.update', $package), [
            'category_id' => $category->id,
            'name' => 'Royal Prewed Deluxe',
            'description' => 'Deskripsi diperbarui.',
            'price' => 1850000,
            'duration_minutes' => 150,
            'included_photos' => 35,
            'image' => $img2,
            'is_active' => '1',
        ])->assertRedirect(route('admin.packages.index'));

        $package->refresh();
        $this->assertNotSame($oldPackageImg, $package->image);
        Storage::disk('public')->assertMissing($oldPackageImg);
        Storage::disk('public')->assertExists($package->image);

        // Delete Package removes image file
        $newPackageImg = $package->image;
        $this->delete(route('admin.packages.destroy', $package))
            ->assertRedirect(route('admin.packages.index'));
        $this->assertDatabaseMissing('packages', ['id' => $package->id]);
        Storage::disk('public')->assertMissing($newPackageImg);

        // Create, update, delete Gallery with image cleanup
        $galImg1 = UploadedFile::fake()->image('galeri-1.jpg', 900, 675);
        $this->post(route('admin.galleries.store'), [
            'category_id' => $category->id,
            'title' => 'Cahaya Pagi',
            'caption' => 'Potret natural.',
            'image' => $galImg1,
        ])->assertRedirect(route('admin.galleries.index'));

        $gallery = Gallery::firstOrFail();
        $oldGalImg = $gallery->image;
        Storage::disk('public')->assertExists($oldGalImg);

        $galImg2 = UploadedFile::fake()->image('galeri-2.webp', 900, 675);
        $this->put(route('admin.galleries.update', $gallery), [
            'category_id' => $category->id,
            'title' => 'Cahaya Sore',
            'caption' => 'Update caption.',
            'image' => $galImg2,
        ])->assertRedirect(route('admin.galleries.index'));

        $gallery->refresh();
        Storage::disk('public')->assertMissing($oldGalImg);
        Storage::disk('public')->assertExists($gallery->image);

        $newGalImg = $gallery->image;
        $this->delete(route('admin.galleries.destroy', $gallery))
            ->assertRedirect(route('admin.galleries.index'));
        Storage::disk('public')->assertMissing($newGalImg);
        $this->assertDatabaseCount('galleries', 0);

        // Delete Category without bookings
        $this->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_upload_validation_rejects_non_image_and_oversized_files(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();
        $category = Category::create(['name' => 'Wisuda', 'slug' => 'wisuda']);
        $this->actingAs($admin);

        // PDF rejected
        $pdf = UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf');
        $this->post(route('admin.packages.store'), [
            'category_id' => $category->id,
            'name' => 'Paket PDF',
            'description' => 'Tes',
            'price' => 300000,
            'duration_minutes' => 60,
            'included_photos' => 10,
            'image' => $pdf,
        ])->assertSessionHasErrors('image');

        // PHP file rejected on gallery
        $phpFile = UploadedFile::fake()->create('shell.php', 50, 'application/x-httpd-php');
        $this->post(route('admin.galleries.store'), [
            'title' => 'Bahaya',
            'image' => $phpFile,
        ])->assertSessionHasErrors('image');

        // > 2 MB image rejected
        $hugeImage = UploadedFile::fake()->image('besar.jpg')->size(2500);
        $this->post(route('admin.packages.store'), [
            'category_id' => $category->id,
            'name' => 'Paket Besar',
            'description' => 'Tes ukuran besar',
            'price' => 300000,
            'duration_minutes' => 60,
            'included_photos' => 10,
            'image' => $hugeImage,
        ])->assertSessionHasErrors('image');
    }

    public function test_public_catalog_shows_only_active_packages_filters_searches_and_404s_invalid_slug(): void
    {
        $catWisuda = Category::create(['name' => 'Wisuda', 'slug' => 'wisuda']);
        $catPrewed = Category::create(['name' => 'Prewedding', 'slug' => 'prewedding']);

        Package::create([
            'category_id' => $catWisuda->id,
            'name' => 'Wisuda Signature',
            'slug' => 'wisuda-signature',
            'description' => 'Foto kelulusan elegan.',
            'price' => 350000,
            'duration_minutes' => 45,
            'included_photos' => 12,
            'is_active' => true,
        ]);

        Package::create([
            'category_id' => $catPrewed->id,
            'name' => 'Prewedding Eksklusif',
            'slug' => 'prewedding-eksklusif',
            'description' => 'Sesi romantis studio.',
            'price' => 1950000,
            'duration_minutes' => 180,
            'included_photos' => 35,
            'is_active' => true,
        ]);

        Package::create([
            'category_id' => $catWisuda->id,
            'name' => 'Paket Arsip Nonaktif',
            'slug' => 'paket-arsip-nonaktif',
            'description' => 'Tidak boleh tampil.',
            'price' => 100000,
            'duration_minutes' => 30,
            'included_photos' => 5,
            'is_active' => false,
        ]);

        $this->get('/paket')
            ->assertOk()
            ->assertSee('Wisuda Signature')
            ->assertSee('Prewedding Eksklusif')
            ->assertDontSee('Paket Arsip Nonaktif');

        $this->get('/paket?kategori=wisuda')
            ->assertOk()
            ->assertSee('Wisuda Signature')
            ->assertDontSee('Prewedding Eksklusif');

        $this->get('/paket?q=Eksklusif')
            ->assertOk()
            ->assertSee('Prewedding Eksklusif')
            ->assertDontSee('Wisuda Signature');

        // Special characters & SQL LIKE wildcards must not return unrelated records or execute scripts
        $xss = "<script>alert(1)</script>%_";
        $this->get('/paket?q=' . urlencode($xss))
            ->assertOk()
            ->assertDontSee('Wisuda Signature')
            ->assertDontSee('Prewedding Eksklusif')
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('Paket Tidak Ditemukan');

        $this->get('/paket/paket-arsip-nonaktif')->assertNotFound();
        $this->get('/paket/slug-tidak-ada')->assertNotFound();
    }

    public function test_deleting_package_or_category_with_bookings_returns_friendly_error_not_500(): void
    {
        $admin = $this->createAdmin();
        $customer = $this->createCustomer();
        $category = Category::create(['name' => 'Keluarga', 'slug' => 'keluarga']);
        $package = Package::create([
            'category_id' => $category->id,
            'name' => 'Keluarga Hangat',
            'slug' => 'keluarga-hangat',
            'description' => 'Sesi keluarga inti.',
            'price' => 850000,
            'duration_minutes' => 90,
            'included_photos' => 25,
            'is_active' => true,
        ]);

        Booking::create([
            'booking_code' => 'FS-20270120-TEST',
            'user_id' => $customer->id,
            'package_id' => $package->id,
            'booking_date' => Carbon::today('Asia/Jakarta')->addDays(10)->toDateString(),
            'booking_time' => '09:00:00',
            'total_price' => $package->price,
            'status' => 'confirmed',
        ]);

        $this->actingAs($admin);

        // Delete booked package -> graceful redirect + flash error
        $this->delete(route('admin.packages.destroy', $package))
            ->assertRedirect(route('admin.packages.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('packages', ['id' => $package->id]);

        // Delete category containing booked package -> graceful redirect + flash error
        $this->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('categories', ['id' => $category->id]);
        $this->assertDatabaseHas('packages', ['id' => $package->id]);
    }
}
