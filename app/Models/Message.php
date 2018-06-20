<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Message extends Model
{

    use SoftDeletes;
    protected $table = "messages";

//    public function business_profile()
//    {
//        return $this->belongsTo('App\Models\BusinessProfile');
//    }
}