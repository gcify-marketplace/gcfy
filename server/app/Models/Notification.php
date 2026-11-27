<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Table notifications (Part B of Jarell's database/schema/gcfy.sql).
 * The header bell, one row per notification.
 */
class Notification extends Model
{
    protected $table = 'notifications';

    protected $primaryKey = 'notification_id';

    // No updated_at column; created/sent/saved times are filled by the database DEFAULT CURRENT_TIMESTAMP.
    public $timestamps = false;

    protected $fillable = ['user_id', 'type', 'title', 'message', 'link_url', 'is_read', 'archived_at', 'created_at'];

    protected function casts(): array
    {
        return ['is_read' => 'integer', 'archived_at' => 'datetime', 'created_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}
