<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Creates (or resets) the fixed AIMS Super Admin account.
 *
 * The credentials are kept in the codebase on purpose, at the project owner's
 * request, so the first sign-in works on any fresh setup. The password is
 * stored hashed in the database through the User model's "hashed" cast.
 * Running the seeder again is safe: it updates the same account.
 */
class SuperAdminSeeder extends Seeder
{
    public const EMAIL = 'admin@bosscargo.express';

    public const PASSWORD = '123ABCa!';

    public function run(): void
    {
        $user = User::query()->firstOrNew(['email' => strtolower(self::EMAIL)]);
        $user->forceFill([
            'name' => 'Super Admin',
            'password' => self::PASSWORD,
            'is_super_admin' => true,
            'email_verified_at' => $user->email_verified_at ?? now(),
        ])->save();
    }
}
