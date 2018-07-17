<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AutoEmailLog extends Model
{
    use SoftDeletes;
    
    protected $table = "auto_email_logs";
    
//    public function comments() {
//        return $this->hasMany('App\Models\Comment');
//    }
}
