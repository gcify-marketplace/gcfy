<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Table user_preferences (Part B of Jarell's database/schema/gcfy.sql).
 * Notification switches and banner color; 1:1 with users (user_id is the PK and the FK).
 */
class UserPreference extends Model
{
    protected $table = 'user_preferences';

    protected $primaryKey = 'user_id';

    // user_id is also the foreign key (1:1), so it is not AUTO_INCREMENT.
    public $incrementing = false;

    // No updated_at column; created/sent/saved times are filled by the database DEFAULT CURRENT_TIMESTAMP.
    public $timestamps = false;

    protected $fillable = ['user_id', 'notify_orders', 'notify_low_stock', 'banner_color'];

    protected function casts(): array
    {
        return ['notify_orders' => 'integer', 'notify_low_stock' => 'integer'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}
