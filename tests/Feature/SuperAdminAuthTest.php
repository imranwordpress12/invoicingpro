<?php

namespace Tests\Feature;

use App\Models\SuperAdmin;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SuperAdminAuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_super_admin_can_view_login_page(): void
    {
        $this->get(route('super-admin.login'))->assertOk();
    }

    public function test_super_admin_can_login_with_valid_credentials(): void
    {
        $this->post(route('super-admin.login'), [
            'email' => 'superadmin@system.com',
            'password' => 'password',
        ])->assertRedirect(route('super-admin.dashboard'));

        $this->assertAuthenticatedAs(SuperAdmin::first(), 'super_admin');
    }

    public function test_super_admin_cannot_login_with_invalid_credentials(): void
    {
        $this->post(route('super-admin.login'), [
            'email' => 'superadmin@system.com',
            'password' => 'wrong-password',
        ])->assertSessionHas('error');

        $this->assertGuest('super_admin');
    }

    public function test_super_admin_can_access_dashboard_when_authenticated(): void
    {
        $this->actingAs(SuperAdmin::first(), 'super_admin')
            ->get(route('super-admin.dashboard'))
            ->assertOk();
    }
}
