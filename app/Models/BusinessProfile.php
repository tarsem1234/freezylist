<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BusinessProfile extends Model
{

    use SoftDeletes;
    protected $table = "business_profiles";

    public function user()
    {
        return $this->belongsTo('App\Models\Access\User\User');
    }

    public function industry()
    {
        return $this->hasOne('App\Models\Industry');
    }
}