<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
     protected $table = "services";

     public function industry() {
        return $this->belongsTo('App\Models\Industry');
    }
}
