<?php

namespace App\Http\Controllers\Frontend\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Comment;

class CommentController extends Controller
{

    public function storeComment(Request $request)
    {
        $comment          = new Comment;
        $comment->user_id = Auth::id();
        $comment->blog_id = $request->blog_id;
        $comment->comment = $request->comment;

        if ($comment->save()) {

            return redirect()->back()->with('flash_success',
                    'Message sent successfully.');
        }
        return redirect()->back()->with('flash_warning', 'Message not sent.');
    }
}