<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Table vouchers (Part B of Jarell's database/schema/gcfy.sql).
 * Promo codes (store_id NULL = platform-wide, e.g. GCFY10). Times used = COUNT(redemptions).
 */
class Voucher extends Model
{
    protected $table = 'vouchers';

    protected $primaryKey = 'voucher_id';

    // No updated_at column; created/sent/saved times are filled by the database DEFAULT CURRENT_TIMESTAMP.
    public $timestamps = false;

    protected $fillable = ['store_id', 'code', 'title', 'discount_type', 'discount_value', 'min_purchase', 'usage_limit', 'starts_at', 'ends_at', 'created_at'];

    protected function casts(): array
    {
        return ['discount_value' => 'decimal:2', 'min_purchase' => 'decimal:2', 'usage_limit' => 'integer', 'starts_at' => 'datetime', 'ends_at' => 'datetime', 'created_at' => 'datetime'];
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class, 'store_id', 'store_id');
    }
}
