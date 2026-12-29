<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Package;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingReservationTest extends TestCase
{
    use RefreshDatabase;

    private function seedPackageAndUsers(): array
    {
        $category = Category::create(['name' => 'Prewedding', 'slug' => 'prewedding']);
        $activePackage = Package::create([
            'category_id' => $category->id,
            'name' => 'Prewedding Classic',
            'slug' => 'prewedding-classic',
            'description' => 'Paket klasik elegan.',
            'price' => 1450000,
            'duration_minutes' => 120,
            'included_photos' => 25,
            'is_active' => true,
        ]);
        $inactivePackage = Package::create([
            'category_id' => $category->id,
            'name' => 'Paket Lama Nonaktif',
            'slug' => 'paket-lama-nonaktif',
            'description' => 'Nonaktif.',
            'price' => 500000,
            'duration_minutes' => 60,
            'included_photos' => 10,
            'is_active' => false,
        ]);

        $customerA = User::factory()->create(['email' => 'a@example.test']);
        $customerA->role = 'customer';
        $customerA->save();

        $customerB = User::factory()->create(['email' => 'b@example.test']);
        $customerB->role = 'customer';
        $customerB->save();

        return [$activePackage, $inactivePackage, $customerA, $customerB];
    }

    public function test_booking_generates_valid_code_and_enforces_server_side_price_and_status(): void
    {
        [$package, , $customerA] = $this->seedPackageAndUsers();
        $date = Carbon::today('Asia/Jakarta')->addDays(5)->toDateString();
        $payloadNotes = "Request backdrop linen <script>alert(1)</script>%_";

        $response = $this->actingAs($customerA)->post(route('bookings.store'), [
            'package_id' => $package->id,
            'booking_date' => $date,
            'booking_time' => '09:00',
            'notes' => $payloadNotes,
            'total_price' => 100, // tampering attempt
            'status' => 'completed', // tampering attempt
        ]);

        $booking = Booking::firstOrFail();
        $response->assertRedirect(route('bookings.show', $booking));

        $this->assertMatchesRegularExpression('/^FS-\d{8}-[A-Z0-9]{4}$/', $booking->booking_code);
        $this->assertSame(1450000, $booking->total_price);
        $this->assertSame('pending', $booking->status);
        $this->assertSame($customerA->id, $booking->user_id);

        // Notes rendered escaped (no raw script execution)
        $this->actingAs($customerA)
            ->get(route('bookings.show', $booking))
            ->assertOk()
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;%_', false);
    }

    public function test_booking_validation_rejects_past_date_invalid_slot_and_inactive_package(): void
    {
        [$activePackage, $inactivePackage, $customerA] = $this->seedPackageAndUsers();
        $this->actingAs($customerA);

        $yesterday = Carbon::today('Asia/Jakarta')->subDay()->toDateString();
        $tomorrow = Carbon::today('Asia/Jakarta')->addDay()->toDateString();

        $this->post(route('bookings.store'), [
            'package_id' => $activePackage->id,
            'booking_date' => $yesterday,
            'booking_time' => '09:00',
        ])->assertSessionHasErrors('booking_date');

        $this->post(route('bookings.store'), [
            'package_id' => $activePackage->id,
            'booking_date' => $tomorrow,
            'booking_time' => '23:00',
        ])->assertSessionHasErrors('booking_time');

        $this->post(route('bookings.store'), [
            'package_id' => $inactivePackage->id,
            'booking_date' => $tomorrow,
            'booking_time' => '09:00',
        ])->assertSessionHasErrors('package_id');
    }

    public function test_double_booking_prevented_for_pending_and_confirmed_but_allowed_after_cancel(): void
    {
        [$package, , $customerA, $customerB] = $this->seedPackageAndUsers();
        $date = Carbon::today('Asia/Jakarta')->addDays(7)->toDateString();

        // First booking (pending)
        $this->actingAs($customerA)->post(route('bookings.store'), [
            'package_id' => $package->id,
            'booking_date' => $date,
            'booking_time' => '13:00',
        ])->assertSessionHasNoErrors();

        $first = Booking::firstOrFail();

        // Second booking rejected while pending
        $this->actingAs($customerB)->post(route('bookings.store'), [
            'package_id' => $package->id,
            'booking_date' => $date,
            'booking_time' => '13:00',
        ])->assertSessionHasErrors('booking_time');

        // JSON slot endpoint lists 13:00
        $this->actingAs($customerB)
            ->getJson(route('bookings.slots', ['date' => $date]))
            ->assertOk()
            ->assertExactJson([
                'date' => $date,
                'booked_slots' => ['13:00'],
            ]);

        // Confirmed slot also blocks second booking
        $first->update(['status' => 'confirmed']);
        $this->actingAs($customerB)->post(route('bookings.store'), [
            'package_id' => $package->id,
            'booking_date' => $date,
            'booking_time' => '13:00',
        ])->assertSessionHasErrors('booking_time');

        // Cancelled slot disappears from cek-slot and can be re-booked
        $first->update(['status' => 'cancelled']);
        $this->actingAs($customerB)
            ->getJson(route('bookings.slots', ['date' => $date]))
            ->assertOk()
            ->assertExactJson([
                'date' => $date,
                'booked_slots' => [],
            ]);

        $this->actingAs($customerB)->post(route('bookings.store'), [
            'package_id' => $package->id,
            'booking_date' => $date,
            'booking_time' => '13:00',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseCount('bookings', 2);
    }

    public function test_customer_can_only_cancel_own_pending_booking_and_anti_idor_enforced(): void
    {
        [$package, , $customerA, $customerB] = $this->seedPackageAndUsers();
        $date1 = Carbon::today('Asia/Jakarta')->addDays(4)->toDateString();
        $date2 = Carbon::today('Asia/Jakarta')->addDays(5)->toDateString();

        $pendingBooking = Booking::create([
            'booking_code' => 'FS-20270102-AAA1',
            'user_id' => $customerA->id,
            'package_id' => $package->id,
            'booking_date' => $date1,
            'booking_time' => '09:00:00',
            'total_price' => $package->price,
            'status' => 'pending',
        ]);

        $confirmedBooking = Booking::create([
            'booking_code' => 'FS-20270103-BBB2',
            'user_id' => $customerA->id,
            'package_id' => $package->id,
            'booking_date' => $date2,
            'booking_time' => '11:00:00',
            'total_price' => $package->price,
            'status' => 'confirmed',
        ]);

        // Anti-IDOR: Customer B cannot view or cancel Customer A's booking
        $this->actingAs($customerB)
            ->get(route('bookings.show', $pendingBooking))
            ->assertStatus(403);
        $this->actingAs($customerB)
            ->patch(route('bookings.cancel', $pendingBooking))
            ->assertStatus(403);

        // Customer A cannot cancel confirmed booking
        $this->actingAs($customerA)
            ->patch(route('bookings.cancel', $confirmedBooking))
            ->assertSessionHas('error');
        $this->assertSame('confirmed', $confirmedBooking->fresh()->status);

        // Customer A can cancel own pending booking
        $this->actingAs($customerA)
            ->patch(route('bookings.cancel', $pendingBooking))
            ->assertRedirect(route('bookings.index'))
            ->assertSessionHas('success');
        $this->assertSame('cancelled', $pendingBooking->fresh()->status);
    }
}
