<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SellerQuestionnaire extends Model
{
    use SoftDeletes;
    
    protected $table = "questions_seller";
    
//    public function comments() {
//        return $this->hasMany('App\Models\Comment');
//    }
}
