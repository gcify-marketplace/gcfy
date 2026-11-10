<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Table tags (Part B of Jarell's database/schema/gcfy.sql).
 * Listing tags ("main tag" + "additional tags"); M:N with products through product_tags.
 */
class Tag extends Model
{
    protected $table = 'tags';

    protected $primaryKey = 'tag_id';

    // No updated_at column; created/sent/saved times are filled by the database DEFAULT CURRENT_TIMESTAMP.
    public $timestamps = false;

    protected $fillable = ['name'];

    /** M:N with products through the junction table product_tags. */
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'product_tags', 'tag_id', 'product_id', 'tag_id', 'product_id');
    }
}
