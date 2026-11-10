<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';

    protected $primaryKey = 'product_id';

    // The draft calls the "created" time posted_at.
    public const CREATED_AT = 'posted_at';

    protected $fillable = [
        'store_id', 'category_id', 'name', 'description', 'price', 'product_type', 'stock_count',
        'low_stock_threshold', 'trade_mode', 'item_condition', 'course_code_tag', 'campus_availability',
        'meetup_zone_id', 'security_deposit_amount', 'status',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'security_deposit_amount' => 'decimal:2',
            'stock_count' => 'integer',
            'posted_at' => 'datetime',
        ];
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class, 'store_id', 'store_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id', 'category_id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class, 'product_id', 'product_id')->orderBy('sort_order');
    }

    public function meetupZone(): BelongsTo
    {
        return $this->belongsTo(CampusSafeZone::class, 'meetup_zone_id', 'safe_zone_id');
    }
}
