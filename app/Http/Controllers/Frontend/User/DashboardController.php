<?php

namespace App\Http\Controllers\Frontend\User;

use App\Http\Controllers\Controller;
use App\Models\Access\User\User;
use App\Models\State;
use App\Models\City;
use App\Models\County;

/**
 * Class DashboardController.
 */
class DashboardController extends Controller
{

    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index()
    {

//        $user = access()->user();
//        dd($user);

        return view('frontend.user.dashboard');
    }

    public function profileEdit($id)
    {
        $user = User::where('id', $id)->where(function($query) {
                $query->whereHas('user_profile')->orWhereHas('business_profile');
            })->with(['user_profile' => function($q) {
                    $q->with('user_interests');
                }])->with('business_profile')->first();

        $state   = State::where('id', $user->state_id)->first();
        $allStates   = State::get();
        $cities   = City::get();
        $counties   = County::get();

//        dd($user->toArray());
        return view('frontend.user.profile_edit')->with(compact('allStates','user','state','cities','counties'));
    }

    public function profileUpdate(Request $request)
    {
        dd($request->all());

        return view('frontend.user.profile_edit', ['user' => $user]);
    }
}