<?php

namespace App\Http\Controllers\Frontend\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Comment;

class CommentController extends Controller
{
    public function storeComment(Request $request) {
        $input = $request->all();
        $comment = new Comment;
        $comment->user_id = Auth::id();
        $comment->blog_id = $input['blog_id'];
        $comment->comment = $input['comment'];
        $comment->save();
        
    }
}
