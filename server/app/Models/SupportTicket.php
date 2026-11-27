<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Table support_tickets (Part B of Jarell's database/schema/gcfy.sql).
 * Support > Contact form (user_id NULL for guests).
 */
class SupportTicket extends Model
{
    protected $table = 'support_tickets';

    protected $primaryKey = 'ticket_id';

    // No updated_at column; created/sent/saved times are filled by the database DEFAULT CURRENT_TIMESTAMP.
    public $timestamps = false;

    protected $fillable = ['user_id', 'name', 'email', 'sender_role', 'subject', 'message', 'status', 'admin_reply', 'replied_at', 'created_at'];

    protected function casts(): array
    {
        return ['replied_at' => 'datetime', 'created_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}
