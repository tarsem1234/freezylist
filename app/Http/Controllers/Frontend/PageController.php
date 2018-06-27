<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Page;

class PageController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
//    public function index()
//    {
//        $pages = Page::latest()->get();
//
//        return view('backend.pages.index', ['pages' => $pages]);
//    }


    public function getPage($slug)
    {
        $page = Page::where('slug', $slug)->first();

        return view('frontend.information', compact('page'));
    }
    public function aboutUs()
    {
        $page = Page::where('title','About Us')->first();
//        dump($page->toArray());
        return view('frontend.about_us.index', compact('page'));
    }
}