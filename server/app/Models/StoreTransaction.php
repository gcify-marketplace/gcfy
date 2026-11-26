<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// One row of the seller ledger: sale (+), fee (-), payout (-), adjustment (+/-).
class StoreTransaction extends Model
{
    protected $table = 'store_transactions';

    protected $primaryKey = 'transaction_id';

    // transacted_at is filled by the database default.
    public $timestamps = false;

    protected $fillable = ['store_id', 'type', 'order_id', 'description', 'amount'];

    protected function casts(): array
    {
        return ['amount' => 'decimal:2', 'transacted_at' => 'datetime'];
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class, 'store_id', 'store_id');
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id', 'order_id');
    }
}
