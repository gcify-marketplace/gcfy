<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Table payout_requests (Part B of Jarell's database/schema/gcfy.sql).
 * A request to withdraw money; the store comes through payment_methods (3NF: no store_id).
 */
class PayoutRequest extends Model
{
    protected $table = 'payout_requests';

    protected $primaryKey = 'payout_id';

    // No updated_at column; created/sent/saved times are filled by the database DEFAULT CURRENT_TIMESTAMP.
    public $timestamps = false;

    protected $fillable = ['payment_method_id', 'amount', 'note', 'status', 'requested_at', 'processed_by', 'processed_at'];

    protected function casts(): array
    {
        return ['amount' => 'decimal:2', 'requested_at' => 'datetime', 'processed_at' => 'datetime'];
    }

    public function paymentMethod(): BelongsTo
    {
        return $this->belongsTo(PaymentMethod::class, 'payment_method_id', 'payment_method_id');
    }

    public function processor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by', 'user_id');
    }
}
