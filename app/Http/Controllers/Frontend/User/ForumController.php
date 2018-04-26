<?php

namespace App\Http\Controllers\Frontend\User;

use App\Http\Controllers\Controller;
use App\Models\Forum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ForumController extends Controller
{
    
    public function index()
    {
        dd('index');
        $forums = Blog::all()->take(10);
        $count = 10;
        return view('frontend.forum.index', compact('forums','count'));
    }

    public function create()
    {
        return view('frontend.forum.create');
    }

    
    public function store(Request $request)
    {
        $this->validate($request, [
            'forum_topic' => 'required',
            'forum_detail' => 'required',
        ]);


        $input = $request->all();
        
        $forum = new Forum;
        $forum->user_id = Auth::id();
        $forum->topic = $input['forum_topic'];
        $forum->detail = $input['forum_detail'];
        $forum->save();
        dd('yes');
        return redirect()->route('forntend.user.forums.index');
        
    }

    
    public function show(Forum $forum)
    {
        dump($forum->toarray());
        $views = $forum->views;
        $views++;
        Forum::where('id', $forum->id)->update(['views' => $views]);
        $forumDetails = Forum::where('id', $forum->id)->with('replies')->first();
        
        return view('frontend.forum.show', compact('forumDetails'));
        
    }

    
    public function edit(Forum $forum)
    {
        $forumDetails = Forum::where('id', $forum->id)->first();
        return view('frontend.forum.create', compact('forumDetails'));
    }

   
    public function update(Request $request, Forum $forum)
    {
        $this->validate($request, [
            'forum_topic' => 'required',
            'forum_detail' => 'required',
        ]);
        $input = $request->all();
        Forum::where('id', $forum->id)->update(['topic' => $input['forum_topic'], 'detail' => $input['forum_detail']]);
        return redirect()->route('forntend.user.forums.index');
    }

    
    public function destroy(Forum $forum)
    {
        Forum::where('id', $forum->id)->delete();
        return redirect()->route('forntend.user.forums.index');
    }
    
    public function loadMoreForums($count) {
        
        $count = $count+10;
        $forums = Blog::all()->take($count);
        return response()->json($forums, $count);
        
    }
}
