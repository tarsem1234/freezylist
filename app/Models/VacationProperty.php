<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VacationProperty extends Model
{
    protected $table = "vacation_properties";

    public function image()
    {
        return $this->hasOne('App\Models\VacationImage');
    }
    public function availableWeaks()
    {
        return $this->hasMany('App\Models\VacationAvailableCheckin');
    }
}