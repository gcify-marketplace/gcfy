<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    protected $table = 'orders';

    protected $primaryKey = 'order_id';

    // placed_at / completed_at are set by the database default and by the status flow.
    public $timestamps = false;

    /** Allowed order statuses, in flow order: to_pay -> pending_meetup -> completed (or cancelled). */
    public const STATUSES = ['to_pay', 'pending_meetup', 'completed', 'cancelled'];

    protected $fillable = ['order_number', 'buyer_id', 'store_id', 'status', 'payment_mode', 'platform_fee_amount', 'completed_at'];

    protected function casts(): array
    {
        return [
            'platform_fee_amount' => 'decimal:2',
            'placed_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'buyer_id', 'user_id');
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class, 'store_id', 'store_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'order_id', 'order_id');
    }

    public function meetup(): HasOne
    {
        return $this->hasOne(MeetupDetail::class, 'order_id', 'order_id');
    }

    public function review(): HasOne
    {
        return $this->hasOne(Review::class, 'order_id', 'order_id');
    }

    /** Order total = SUM(quantity * unit_price). Calculated, never stored (3NF). */
    public function total(): float
    {
        return (float) $this->items->sum(fn (OrderItem $item) => $item->quantity * $item->unit_price);
    }
}
