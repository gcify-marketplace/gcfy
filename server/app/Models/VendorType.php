<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VendorType extends Model
{
    protected $table = 'vendor_types';

    protected $primaryKey = 'vendor_type_id';

    public $timestamps = false;

    protected $fillable = ['name'];

    /** One vendor type has many vendor profiles (1:M). */
    public function vendorProfiles(): HasMany
    {
        return $this->hasMany(VendorProfile::class, 'vendor_type_id', 'vendor_type_id');
    }
}
