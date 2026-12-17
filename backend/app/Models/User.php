<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Exceptions\LastSuperAdminException;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// is_super_admin is deliberately not fillable. It is a server-side flag set only
// by the aims:create-super-admin command, never by request data or role edits.
#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected static function booted(): void
    {
        // The last Super Admin cannot be demoted or deleted, whoever the acting user is.
        // Deactivation must call guardLastSuperAdmin('deactivated') when that action is added.
        static::updating(function (User $user): void {
            if ($user->isDirty('is_super_admin') && ! $user->is_super_admin) {
                $user->guardLastSuperAdmin('demoted');
            }
        });
        static::deleting(fn (User $user) => $user->guardLastSuperAdmin('deleted'));
    }

    public function guardLastSuperAdmin(string $action): void
    {
        if (! $this->getOriginal('is_super_admin')) {
            return;
        }
        $others = static::query()->where('is_super_admin', true)->whereKeyNot($this->getKey())->exists();
        if (! $others) {
            throw new LastSuperAdminException($action);
        }
    }

    /** Emails are stored trimmed and lowercase. */
    protected function email(): Attribute
    {
        return Attribute::make(set: fn (string $value) => strtolower(trim($value)));
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_super_admin' => 'boolean',
        ];
    }
}
