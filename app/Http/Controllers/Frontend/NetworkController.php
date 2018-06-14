<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\State;
use App\Models\Network;
use App\Models\Access\User\User;
use Auth;

class NetworkController extends Controller
{

    public function networkSearch()
    {
        $states = state::get();

        return view('frontend.network_portal.search', compact('states'));
    }

    public function searchedNetwork(Request $request)
    {
        $states            = state::get();
//        dd($request->all());
        //get current user ip adress
        $ip                = \Request::ip();
        $data              = \Location::get($ip);
//        dd($data->latitude);
//        dd($data->longitude);
        $loggedInLatitude  = 40.727504;
        $loggedInLongitude = -73.980065;

        if ($request->radius) {
            $radius = $request->radius;
        } else {
            $radius = 10;
        }
        $haversine = "( 6371 * acos(cos(radians($loggedInLatitude)) * cos(radians(latitude))
                * cos(radians(longitude) - radians($loggedInLongitude)) + sin(radians($loggedInLatitude))
                * sin(radians(latitude))))";

        $search = new User();

        $search = $search->selectRaw("id,city,zip_code,county,state_id, {$haversine} AS distance")
            ->whereRaw("{$haversine} < ?", [$radius]);

        if ($request->state) {
            $search = $search->where('state_id', $request->state);
        }
        if ($request->type) {
            $search = $search->where('property_type',
                config('constant.inverse_property_type.'.$request['type']));
        }
        if ($request->userfor == config('constant.user_type.3')) {
            if ($request->name) {
                $search = $search->where('zip_code', 'LIKE',
                        '%'.$request->name.'%')->orWhere(function($query) use($request) {
                    $query->whereHas('user_profile',
                        function($query1) use($request) {
                        $query1->where('full_name', 'LIKE',
                            '%'.$request->name.'%');
                    })->orWhereHas('business_profile',
                        function($query2) use($request) {
                        $query2->where('company_name', 'LIKE',
                            '%'.$request->name.'%');
                    });
                });
            }
        }
        if ($request->industry && $request->userfor == config('constant.user_type.2')) {
            $search = $search->with(['business_profile' => function($query) use($request) {
                    $query->where('industry_id', 'LIKE',
                        '%'.$request->industry.'%');
                }]);
        }
//        if ($request->service && $request->userfor == config('constant.user_type.2')) {
//            $search = $search->with(['business_profile.industry'=>function($query) use($request){
//                $query->where('service_id', 'LIKE', '%'.$request->industry.'%');
//            }]);
//        }

        $search = $search->with('user_profile', 'business_profile')->latest()->get();
//        dd($search->toArray());

        return view('frontend.network_portal.search',
            compact('states', 'search'));
    }

    public function userDetails($id)
    {
        if (Auth::check()) {

            $user = User::where('id', $id)->with('business_profile',
                        'profile_image', 'lerning_points')
                    ->with(['user_profile' => function($query) {
                            $query->with('user_interests');
                        }])->first();
//        dd($user->toArray());
            return view('frontend.network_portal.user_details', compact('user'));
        }
    }

    public function requestSent($id)
    {
        if (Auth::id() != $id) {
            $exists = Network::where('from_user_id', Auth::id())->where('to_user_id',
                    $id)->first();
            if (Auth::check() && empty($exists)) {

                $sentRequest = new Network();

                $sentRequest->from_user_id = Auth::id();
                $sentRequest->to_user_id   = $id;
                $sentRequest->status       = config('constant.inverse_offer_status.pending');

                if ($sentRequest->save()) {

                    return redirect()->back()->withFlashSuccess('Add request sent successfully.');
                }
//        dd($user->toArray());
            }
        }
        return redirect()->back()->withFlashSuccess('Request already sent.');
    }

    public function receivedRequests()
    {
        if (Auth::check()) {

            $requests = Network::where('to_user_id', Auth::id())->get();

//        dd($requests->toArray());
            return view('frontend.network_portal.recieved_requests', compact('$requests'));
        }
        return redirect()->back()->withFlashSuccess('Request already sent.');
    }
}