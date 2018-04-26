<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;
use App\Http\Requests\Backend\Blog\StoreBlogPost;
use Carbon\Carbon;
use Storage;

//use Illuminate\Support\Facades\Storage;



class BlogController extends Controller {

    public function index() {
        $blogs = Blog::all();
        return view('backend.blog.index', compact('blogs'));
    }

    public function create() {
        return view('backend.blog.create');
    }

    public function store(StoreBlogPost $request) {
        $input = $request->all();

        if ((strpos($input['blog_title'], '"'))) {
            return back()->withFlashDanger(trans('alerts.blog.createFailed'));
        }

        $slug = strtolower($input['blog_title']);
        $slug = str_replace(' ', '-', $slug);
        $slug = preg_replace('/[^A-Za-z0-9\-]/', '', $slug);

        if ($slug == '') {
            return back()->withFlashDanger(trans('alerts.blog.createFailed'));
        } else {
            $checkSlug = Blog::where('slug', $slug)->count();

            if ($checkSlug == 0) {
                $timestamp = str_replace([' ', ':'], '-', Carbon::now()->toDateTimeString());
                $document = Storage::disk('public')->put($timestamp, $input['blog_image']);
                $blog = new Blog;
                $blog->title = $input['blog_title'];
                $blog->slug = $slug;
                $blog->description = $input['blog_description'];
                $blog->content = $input['blog_content'];
                $blog->image = $document;
                if ($blog->save()) {
                    return redirect()->route('admin.blogs.index')->withFlashSucess(trans('alerts.blog.created'));
                }
                return redirect()->route('admin.blogs.index')->withFlashDanger(trans('alerts.blog.createFailed'));
            }
        }
    }

    public function show(Blog $blog) {
        return view('backend.blog.show', compact('blog'));
    }

    public function edit(Blog $blog) {
        return view('backend.blog.create', compact('blog'));
    }

    public function update(Request $request, Blog $blog) {
        $this->validate($request, [
            'blog_title'           => 'required',
            'blog_description'     => 'required',
            'blog_content'         => 'required',
        ]);
        $input = $request->all();
        $input['title'] = $request->blog_title;
        $input['description'] = $request->blog_description;
        $input['content'] = $request->blog_content;
        if (isset($request->blog_image)) {
            $timestamp = str_replace([' ', ':'], '-', Carbon::now()->toDateTimeString());
            $document = Storage::disk('public')->put($timestamp, $input['blog_image']);
            $input['blog_image'] = $document;
        }
        if (Blog::where('id', $blog->id)->update($input)) {

            return redirect()->route('admin.blogs.index')->withFlashSucess(trans('alerts.blog.updated'));
        }
        return back()->withFlashDanger(trans('alerts.blog.updateFailed'));
    }

    public function destroy(Blog $blog) {
        
        if (Blog::where('id', $blog->id)->delete()) {
            return back()->withFlashSucess(trans('alerts.blog.deleted'));
        }
        return back()->withFlashDanger(trans('alerts.blog.deleteFailed'));
    }

}
