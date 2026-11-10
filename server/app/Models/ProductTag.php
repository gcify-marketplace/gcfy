<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Table product_tags (Part B of Jarell's database/schema/gcfy.sql).
 * Junction products <-> tags (is_main = the listing's main tag).
 */
class ProductTag extends Model
{
    protected $table = 'product_tags';

    protected $primaryKey = 'product_tag_id';

    // No updated_at column; created/sent/saved times are filled by the database DEFAULT CURRENT_TIMESTAMP.
    public $timestamps = false;

    protected $fillable = ['product_id', 'tag_id', 'is_main'];

    protected function casts(): array
    {
        return ['is_main' => 'integer'];
    }

    public function tag(): BelongsTo
    {
        return $this->belongsTo(Tag::class, 'tag_id', 'tag_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id', 'product_id');
    }
}
