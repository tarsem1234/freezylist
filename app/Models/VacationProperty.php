<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class VacationProperty extends Model
{
    use SoftDeletes;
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