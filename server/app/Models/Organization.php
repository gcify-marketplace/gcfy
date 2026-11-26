<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Table organizations (Part B of Jarell's database/schema/gcfy.sql).
 * Student organizations (/organizations pages); store_id = the org's shop (1:1, optional).
 */
class Organization extends Model
{
    protected $table = 'organizations';

    protected $primaryKey = 'organization_id';

    // No updated_at column; created/sent/saved times are filled by the database DEFAULT CURRENT_TIMESTAMP.
    public $timestamps = false;

    protected $fillable = ['college_id', 'store_id', 'slug', 'short_name', 'full_name', 'description', 'adviser_name', 'members_note', 'cover_path'];

    public function events(): HasMany
    {
        return $this->hasMany(OrganizationEvent::class, 'organization_id', 'organization_id');
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class, 'store_id', 'store_id');
    }

    public function college(): BelongsTo
    {
        return $this->belongsTo(College::class, 'college_id', 'college_id');
    }
}
