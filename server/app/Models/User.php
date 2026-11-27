<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// Only these columns can be filled from form input. is_admin and status are left out on
// purpose, so nobody can make themselves an admin by adding a field to a form.
#[Fillable(['first_name', 'last_name', 'email', 'password', 'user_type'])]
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
            'is_admin' => 'integer',
            'year_level' => 'integer',
        ];
    }

    /**
     * Demo accounts used by the frontend team's dev tools and tests.
     * These keep their fixed role; every other account gets its role from the database.
     * TODO(backend): remove once the dev role switcher no longer needs demo accounts.
     */
    private const DEMO_ROLES = [
        'buyer@test.com' => 'buyer',
        'seller@test.com' => 'seller',
        'vendor@test.com' => 'vendor',
        'admin@test.com' => 'admin',
        'developer@test.com' => 'developer',
    ];

    /** Each user may belong to one campus (campus_id is nullable). */
    public function campus(): BelongsTo
    {
        return $this->belongsTo(Campus::class, 'campus_id', 'campus_id');
    }

    /** Each user may belong to one department (vendors have none). */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id', 'department_id');
    }

    /** A seller is a user who owns a store (1:1 through stores.owner_user_id). */
    public function store(): HasOne
    {
        return $this->hasOne(Store::class, 'owner_user_id', 'user_id');
    }

    /** One cart per user (carts.user_id is UNIQUE). */
    public function cart(): HasOne
    {
        return $this->hasOne(Cart::class, 'user_id', 'user_id');
    }

    /** Orders this user placed as a buyer. */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'buyer_id', 'user_id');
    }

    // ---- Part B tables (Jarell's gcfy.sql) ----

    /** 1:1, user_preferences.user_id is the PK and the FK. */
    public function preference(): HasOne
    {
        return $this->hasOne(UserPreference::class, 'user_id', 'user_id');
    }

    public function wishlistItems(): HasMany
    {
        return $this->hasMany(WishlistItem::class, 'user_id', 'user_id');
    }

    /**
     * The header bell (table notifications). Not called notifications(): Laravel's Notifiable trait
     * already uses that name for its own (different) notifications table design.
     */
    public function gcfyNotifications(): HasMany
    {
        return $this->hasMany(Notification::class, 'user_id', 'user_id');
    }

    /**
     * Read-only "name" = first_name + last_name. The database stores the two columns
     * (core draft); the existing views keep using $user->name for display.
     */
    protected function name(): Attribute
    {
        return Attribute::get(fn () => trim($this->first_name.' '.$this->last_name));
    }

    /** Profile photo path on the public disk (users.profile_photo_path); the views read $user->avatar. */
    protected function avatar(): Attribute
    {
        return Attribute::get(fn () => $this->profile_photo_path);
    }

    /** Profile banner color (user_preferences.banner_color); the views read $user->banner_color. */
    protected function bannerColor(): Attribute
    {
        return Attribute::get(fn () => $this->preference?->banner_color);
    }

    /**
     * The role the header and controllers read ($user->role).
     * Demo accounts keep their fixed role. Everyone else, from the core-draft columns:
     * is_admin = 1 -> admin, user_type vendor -> vendor, otherwise buyer.
     * (RoleResolver checks that this method exists, so keep its name.)
     */
    public function getRoleAttribute(): string
    {
        if (isset(self::DEMO_ROLES[$this->email])) {
            return self::DEMO_ROLES[$this->email];
        }

        if ((int) $this->is_admin === 1) {
            return 'admin';
        }

        return $this->user_type === 'vendor' ? 'vendor' : 'buyer';
    }

    /** True for is_admin = 1 (and the admin demo account). */
    public function isAdmin(): bool
    {
        return (int) $this->is_admin === 1 || (self::DEMO_ROLES[$this->email] ?? null) === 'admin';
    }

    /** The user's partner-vendor store id (/vendor/{id}), or null when the user has no vendor store. */
    public function ownedVendorId(): ?int
    {
        return $this->store?->vendorProfile ? $this->store->store_id : null;
    }

    /**
     * Extract a numeric student ID from a @gordoncollege.edu.ph email
     * (e.g., 202310123@gordoncollege.edu.ph -> "202310123"), or null otherwise.
     */
    public static function extractStudentIdFromEmail(string $email): ?string
    {
        if (preg_match('/^(\d{6,20})@gordoncollege\.edu\.ph$/i', trim($email), $matches) === 1) {
            return $matches[1];
        }

        return null;
    }

    /**
     * Populate student_id_number from a numeric @gordoncollege.edu.ph email when empty,
     * skipping if another account already holds that ID (UNIQUE column).
     */
    public function syncStudentIdFromEmail(): bool
    {
        if ($this->student_id_number !== null && $this->student_id_number !== '') {
            return false;
        }

        $extracted = self::extractStudentIdFromEmail((string) $this->email);
        if ($extracted === null) {
            return false;
        }

        $taken = self::where('student_id_number', $extracted)
            ->where('user_id', '!=', $this->user_id)
            ->exists();

        if ($taken) {
            return false;
        }

        $this->forceFill(['student_id_number' => $extracted])->save();

        return true;
    }

    /**
     * ?as= and the dev role switcher are only for the developer demo account.
     */
    public static function devOverrideAllowed(?self $user): bool
    {
        return $user !== null && $user->role === 'developer';
    }
}
