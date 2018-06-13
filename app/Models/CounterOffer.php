<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CounterOffer extends Model
{

    use SoftDeletes;
    protected $table = "counter_offers";

    public function offer()
    {
        return $this->belongsTo('App\Models\Offer');
    }

}