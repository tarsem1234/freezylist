<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PropertyAvailability extends Model {

    use SoftDeletes;

    public function property() {
        return $this->belongsTo(Property::class);
    }

}
