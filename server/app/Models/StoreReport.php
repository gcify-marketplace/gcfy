<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Table store_reports (Part B of Jarell's database/schema/gcfy.sql).
 * A report about a store or listing, for admin moderation.
 */
class StoreReport extends Model
{
    protected $table = 'store_reports';

    protected $primaryKey = 'report_id';

    // No updated_at column; created/sent/saved times are filled by the database DEFAULT CURRENT_TIMESTAMP.
    public $timestamps = false;

    protected $fillable = ['reporter_id', 'store_id', 'product_id', 'reason', 'details', 'status', 'created_at', 'resolved_by', 'resolved_at'];

    protected function casts(): array
    {
        return ['created_at' => 'datetime', 'resolved_at' => 'datetime'];
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class, 'store_id', 'store_id');
    }

    public function resolver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by', 'user_id');
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_id', 'user_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id', 'product_id');
    }
}
