<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_admin_login_page(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.berita.index'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.mitra-industri.index'))->assertRedirect(route('admin.login'));
    }

    public function test_login_page_can_be_rendered(): void
    {
        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('Login Administrator');
    }

    public function test_admin_seeder_uses_environment_credentials_and_admin_can_login(): void
    {
        $this->seed();

        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        $this->assertNotEmpty($email);
        $this->assertNotEmpty($password);

        $user = User::query()->where('email', $email)->firstOrFail();
        $this->assertTrue($user->is_admin);
        $this->assertTrue(Hash::check($password, $user->password));

        $this->post(route('admin.login.attempt'), [
            'email' => $email,
            'password' => $password,
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_non_admin_user_cannot_login_as_administrator(): void
    {
        $user = User::factory()->create([
            'email' => 'bukan.admin@example.test',
            'password' => 'password',
            'is_admin' => false,
        ]);

        $this->post(route('admin.login.attempt'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_login_requires_valid_credentials(): void
    {
        $this->seed();

        $this->post(route('admin.login.attempt'), [
            'email' => env('ADMIN_EMAIL'),
            'password' => 'kata-sandi-salah',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_authenticated_non_admin_is_blocked_from_admin_area(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'))
            ->assertSessionHas('error');

        $this->assertGuest();
    }

    public function test_login_is_rate_limited_after_five_failed_attempts(): void
    {
        $this->seed();

        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->post(route('admin.login.attempt'), [
                'email' => env('ADMIN_EMAIL'),
                'password' => 'kata-sandi-salah-'.$attempt,
            ])->assertSessionHasErrors('email');
        }

        $response = $this->post(route('admin.login.attempt'), [
            'email' => env('ADMIN_EMAIL'),
            'password' => env('ADMIN_PASSWORD'),
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertStringContainsString('Terlalu banyak percobaan masuk', session('errors')->first('email'));
        $this->assertGuest();
    }

    public function test_admin_can_logout(): void
    {
        $this->seed();
        $admin = User::query()->where('is_admin', true)->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.logout'))
            ->assertRedirect(route('home'));

        $this->assertGuest();
    }
}
