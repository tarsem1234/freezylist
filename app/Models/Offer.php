<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Offer extends Model
{

    use SoftDeletes;
    protected $table = "offers";

    public function property()
    {
        return $this->belongsTo('App\Models\Property');
    }

    public function property_owner_user()
    {
        return $this->belongsTo('App\Models\Access\User\User','owner_id');
    }
}