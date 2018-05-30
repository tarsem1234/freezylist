<?php

namespace App\Models\Backend;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CategorySessionQuestion extends Model
{
    use SoftDeletes;

    protected $table = 'category_session_questions';

    public function session()
    {
        return $this->belongsTo('App\Models\Backend\CategorySession');
    }
    public function options()
    {
        return $this->hasMany('App\Models\Backend\CategorySessionQuestionOption');
    }
}
