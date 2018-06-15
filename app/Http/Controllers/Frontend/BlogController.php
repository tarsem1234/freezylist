<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    
    public function index()
    {
        $blogs = Blog::skip(0)->take(10)->latest()->get();
//        dump($blogs->toArray());
        $count = 10;
        return view('frontend.blog.index', compact('blogs','count'));
    }

    public function loadMoreBlogs($count) {
        
        $count = $count+10;
        $blogs = Blog::take($count)->latest()->get();
        
        return response()->json($blogs, $count);
        
    }
    public function signleBlog()
    {
        return view('frontend.blog.single');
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
        $blog = Blog::where('slug',$slug)->with('comments')->first();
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
