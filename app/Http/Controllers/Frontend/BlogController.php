<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{

    public function index()
    {
        $blogs = Blog::latest()->paginate(10);

        return view('frontend.blog.index', compact('blogs'));
    }

    public function loadMoreBlogs(Request $request)
    {
//        $limit = 10;
//        $skip  = ($request->page * $limit) - $limit;
//        $allblogs = Blog::get();
//        $count = $allblogs->count();
//        $blogs = Blog::skip($skip)->take($limit)->latest()->get();
        $blogs = Blog::paginate(5);
//
        $blogs = view('frontend.blog.render_blogs', compact('blogs'))->render();
//        $page = $request->page + 1;
        return $blogs;
//        return response()->json(['blogs'=>$blogs, 'count'=>$count],200);
    }

    public function signleBlog($id)
    {
        if ($id) {
            $blog = Blog::where('id', $id)->with(['comments' => function($query) {
                        $query->latest()->with(['user' => function($query1) {
                                $query1->with('user_profile', 'business_profile');
                            }]);
                    }])->first();
            if ($blog) {
//                dd($blog->toArray());
                return view('frontend.blog.single', compact('blog'));
            }
            return redirect()->back()->with('flash_messgae', 'Blog not found');
        }
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show($slug)
    {
        $blog = Blog::where('slug', $slug)->with('comments')->first();
        dump($blog->toArray());
        return view('frontend.blog.show', compact('blog'));
    }

    public function edit(Blog $blog)
    {
        //
    }

    public function update(Request $request, Blog $blog)
    {
        //
    }

    public function destroy(Blog $blog)
    {
        //
    }
}