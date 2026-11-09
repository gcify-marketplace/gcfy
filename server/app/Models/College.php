<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class College extends Model
{
    protected $table = 'colleges';

    protected $primaryKey = 'college_id';

    public $timestamps = false;

    protected $fillable = ['code', 'name', 'description', 'banner_path'];

    /** One college has many departments (1:M through departments.college_id). */
    public function departments(): HasMany
    {
        return $this->hasMany(Department::class, 'college_id', 'college_id');
    }
}
