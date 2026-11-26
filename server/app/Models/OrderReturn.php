<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Table order_returns (Part C of Jarell's database/schema/gcfy.sql): Returns & Refunds.
 * requested -> approved -> refunded, or requested -> rejected. Rules in App\Services\ReturnService.
 */
class OrderReturn extends Model
{
    protected $table = 'order_returns';

    protected $primaryKey = 'return_id';

    public $timestamps = false;

    public const STATUSES = ['requested', 'approved', 'rejected', 'refunded'];

    protected $fillable = ['order_id', 'reason', 'details', 'status', 'seller_note', 'refund_amount', 'resolved_by', 'resolved_at'];

    protected function casts(): array
    {
        return ['refund_amount' => 'decimal:2', 'requested_at' => 'datetime', 'resolved_at' => 'datetime'];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id', 'order_id');
    }

    public function resolver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by', 'user_id');
    }
}
