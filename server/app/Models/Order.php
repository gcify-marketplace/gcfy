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

    /** Allowed order statuses: to_pay -> pending_meetup -> completed (or cancelled); completed -> refunded (returns). */
    public const STATUSES = ['to_pay', 'pending_meetup', 'completed', 'cancelled', 'refunded'];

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

    /** Return / refund request (order_returns.order_id is UNIQUE: at most one). */
    public function orderReturn(): HasOne
    {
        return $this->hasOne(OrderReturn::class, 'order_id', 'order_id');
    }

    /** Promo code used on this order (voucher_redemptions.order_id is UNIQUE: at most one). */
    public function voucherRedemption(): HasOne
    {
        return $this->hasOne(VoucherRedemption::class, 'order_id', 'order_id');
    }

    /** Items subtotal = SUM(quantity * unit_price). Calculated, never stored (3NF). */
    public function subtotal(): float
    {
        return round((float) $this->items->sum(fn (OrderItem $item) => $item->quantity * $item->unit_price), 2);
    }

    /** Promo code discount on this order (0 when none). */
    public function discount(): float
    {
        return (float) ($this->voucherRedemption?->discount_amount ?? 0);
    }

    /** Order total = items subtotal - promo code discount. Calculated, never stored (3NF). */
    public function total(): float
    {
        return max(0.0, round($this->subtotal() - $this->discount(), 2));
    }
}
