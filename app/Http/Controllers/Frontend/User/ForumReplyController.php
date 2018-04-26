<?php

namespace App\Http\Controllers;

use App\Models\ForumReply;
use Illuminate\Http\Request;

class ForumReplyController extends Controller
{
   
    public function saveForumReply(Request $request)
    {
        $this->validate($request, [
            'forum_reply' => 'required',
        ]);
        
        $input = $request->all();
        $forumReply = new ForumReply;
        $forumReply->user_id = Auth::id();
        $forumReply->forum_id = $input['forum_id'];
        $forumReply->reply = $input['forum_reply'];
        $forumReply->save();
        return redirect()->route('forntend.user.forums.index');
    }

}
