<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CampusSafeZone extends Model
{
    protected $table = 'campus_safe_zones';

    protected $primaryKey = 'safe_zone_id';

    public $timestamps = false;

    protected $fillable = ['campus_id', 'name', 'is_active'];

    public function campus(): BelongsTo
    {
        return $this->belongsTo(Campus::class, 'campus_id', 'campus_id');
    }

    /** Orders handed over here (meetup_details.safe_zone_id). */
    public function meetups(): HasMany
    {
        return $this->hasMany(MeetupDetail::class, 'safe_zone_id', 'safe_zone_id');
    }
}
