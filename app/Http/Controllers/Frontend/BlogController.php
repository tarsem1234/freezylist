<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    
    public function index()
    {
        $blogs = Blog::latest()->get()->take(10);
        $count = 10;
        return view('frontend.blog.index', compact('blogs','count'));
    }

    public function loadMoreBlogs($count) {
        
        $count = $count+10;
        $blogs = Blog::latest()->get()->take($count);
        return response()->json($blogs, $count);
        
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
