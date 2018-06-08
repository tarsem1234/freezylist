<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProfileImage extends Model
{
    use SoftDeletes;
    protected $table = "profile_images";

    public function user()
    {
        return $this->belongsTo('App\Models\Access\User\User');
    }
}