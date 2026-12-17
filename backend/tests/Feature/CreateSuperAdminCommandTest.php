<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CreateSuperAdminCommandTest extends TestCase
{
    use RefreshDatabase;

    // A throwaway fixture value that meets the password rules. Not a real credential.
    private const FIXTURE_PASSWORD = 'Fixture-Pass-123!';

    public function test_it_creates_the_super_admin_with_a_normalized_email_and_hashed_password(): void
    {
        $this->artisan('aims:create-super-admin')
            ->expectsQuestion('Email address', '  Admin@BossCargo.Express ')
            ->expectsQuestion('Password', self::FIXTURE_PASSWORD)
            ->expectsQuestion('Confirm password', self::FIXTURE_PASSWORD)
            ->assertSuccessful();

        $admin = User::firstWhere('email', 'admin@bosscargo.express');
        $this->assertNotNull($admin);
        $this->assertTrue($admin->is_super_admin);
        $this->assertNotSame(self::FIXTURE_PASSWORD, $admin->password);
        $this->assertTrue(Hash::check(self::FIXTURE_PASSWORD, $admin->password));
    }

    public function test_running_it_again_changes_nothing(): void
    {
        $existing = User::factory()->superAdmin()->create(['email' => 'owner@example.test']);
        $before = $existing->fresh()->only(['email', 'password', 'is_super_admin']);

        $this->artisan('aims:create-super-admin')
            ->expectsOutputToContain('A Super Admin already exists')
            ->assertSuccessful();

        $this->assertSame(1, User::count());
        $this->assertSame($before, $existing->fresh()->only(['email', 'password', 'is_super_admin']));
    }

    public function test_an_existing_ordinary_account_with_the_same_email_is_a_conflict(): void
    {
        $ordinary = User::factory()->create(['email' => 'admin@bosscargo.express']);
        $before = $ordinary->fresh()->only(['email', 'password', 'is_super_admin']);

        $this->artisan('aims:create-super-admin')
            ->expectsQuestion('Email address', 'ADMIN@bosscargo.express')
            ->expectsOutputToContain('already belongs to an existing account')
            ->assertFailed();

        $this->assertSame(1, User::count());
        $this->assertSame($before, $ordinary->fresh()->only(['email', 'password', 'is_super_admin']));
        $this->assertFalse($ordinary->fresh()->is_super_admin);
    }

    public function test_mismatched_confirmation_creates_nothing(): void
    {
        $this->artisan('aims:create-super-admin')
            ->expectsQuestion('Email address', 'admin@bosscargo.express')
            ->expectsQuestion('Password', self::FIXTURE_PASSWORD)
            ->expectsQuestion('Confirm password', 'Different-Pass-456!')
            ->assertFailed();

        $this->assertSame(0, User::count());
    }
}
