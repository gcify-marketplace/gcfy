<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Table voucher_redemptions (Part B of Jarell's database/schema/gcfy.sql).
 * A voucher used on an order (order_id UNIQUE: one voucher per order).
 */
class VoucherRedemption extends Model
{
    protected $table = 'voucher_redemptions';

    protected $primaryKey = 'redemption_id';

    // No updated_at column; created/sent/saved times are filled by the database DEFAULT CURRENT_TIMESTAMP.
    public $timestamps = false;

    protected $fillable = ['voucher_id', 'order_id', 'discount_amount', 'redeemed_at'];

    protected function casts(): array
    {
        return ['discount_amount' => 'decimal:2', 'redeemed_at' => 'datetime'];
    }

    public function voucher(): BelongsTo
    {
        return $this->belongsTo(Voucher::class, 'voucher_id', 'voucher_id');
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id', 'order_id');
    }
}
