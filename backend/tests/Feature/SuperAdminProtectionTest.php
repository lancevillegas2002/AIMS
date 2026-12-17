<?php

namespace Tests\Feature;

use App\Exceptions\LastSuperAdminException;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SuperAdminProtectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_flag_cannot_be_mass_assigned(): void
    {
        $user = User::create(['name' => 'Eve', 'email' => 'eve@example.test', 'password' => 'whatever-123', 'is_super_admin' => true]);

        $this->assertFalse($user->fresh()->is_super_admin);
    }

    public function test_the_last_super_admin_cannot_be_demoted_or_deleted(): void
    {
        $only = User::factory()->superAdmin()->create();

        try {
            $only->forceFill(['is_super_admin' => false])->save();
            $this->fail('Demotion should have been blocked.');
        } catch (LastSuperAdminException) {
            // expected
        }
        $this->expectException(LastSuperAdminException::class);
        $only->delete();
    }

    public function test_the_last_super_admin_stays_protected_when_a_super_admin_is_the_actor(): void
    {
        $actor = User::factory()->superAdmin()->create();
        $this->actingAs($actor);

        $this->expectException(LastSuperAdminException::class);
        $actor->forceFill(['is_super_admin' => false])->save();
    }

    public function test_a_super_admin_can_be_removed_when_another_remains(): void
    {
        $first = User::factory()->superAdmin()->create();
        User::factory()->superAdmin()->create();

        $first->delete();

        $this->assertSame(1, User::where('is_super_admin', true)->count());
    }

    public function test_emails_are_stored_lowercase_and_unique_ignoring_case(): void
    {
        $user = User::factory()->create(['email' => 'Mixed@Example.Test']);
        $this->assertSame('mixed@example.test', $user->fresh()->email);

        $this->expectException(QueryException::class);
        User::factory()->create(['email' => 'MIXED@example.test']);
    }
}
