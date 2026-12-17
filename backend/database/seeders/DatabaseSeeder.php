<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * Only local development gets a sample account. Staging and production
     * get their Super Admin from `php artisan aims:create-super-admin`.
     */
    public function run(): void
    {
        if (! app()->environment('local')) {
            return;
        }

        User::query()->whereRaw('lower(email) = ?', ['test@example.com'])->exists()
            || User::factory()->create(['name' => 'Test User', 'email' => 'test@example.com']);
    }
}
