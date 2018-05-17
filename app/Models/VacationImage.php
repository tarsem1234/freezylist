<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VacationImage extends Model
{
    protected $table = "vacation_images";

    public function vacation_property()
    {
        return $this->belongsTo('App\Models\VacationProperty');
    }
}