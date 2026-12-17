<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SuperAdminSignInTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_super_admin_can_sign_in_and_reach_the_account_and_dashboard(): void
    {
        $admin = User::factory()->superAdmin()->create(['email' => 'admin@bosscargo.express']);

        $this->postJson('/api/admin/login', ['email' => 'Admin@BossCargo.express', 'password' => 'password'])
            ->assertNoContent();

        $this->assertAuthenticatedAs($admin);
        $this->getJson('/api/admin/account')->assertOk()->assertJson(['email' => 'admin@bosscargo.express']);
        $this->getJson('/api/admin/dashboard')->assertNoContent();
    }

    public function test_an_ordinary_user_cannot_sign_in(): void
    {
        User::factory()->create(['email' => 'staff@example.test']);

        $this->postJson('/api/admin/login', ['email' => 'staff@example.test', 'password' => 'password'])
            ->assertUnprocessable();

        $this->assertGuest();
        $this->getJson('/api/admin/account')->assertUnauthorized();
    }

    public function test_an_ordinary_session_cannot_use_admin_pages(): void
    {
        $this->actingAs(User::factory()->create());

        $this->getJson('/api/admin/account')->assertForbidden();
        $this->getJson('/api/admin/dashboard')->assertForbidden();
    }

    public function test_a_wrong_password_is_rejected(): void
    {
        User::factory()->superAdmin()->create(['email' => 'admin@bosscargo.express']);

        $this->postJson('/api/admin/login', ['email' => 'admin@bosscargo.express', 'password' => 'wrong'])
            ->assertUnprocessable();
    }
}
