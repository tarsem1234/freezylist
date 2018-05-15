<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentListing extends Model
{
    protected $table = "document_lists";

    public function state() {
        return $this->belongsTo('App\Models\State');
    }
}
