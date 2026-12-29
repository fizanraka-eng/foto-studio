<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAndRbacTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_register_password_is_hashed_and_role_manipulation_is_ignored(): void
    {
        $response = $this->post('/register', [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.test',
            'phone' => '0812-3456-7890',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'role' => 'admin',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticated();

        $user = User::where('email', 'budi@example.test')->firstOrFail();
        $this->assertSame('customer', $user->role);
        $this->assertTrue(Hash::check('rahasia123', $user->password));
        $this->assertNotSame('rahasia123', $user->password);
    }

    public function test_login_with_invalid_credentials_shows_indonesian_error(): void
    {
        $user = User::factory()->create([
            'email' => 'nadia@example.test',
            'password' => Hash::make('password123'),
        ]);
        $user->role = 'customer';
        $user->save();

        $response = $this->from('/login')->post('/login', [
            'email' => 'nadia@example.test',
            'password' => 'salah-banget',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();

        $errorMessage = session('errors')->first('email');
        $this->assertStringContainsString('tidak sesuai', $errorMessage);
    }

    public function test_admin_login_redirects_to_admin_dashboard_and_customer_redirects_to_home(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@example.test',
            'password' => Hash::make('password'),
        ]);
        $admin->role = 'admin';
        $admin->save();

        $customer = User::factory()->create([
            'email' => 'cust@example.test',
            'password' => Hash::make('password'),
        ]);
        $customer->role = 'customer';
        $customer->save();

        $adminResp = $this->post('/login', [
            'email' => 'admin@example.test',
            'password' => 'password',
        ]);
        $adminResp->assertRedirect(route('admin.dashboard'));
        $this->post('/logout')->assertRedirect(route('home'));
        $this->assertGuest();

        $custResp = $this->post('/login', [
            'email' => 'cust@example.test',
            'password' => 'password',
        ]);
        $custResp->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($customer);
    }

    public function test_guest_is_redirected_to_login_from_protected_routes(): void
    {
        $this->get('/booking/buat')->assertRedirect(route('login'));
        $this->get('/booking/saya')->assertRedirect(route('login'));
        $this->get('/admin/dashboard')->assertRedirect(route('login'));
        $this->get('/admin/bookings')->assertRedirect(route('login'));
    }

    public function test_customer_cannot_access_any_admin_routes(): void
    {
        $customer = User::factory()->create();
        $customer->role = 'customer';
        $customer->save();

        $this->actingAs($customer);

        $this->get('/admin/dashboard')->assertStatus(403);
        $this->get('/admin/categories')->assertStatus(403);
        $this->post('/admin/categories', ['name' => 'Hack'])->assertStatus(403);
        $this->get('/admin/packages')->assertStatus(403);
        $this->post('/admin/packages', ['name' => 'Hack'])->assertStatus(403);
        $this->get('/admin/galleries')->assertStatus(403);
        $this->post('/admin/galleries', ['title' => 'Hack'])->assertStatus(403);
        $this->get('/admin/bookings')->assertStatus(403);
        $this->get('/admin/reviews')->assertStatus(403);
    }
}
