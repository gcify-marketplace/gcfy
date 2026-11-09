<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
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

    /**
     * Read-only "name" = first_name + last_name. The database stores the two columns
     * (core draft); the existing views keep using $user->name for display.
     */
    protected function name(): Attribute
    {
        return Attribute::get(fn () => trim($this->first_name.' '.$this->last_name));
    }

    /**
     * Read-only "role" for the navbar (header.blade.php reads $user->role).
     * Built from the draft columns, not stored: is_admin = 1 -> admin,
     * user_type vendor -> vendor, everyone else -> buyer.
     */
    protected function role(): Attribute
    {
        return Attribute::get(function () {
            if ((int) $this->is_admin === 1) {
                return 'admin';
            }

            return $this->user_type === 'vendor' ? 'vendor' : 'buyer';
        });
    }

    public function isAdmin(): bool
    {
        return (int) $this->is_admin === 1;
    }
}
