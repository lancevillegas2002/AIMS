<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Never fix data automatically: stop and list conflicts so a person can decide.
        $conflicts = DB::table('users')
            ->selectRaw('lower(email) as email_lower, count(*) as accounts')
            ->groupByRaw('lower(email)')
            ->havingRaw('count(*) > 1')
            ->pluck('accounts', 'email_lower');
        if ($conflicts->isNotEmpty()) {
            $list = $conflicts->map(fn ($count, $email) => "{$email} ({$count} accounts)")->implode(', ');
            throw new RuntimeException("Cannot add the case-insensitive email constraint. These emails differ only by case: {$list}. Resolve them manually, then migrate again.");
        }

        DB::statement('create unique index users_email_lower_unique on users (lower(email))');
    }

    public function down(): void
    {
        DB::statement('drop index users_email_lower_unique');
    }
};
