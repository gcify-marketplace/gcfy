<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Campus extends Model
{
    protected $table = 'campuses';

    protected $primaryKey = 'campus_id';

    // The draft's lookup tables have no created_at / updated_at columns.
    public $timestamps = false;

    protected $fillable = ['name'];

    /** One campus has many users (1:M through users.campus_id). */
    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'campus_id', 'campus_id');
    }
}
