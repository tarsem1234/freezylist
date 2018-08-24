<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Message extends Model {

    use SoftDeletes;

    protected $table = "messages";

    public function fromUser() {
        return $this->belongsTo(Access\User\User::class, 'to_user_id');
    }

}
