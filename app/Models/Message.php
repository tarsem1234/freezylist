<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Auth;

class Message extends Model {

    use SoftDeletes;

    protected $table = "messages";

    public function fromUser() {
        return $this->belongsTo('App\Models\Access\User\User', $this->user_id === Auth::id() ? 'user_id' : 'to_user_id');
    }

    public function fromUserInbox() {
        return $this->belongsTo('App\Models\Access\User\User', 'user_id');
    }

}
