<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MeetupDetail extends Model
{
    protected $table = 'meetup_details';

    // order_id is both the PK and the FK to orders (1:1), so it is not auto-increment.
    protected $primaryKey = 'order_id';

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        'order_id', 'premise_type', 'safe_zone_id', 'street_name', 'building_name',
        'floor_number', 'room_number', 'off_campus_ack', 'scheduled_at', 'notes',
    ];

    protected function casts(): array
    {
        return ['scheduled_at' => 'datetime'];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id', 'order_id');
    }

    public function safeZone(): BelongsTo
    {
        return $this->belongsTo(CampusSafeZone::class, 'safe_zone_id', 'safe_zone_id');
    }
}
