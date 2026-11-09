<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Our primary key is user_id (course rule), not Laravel's default id.
     * Eloquent, login sessions and route model binding all read this property.
     */
    protected $primaryKey = 'user_id';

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
        ];
    }

    /**
     * Demo role assignment (no role column exists yet).
     * Maps the seeded demo accounts to their role; everyone else is a buyer.
     * TODO(backend): replace with a real users.role column.
     */
    private const DEMO_ROLES = [
        'buyer@test.com' => 'buyer',
        'seller@test.com' => 'seller',
        'vendor@test.com' => 'vendor',
        'admin@test.com' => 'admin',
        'developer@test.com' => 'developer',
    ];

    /**
     * Dummy vendor ownership: which storefront the demo vendor account owns.
     * TODO(backend): replace with a real vendor -> user ownership column.
     */
    private const VENDOR_OWNERSHIP = [
        'vendor@test.com' => 1,
    ];

    public function getRoleAttribute(): string
    {
        return self::DEMO_ROLES[$this->email] ?? 'buyer';
    }

    public function ownedVendorId(): ?int
    {
        return self::VENDOR_OWNERSHIP[$this->email] ?? null;
    }

    /**
     * ?as= and the dev role switcher are only for the developer demo account.
     */
    public static function devOverrideAllowed(?self $user): bool
    {
        return $user !== null && $user->role === 'developer';
    }
}
