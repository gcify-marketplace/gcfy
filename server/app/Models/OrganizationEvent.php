<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Table organization_events (Part B of Jarell's database/schema/gcfy.sql).
 * Events listed on an organization page.
 */
class OrganizationEvent extends Model
{
    protected $table = 'organization_events';

    protected $primaryKey = 'event_id';

    // No updated_at column; created/sent/saved times are filled by the database DEFAULT CURRENT_TIMESTAMP.
    public $timestamps = false;

    protected $fillable = ['organization_id', 'name', 'event_date', 'description', 'thumbnail_path'];

    protected function casts(): array
    {
        return ['event_date' => 'date'];
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class, 'organization_id', 'organization_id');
    }
}
