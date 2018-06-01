<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Backend\CategorySession;
use App\Models\Backend\Category;

class LearningCenterController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $categories = Category::latest()->get();

        return view('frontend.learning_center.learning_center',
            ['categories' => $categories]);
    }

    public function learningTopic($id)
    {
        if ($id) {
            $sessions   = CategorySession::where('category_id', $id)
                    ->whereHas('category')->whereHas('questions.options')
                    ->with('category')->with('questions.options')->latest()->get();
            $category   = Category::find($id);
            $categories = Category::latest()->get();
//            dd($sessions->toArray());

            return view('frontend.learning_center.learning_topic',
                ['category' => $category, 'categories' => $categories, 'sessions' => $sessions]);
        }
        return redirect()->back()->with('flash_success', 'Session not found.');
    }

    public function learningSession($id)
    {
        $page  = 1;
        $limit = per_page_search_limit();
        $skip  = ($page * $limit) - $limit;

        if ($id) {
            $session = CategorySession::where('id', $id)->whereHas('category')
                    ->whereHas('questions.options')->with('category')
                    ->with(['questions' => function($query) use($skip, $limit) {
                            $query->skip($skip)->take($limit)->with('options');
                        }])->first();


//        dd($session->toArray());
            return view('frontend.learning_center.learning_session',
                ['session' => $session]);
        }
        return redirect()->back()->with('flash_success', 'Session not found.');
    }

    public function submitAnswer(Request $request)
    {
        dd($request->all());
    }
}