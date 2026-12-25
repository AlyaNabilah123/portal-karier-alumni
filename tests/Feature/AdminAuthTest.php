<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'admin.name' => 'Admin Uji',
            'admin.email' => 'admin@unj.ac.id',
            'admin.password' => 'rahasia-uji',
        ]);
    }

    public function test_admin_route_redirects_guest_to_login(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
    }

    public function test_login_page_can_be_viewed(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('Login Admin Portal');
    }

    public function test_seeder_creates_admin_from_config(): void
    {
        $this->seed(AdminSeeder::class);

        $this->assertDatabaseHas('users', [
            'email' => 'admin@unj.ac.id',
            'name' => 'Admin Uji',
        ]);

        $this->assertTrue(password_verify('rahasia-uji', User::where('email', 'admin@unj.ac.id')->firstOrFail()->password));
    }

    public function test_admin_can_login_and_logout(): void
    {
        $this->seed(AdminSeeder::class);

        $this->post('/admin/login', [
            'email' => 'admin@unj.ac.id',
            'password' => 'rahasia-uji',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticated();
        $this->get('/admin')->assertOk()->assertSee('Dashboard Admin');

        $this->post('/admin/logout')->assertRedirect(route('admin.login'));
        $this->assertGuest();
        $this->get('/admin')->assertRedirect(route('admin.login'));
    }

    public function test_invalid_credentials_are_rejected(): void
    {
        $this->seed(AdminSeeder::class);

        $this->from('/admin/login')->post('/admin/login', [
            'email' => 'admin@unj.ac.id',
            'password' => 'salah',
        ])->assertRedirect('/admin/login')->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_login_is_rate_limited(): void
    {
        $this->seed(AdminSeeder::class);

        for ($i = 0; $i < 5; $i++) {
            $this->from('/admin/login')->post('/admin/login', [
                'email' => 'admin@unj.ac.id',
                'password' => 'salah',
            ])->assertSessionHasErrors('email');
        }

        $this->from('/admin/login')->post('/admin/login', [
            'email' => 'admin@unj.ac.id',
            'password' => 'rahasia-uji',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_no_public_registration_route(): void
    {
        $this->get('/register')->assertNotFound();
    }
}
