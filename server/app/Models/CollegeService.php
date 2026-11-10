<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Table college_services (Part B of Jarell's database/schema/gcfy.sql).
 * Services shown on organization pages, per college.
 */
class CollegeService extends Model
{
    protected $table = 'college_services';

    protected $primaryKey = 'service_id';

    // No updated_at column; created/sent/saved times are filled by the database DEFAULT CURRENT_TIMESTAMP.
    public $timestamps = false;

    protected $fillable = ['college_id', 'name'];

    public function college(): BelongsTo
    {
        return $this->belongsTo(College::class, 'college_id', 'college_id');
    }
}
