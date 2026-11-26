<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Table user_blocks (Part B of Jarell's database/schema/gcfy.sql).
 * Chat "Block": blocker -> blocked (self M:N on users).
 */
class UserBlock extends Model
{
    protected $table = 'user_blocks';

    protected $primaryKey = 'block_id';

    // No updated_at column; created/sent/saved times are filled by the database DEFAULT CURRENT_TIMESTAMP.
    public $timestamps = false;

    protected $fillable = ['blocker_id', 'blocked_id', 'created_at'];

    protected function casts(): array
    {
        return ['created_at' => 'datetime'];
    }

    public function blocker(): BelongsTo
    {
        return $this->belongsTo(User::class, 'blocker_id', 'user_id');
    }

    public function blocked(): BelongsTo
    {
        return $this->belongsTo(User::class, 'blocked_id', 'user_id');
    }
}
