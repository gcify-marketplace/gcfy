<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Table payment_methods (Part B of Jarell's database/schema/gcfy.sql).
 * Where a store's payouts go (GCash / Maya / bank).
 */
class PaymentMethod extends Model
{
    protected $table = 'payment_methods';

    protected $primaryKey = 'payment_method_id';

    // No updated_at column; created/sent/saved times are filled by the database DEFAULT CURRENT_TIMESTAMP.
    public $timestamps = false;

    protected $fillable = ['store_id', 'provider', 'account_name', 'account_number', 'is_default', 'created_at'];

    protected function casts(): array
    {
        return ['is_default' => 'integer', 'created_at' => 'datetime'];
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class, 'store_id', 'store_id');
    }
}
