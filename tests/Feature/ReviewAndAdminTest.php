<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Package;
use App\Models\Review;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewAndAdminTest extends TestCase
{
    use RefreshDatabase;

    private function fixture(): array
    {
        $admin = User::factory()->create(['email' => 'admin@example.test']);
        $admin->role = 'admin';
        $admin->save();

        $customerA = User::factory()->create(['name' => 'Andi Wijaya', 'email' => 'andi@example.test']);
        $customerA->role = 'customer';
        $customerA->save();

        $customerB = User::factory()->create(['name' => 'Bela Kusuma', 'email' => 'bela@example.test']);
        $customerB->role = 'customer';
        $customerB->save();

        $category = Category::create(['name' => 'Wisuda', 'slug' => 'wisuda']);
        $package = Package::create([
            'category_id' => $category->id,
            'name' => 'Wisuda Signature',
            'slug' => 'wisuda-signature',
            'description' => 'Foto wisuda elegan.',
            'price' => 450000,
            'duration_minutes' => 60,
            'included_photos' => 15,
            'is_active' => true,
        ]);

        return [$admin, $customerA, $customerB, $package];
    }

    public function test_review_rules_enforce_ownership_completed_status_rating_bounds_and_uniqueness(): void
    {
        [, $customerA, $customerB, $package] = $this->fixture();

        $completed = Booking::create([
            'booking_code' => 'FS-20261201-C111',
            'user_id' => $customerA->id,
            'package_id' => $package->id,
            'booking_date' => Carbon::today('Asia/Jakarta')->subDays(10)->toDateString(),
            'booking_time' => '09:00:00',
            'total_price' => $package->price,
            'status' => 'completed',
        ]);

        $nonCompleted = [];
        foreach (['pending', 'confirmed', 'cancelled'] as $i => $st) {
            $nonCompleted[$st] = Booking::create([
                'booking_code' => 'FS-20261202-N' . $i . '00',
                'user_id' => $customerA->id,
                'package_id' => $package->id,
                'booking_date' => Carbon::today('Asia/Jakarta')->addDays($i + 1)->toDateString(),
                'booking_time' => '11:00:00',
                'total_price' => $package->price,
                'status' => $st,
            ]);
        }

        // Cannot review pending/confirmed/cancelled
        foreach ($nonCompleted as $st => $bk) {
            $this->actingAs($customerA)
                ->post(route('reviews.store', $bk), [
                    'rating' => 5,
                    'comment' => 'Mencoba ulasan status ' . $st,
                ])
                ->assertSessionHas('error');
        }

        // Anti-IDOR: Customer B cannot review Customer A's completed booking
        $this->actingAs($customerB)
            ->post(route('reviews.store', $completed), [
                'rating' => 5,
                'comment' => 'Ulasan ilegal lintas user.',
            ])
            ->assertStatus(403);

        // Rating outside 1..5 rejected
        $this->actingAs($customerA)
            ->post(route('reviews.store', $completed), [
                'rating' => 6,
                'comment' => 'Rating terlalu tinggi.',
            ])
            ->assertSessionHasErrors('rating');

        $this->actingAs($customerA)
            ->post(route('reviews.store', $completed), [
                'rating' => 0,
                'comment' => 'Rating terlalu rendah.',
            ])
            ->assertSessionHasErrors('rating');

        // Valid review with XSS payload saved and escaped cleanly
        $xssComment = "Hasil sangat bagus <script>alert(1)</script>%_";
        $this->actingAs($customerA)
            ->post(route('reviews.store', $completed), [
                'rating' => 5,
                'comment' => $xssComment,
            ])
            ->assertRedirect(route('bookings.show', $completed))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('reviews', [
            'booking_id' => $completed->id,
            'user_id' => $customerA->id,
            'rating' => 5,
        ]);

        // Escaped on landing page
        $this->get('/')
            ->assertOk()
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;%_', false);

        // Duplicate review rejected
        $this->actingAs($customerA)
            ->post(route('reviews.store', $completed), [
                'rating' => 4,
                'comment' => 'Ulasan kedua duplikat.',
            ])
            ->assertSessionHas('warning');

        $this->assertDatabaseCount('reviews', 1);
    }

    public function test_admin_can_moderate_bookings_delete_reviews_and_view_dashboard_chart_payload(): void
    {
        [$admin, $customerA, $customerB, $package] = $this->fixture();

        $b1 = Booking::create([
            'booking_code' => 'FS-20261210-AA11',
            'user_id' => $customerA->id,
            'package_id' => $package->id,
            'booking_date' => Carbon::today('Asia/Jakarta')->toDateString(),
            'booking_time' => '09:00:00',
            'total_price' => $package->price,
            'status' => 'pending',
        ]);

        $b2 = Booking::create([
            'booking_code' => 'FS-20261205-BB22',
            'user_id' => $customerB->id,
            'package_id' => $package->id,
            'booking_date' => Carbon::today('Asia/Jakarta')->subDays(5)->toDateString(),
            'booking_time' => '15:00:00',
            'total_price' => $package->price,
            'status' => 'completed',
        ]);

        $review = Review::create([
            'booking_id' => $b2->id,
            'user_id' => $customerB->id,
            'rating' => 4,
            'comment' => 'Pelayanan ramah dan cepat.',
        ]);

        $this->actingAs($admin);

        // Filter & search
        $this->get(route('admin.bookings.index', ['status' => 'pending']))
            ->assertOk()
            ->assertSee('FS-20261210-AA11')
            ->assertDontSee('FS-20261205-BB22');

        $this->get(route('admin.bookings.index', ['q' => 'Bela']))
            ->assertOk()
            ->assertSee('FS-20261205-BB22')
            ->assertDontSee('FS-20261210-AA11');

        // Special SQL wildcard search must not match all records
        $this->get(route('admin.bookings.index', ['q' => '%_']))
            ->assertOk()
            ->assertDontSee('FS-20261210-AA11')
            ->assertDontSee('FS-20261205-BB22');

        // Status moderation
        $this->patch(route('admin.bookings.status', $b1), ['status' => 'confirmed'])
            ->assertSessionHas('success');
        $this->assertSame('confirmed', $b1->fresh()->status);

        // Dashboard KPI & Chart.js payload
        $dashResp = $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewHas('totalBookings', 2)
            ->assertViewHas('pendingBookings', 0)
            ->assertViewHas('totalRevenue', 900000)
            ->assertViewHas('activePackages', 1)
            ->assertViewHas('averageRating', 4.0);

        $this->assertCount(6, $dashResp->viewData('chartLabels'));
        $this->assertCount(6, $dashResp->viewData('chartBookingCounts'));
        $this->assertCount(6, $dashResp->viewData('chartRevenues'));

        // Delete review
        $this->delete(route('admin.reviews.destroy', $review))
            ->assertRedirect(route('admin.reviews.index'));
        $this->assertDatabaseMissing('reviews', ['id' => $review->id]);

        // Delete booking
        $this->delete(route('admin.bookings.destroy', $b1))
            ->assertRedirect(route('admin.bookings.index'));
        $this->assertDatabaseMissing('bookings', ['id' => $b1->id]);
    }

    public function test_empty_database_renders_all_pages_without_errors(): void
    {
        $admin = User::factory()->create();
        $admin->role = 'admin';
        $admin->save();

        $customer = User::factory()->create();
        $customer->role = 'customer';
        $customer->save();

        // Public pages with 0 packages, galleries, bookings, reviews
        $this->get('/')->assertOk()->assertSee('Katalog Paket Segera Hadir');
        $this->get('/paket')->assertOk()->assertSee('Paket Tidak Ditemukan');
        $this->get('/galeri')->assertOk()->assertSee('Belum Ada Karya Ditampilkan');

        // Customer empty booking history & form
        $this->actingAs($customer)
            ->get(route('bookings.index'))
            ->assertOk()
            ->assertSee('Belum Ada Reservasi');
        $this->actingAs($customer)
            ->get(route('bookings.create'))
            ->assertOk()
            ->assertSee('Belum Ada Paket Tersedia');

        // Admin empty dashboard & tables
        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewHas('totalBookings', 0)
            ->assertViewHas('totalRevenue', 0)
            ->assertViewHas('averageRating', 0.0);
        $this->actingAs($admin)->get(route('admin.categories.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.packages.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.galleries.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.bookings.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.reviews.index'))->assertOk();
    }
}
