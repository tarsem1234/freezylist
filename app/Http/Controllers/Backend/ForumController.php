<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Forum;
use Illuminate\Http\Request;

class ForumController extends Controller
{

    public function index()
    {
        $forums = Forum::latest()->get();
        return view('backend.forum.index', compact('forums'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show(Forum $forum)
    {
        $forumDetails = Forum::where('id', $forum->id)->with('replies')->first();
        return view('backend.forum.show', compact('forumDetails'));
    }

    public function edit($id)
    {
        //
    }

    public function update(Request $request, $id)
    {
        //
    }

    public function destroy(Forum $forum)
    {
        if(Forum::where('id', $forum->id)->delete()) {
            return response()->json(['success'=>true, 'message'=>'Forum deleted successfully'],200);
//            return back()->withFlashSucess(trans('alerts.forum.deleted'));
        }
            return response()->json(['success'=>true, 'message'=>'Forum deletion failed'],500);
//        return back()->withFlashDanger(trans('alerts.forum.deleteFailed'));
    }
}
