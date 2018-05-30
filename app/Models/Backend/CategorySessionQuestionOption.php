<?php

namespace App\Models\Backend;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CategorySessionQuestionOption extends Model
{
    use SoftDeletes;

    protected $table = 'category_session_question_options';

    public function sessionQuestion()
    {
        return $this->belongsTo('App\Models\Backend\CategorySessionQuestion');
    }
}
