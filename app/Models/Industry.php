<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Industry extends Model
{
     protected $table = "industries";

     public function services() {
        return $this->hasMany('App\Models\Service');
    }
}
