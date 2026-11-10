<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Store extends Model
{
    use HasFactory;

    protected $table = 'stores';

    protected $primaryKey = 'store_id';

    protected $fillable = ['owner_user_id', 'store_name', 'description', 'default_meetup_zone_id', 'status'];

    /** The user who owns this store (1:1 through stores.owner_user_id). */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_user_id', 'user_id');
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'store_id', 'store_id');
    }

    /** Only partner-vendor stores have a vendor profile. */
    public function vendorProfile(): HasOne
    {
        return $this->hasOne(VendorProfile::class, 'store_id', 'store_id');
    }

    public function defaultMeetupZone(): BelongsTo
    {
        return $this->belongsTo(CampusSafeZone::class, 'default_meetup_zone_id', 'safe_zone_id');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'store_id', 'store_id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'store_id', 'store_id');
    }

    /** Seller ledger rows. Balance = SUM(amount). */
    public function transactions(): HasMany
    {
        return $this->hasMany(StoreTransaction::class, 'store_id', 'store_id');
    }
}
