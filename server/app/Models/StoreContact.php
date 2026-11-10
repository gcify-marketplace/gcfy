<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Table store_contacts (Part B of Jarell's database/schema/gcfy.sql).
 * A store's contacts (phone, email, Facebook, Instagram), one row each (1NF).
 */
class StoreContact extends Model
{
    protected $table = 'store_contacts';

    protected $primaryKey = 'contact_id';

    // No updated_at column; created/sent/saved times are filled by the database DEFAULT CURRENT_TIMESTAMP.
    public $timestamps = false;

    protected $fillable = ['store_id', 'contact_type', 'label', 'value'];

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class, 'store_id', 'store_id');
    }
}
