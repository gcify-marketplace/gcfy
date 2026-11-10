<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Table promotions (Part B of Jarell's database/schema/gcfy.sql).
 * % off chosen products for a period (scheduled / active / expired come from the dates).
 */
class Promotion extends Model
{
    protected $table = 'promotions';

    protected $primaryKey = 'promotion_id';

    // No updated_at column; created/sent/saved times are filled by the database DEFAULT CURRENT_TIMESTAMP.
    public $timestamps = false;

    protected $fillable = ['store_id', 'name', 'description', 'discount_percent', 'starts_at', 'ends_at', 'created_at'];

    protected function casts(): array
    {
        return ['discount_percent' => 'decimal:2', 'starts_at' => 'datetime', 'ends_at' => 'datetime', 'created_at' => 'datetime'];
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class, 'store_id', 'store_id');
    }

    /** M:N with products through the junction table promotion_products. */
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'promotion_products', 'promotion_id', 'product_id', 'promotion_id', 'product_id');
    }
}
