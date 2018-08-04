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
//        dump($aboutUs->toArray());

        return view('frontend.pages.about_us', compact('page'));
    }
    public function corporate()
    {
        $page = Page::where('title','Corporate')->first();
//        dump($aboutUs->toArray());

        return view('frontend.pages.corporate', compact('page'));
    }
    public function termOfUse()
    {
        $page = Page::where('title','Term of Use & Limited Liability')->first();
//        dump($aboutUs->toArray());

        return view('frontend.pages.terms', compact('page'));
    }
    public function privacyPolicy()
    {
        $page = Page::where('title','Privacy')->first();
//        dump($page->toArray());

        return view('frontend.pages.privacy_policy', compact('page'));
    }
    public function eSign()
    {
        $page = Page::where('title','E-Sign Act Disclosure')->first();
//        dump($page->toArray());

        return view('frontend.pages.e-sign_act_disclosure', compact('page'));
    }
    public function help()
    {
        $page = Page::where('title','Help')->first();
//        dump($aboutUs->toArray());

        return view('frontend.pages.help', compact('page'));
    }
    public function documentPortal()
    {
        return view('frontend.pages.document_portal');
    }
    public function rentalProcess()
    {
        $page = Page::where('title','Rental Process')->first();

        return view('frontend.pages.rental_process', compact('page'));
    }
}