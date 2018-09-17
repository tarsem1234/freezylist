<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Forum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ForumController extends Controller
{

    public function index()
    {
        $forums = Forum::with('replies')->latest()->paginate(config('constant.pagination_count'));
//        dump($forums->toArray());

        return view('frontend.forum.index', compact('forums'));
    }

    public function create()
    {
        return view('frontend.forum.create');
    }

    public function store(Request $request)
    {
        $this->validate($request,
            [
            'forum_topic' => 'required',
            'forum_detail' => 'required',
        ]);


        $input = $request->all();

        $forum          = new Forum;
        $forum->user_id = Auth::id();
        $forum->topic   = $input['forum_topic'];
        $forum->detail  = $input['forum_detail'];
        $forum->save();

        return redirect()->route('frontend.forums.index')->with(['flash_success' => 'Forum saved successfully']);
    }

    public function show($id)
    {
        $forum = Forum::where('id', $id)->with('replies')->first();
        dump($forum->toArray());
////        Forum $forum
//        $view_id = $forum->views;
//        $view_id++;
//        Forum::where('id', $view_id)->update(['views' => $view_id]);
//        $forumDetails = Forum::where('id', $view_id)->with('replies')->first();
//
//        dump($forumDetails);

        return view('frontend.forum.show', compact('forumDetails'));
    }

    public function edit(Forum $forum)
    {
        $forumDetails = Forum::where('id', $forum->id)->first();
        dump($forumDetails->toArray());
        return view('frontend.forum.create', compact('forumDetails'));
    }

    public function update(Request $request, Forum $forum)
    {
        $this->validate($request,
            [
            'forum_topic' => 'required',
            'forum_detail' => 'required',
        ]);
        $input = $request->all();
        Forum::where('id', $forum->id)->update(['topic' => $input['forum_topic'],
            'detail' => $input['forum_detail']]);
        return redirect()->route('forntend.user.forums.index');
    }

    public function destroy(Forum $forum)
    {
        Forum::where('id', $forum->id)->delete();
        return redirect()->route('forntend.user.forums.index');
    }

    public function loadMoreForums($count)
    {

        $count  = $count + 10;
        $forums = Forum::all()->take($count);
        dd($forums);
        return response()->json($forums, $count);
    }

    public function forumRepliesShow($id)
    {

        if ($id) {
            $forum = Forum::where('id', $id)->with(['replies' => function($query1) {
                        $query1->latest()->with(['user' => function($que) {
                                $que->with('user_profile', 'business_profile');
                            }]);
                    }, 'user' => function($query2) {
                        $query2->with('user_profile', 'business_profile');
                    }])->first();
//        $forum = Forum::where('id',$id)->with(['replies.user'=>function($query1){
//            $query1->with('user_profile','business_profile');
//        },'user'=>function($query2){
//            $query2->with('user_profile','business_profile');
//        }])->first();
//        dd($forum->toArray());

            return view('frontend.forum.forum_replies', ['forum' => $forum]);
        }
    }
}