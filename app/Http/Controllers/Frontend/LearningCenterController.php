<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Backend\CategorySession;
use App\Models\Backend\Category;
use App\Models\UserLearningSession;
use App\Models\Backend\UserLearningPoint;
use Illuminate\Support\Facades\Auth;

class LearningCenterController extends Controller {

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index() {
        $categories = Category::latest()->get();
        $level = UserLearningSession::getUserLevel(Auth::user());
        return view('frontend.learning_center.learning_center', ['categories' => $categories, 'level' => $level]);
    }

    public function learningTopic($id) {
        if ($id) {
            $sessions = CategorySession::where('category_id', $id)
                            ->whereHas('category')->whereHas('questions.options')
                            ->with('category')->with('questions.options')->latest()->get();
            $category = Category::find($id);
            $categories = Category::latest()->get();
            return view('frontend.learning_center.learning_topic', ['category' => $category, 'categories' => $categories, 'sessions' => $sessions]);
        }
        return redirect()->back()->with('flash_success', 'Session not found.');
    }

    public function learningSession($id) {
        $session = CategorySession::find($id);
        if ($session) {
            $emptySession = ['category_session_id' => $session->id, 'user_id' => Auth::id(), 'status' => 0];
            $userSession = UserLearningSession::where($emptySession)->first();
            if (!$userSession) {
                $emptySession['current_question_id'] = 0;
                $userSession = new UserLearningSession;
                $userSession->fill($emptySession)->save();
            }
            $session = $session->where('id', $id)->with(['questions' => function($query) use($userSession) {
                            $query->where('id', '>', $userSession->current_question_id)->with('options');
                        }])->first();
            return view('frontend.learning_center.learning_session', ['session' => $session]);
        }
        return redirect()->back()->with('flash_success', 'Session not found.');
    }

    public function submitAnswer(Request $request) {
        $session = CategorySession::find($request->get('s_id'));
        if ($session) {
            $learningPoints = Auth::user()->lerning_points()->where('category_session_id', $session->id)->get()->count();
            $emptySession = ['category_session_id' => $session->id, 'user_id' => Auth::id(), 'status' => 0];
            $userSession = UserLearningSession::where($emptySession)->first();
            $userSession->current_question_id = $request->get('q_id');
            $userSession->status = $request->get('save') == 'save' ? 0 : 1;
            $userSession->save();
            if ($request->get('save') == 'finish') {
                $points = new UserLearningPoint;
                $points->category_session_id = $session->id;
                $points->points = $learningPoints == 0 ? $session->points : config('lc_config.next_attempt_points');
                Auth::user()->lerning_points()->save($points);
            }
            return \Response::json(['status' => 'success', 'message' => '']);
        } else {
            return \Response::json(['status' => 'failed', 'message' => 'Session not found. Please try again']);
        }
    }

}
