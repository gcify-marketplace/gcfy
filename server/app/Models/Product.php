<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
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

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'product_id', 'product_id');
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'product_id', 'product_id');
    }

    /**
     * Adds the derived numbers the product pages show (3NF: calculated, never stored):
     * reviews_avg_rating = AVG(reviews.rating), reviews_count = COUNT(reviews),
     * sold_qty = SUM(order_items.quantity) over completed orders.
     */
    public function scopeWithStats(Builder $query): Builder
    {
        return $query->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->withSum(['orderItems as sold_qty' => fn ($q) => $q->whereHas('order', fn ($o) => $o->where('status', 'completed'))], 'quantity');
    }

    public function meetupZone(): BelongsTo
    {
        return $this->belongsTo(CampusSafeZone::class, 'meetup_zone_id', 'safe_zone_id');
    }

    // ---- Part B tables (Jarell's gcfy.sql) ----

    /** M:N through the junction table product_tags (pivot column is_main = the main tag). */
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'product_tags', 'product_id', 'tag_id', 'product_id', 'tag_id')->withPivot('is_main');
    }

    /** M:N through promotion_products. */
    public function promotions(): BelongsToMany
    {
        return $this->belongsToMany(Promotion::class, 'promotion_products', 'product_id', 'promotion_id', 'product_id', 'promotion_id');
    }

    public function wishlistItems(): HasMany
    {
        return $this->hasMany(WishlistItem::class, 'product_id', 'product_id');
    }
}
