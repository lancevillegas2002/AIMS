<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

class CreateSuperAdmin extends Command
{
    public const DEFAULT_EMAIL = 'admin@bosscargo.express';

    protected $signature = 'aims:create-super-admin';

    protected $description = 'Create the first Super Admin account (interactive; the password is never stored in source or logs)';

    public function handle(): int
    {
        if (! $this->input->isInteractive()) {
            $this->components->error('This command needs an interactive terminal so the password can be typed privately.');

            return self::FAILURE;
        }
        if ($this->superAdminExists()) {
            $this->components->info('A Super Admin already exists. No account was changed.');

            return self::SUCCESS;
        }

        $email = $this->normalize(text(
            label: 'Email address',
            default: self::DEFAULT_EMAIL,
            required: true,
            validate: fn (string $value) => $this->emailError($this->normalize($value)),
        ));
        if ($this->emailTaken($email)) {
            $this->components->error("The email {$email} already belongs to an existing account. Nothing was changed.");

            return self::FAILURE;
        }

        $password = password(
            label: 'Password',
            required: true,
            validate: fn (string $value) => $this->passwordError($value),
            hint: 'At least 12 characters with upper and lower case letters, a number and a symbol.',
        );
        $confirmation = password(label: 'Confirm password', required: true);
        if (! hash_equals($password, $confirmation)) {
            $this->components->error('The passwords did not match. Nothing was changed.');

            return self::FAILURE;
        }

        try {
            $outcome = Cache::lock('aims:create-super-admin', 30)->block(10, fn () => $this->create($email, $password));
        } catch (LockTimeoutException) {
            $this->components->error('Another run is in progress. Try again in a moment.');

            return self::FAILURE;
        }

        return match ($outcome) {
            'created' => $this->done("Super Admin {$email} was created."),
            'exists' => $this->done('A Super Admin already exists. No account was changed.'),
            default => $this->failWith("The email {$email} already belongs to an existing account. Nothing was changed."),
        };
    }

    /** Re-checks inside the lock so two simultaneous runs cannot both create an account. */
    private function create(string $email, string $password): string
    {
        return DB::transaction(function () use ($email, $password) {
            if ($this->superAdminExists()) {
                return 'exists';
            }
            if ($this->emailTaken($email)) {
                return 'conflict';
            }
            $user = new User(['name' => 'Super Admin', 'email' => $email, 'password' => $password]);
            $user->forceFill(['is_super_admin' => true, 'email_verified_at' => now()])->save();

            return 'created';
        });
    }

    private function done(string $message): int
    {
        $this->components->info($message);

        return self::SUCCESS;
    }

    private function failWith(string $message): int
    {
        $this->components->error($message);

        return self::FAILURE;
    }

    private function superAdminExists(): bool
    {
        return User::query()->where('is_super_admin', true)->exists();
    }

    private function emailTaken(string $email): bool
    {
        return User::query()->whereRaw('lower(email) = ?', [$email])->exists();
    }

    private function normalize(string $email): string
    {
        return strtolower(trim($email));
    }

    private function emailError(string $email): ?string
    {
        $validator = Validator::make(['email' => $email], ['email' => ['required', 'email:rfc', 'max:255']]);

        return $validator->fails() ? $validator->errors()->first('email') : null;
    }

    private function passwordError(string $value): ?string
    {
        $validator = Validator::make(
            ['password' => $value],
            ['password' => [Password::min(12)->letters()->mixedCase()->numbers()->symbols()]],
        );

        return $validator->fails() ? $validator->errors()->first('password') : null;
    }
}
