<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\State;
use App\Models\Network;
use App\Models\Access\User\User;
use Auth;
use App\Models\Recommendation;
use App\Models\ZipCode;

class NetworkController extends Controller
{

    public function socialNetwork()
    {
        $states = state::get();
        $request = null;
        return view('frontend.network_portal.social', compact('states','request'));
    }

    public function supportNetwork()
    {
        $states = state::get();
        $request = null;
        return view('frontend.network_portal.support', compact('states','request'));
    }

    public function searchedSocialNetwork(Request $request)
    {
        return $this->_searchedNetwork($request,config('constant.user_type.3'));
    }

    public function searchedSupportNetwork(Request $request)
    {
        return $this->_searchedNetwork($request,config('constant.user_type.2'));
    }

    private function _searchedNetwork(Request $request, $userType)
    {

//        dd($request->all());
        $states = state::get();
        $haversine=null;
        if($request->latitude && $request->longitude){
            $loggedInLatitude  = $request->latitude;
            $loggedInLongitude = $request->longitude;

            $haversine = "( 6371 * acos(cos(radians($loggedInLatitude)) * cos(radians(latitude))
                    * cos(radians(longitude) - radians($loggedInLongitude)) + sin(radians($loggedInLatitude))
                    * sin(radians(latitude))))";
        }
        $search = User::where('id', '!=',Auth::id())->where('status',1)->where('confirmed',1);

        if ($userType == config('constant.user_type.3')) {
            $search->whereHas('user_profile')
                ->whereHas('roles',function($query) {
                    $query->where('name', config('constant.user_type.3'));
                })->with(['roles', 'user_profile']);;
        } else if ($userType == config('constant.user_type.2')) {
            $search->whereHas('business_profile')
                ->whereHas('roles',function($query) {
                    $query->where('name', config('constant.user_type.2'));
                })->with(['roles', 'business_profile']);
        }

        if ($request->state && !$request->zip && !$request->radius && !$request->name) {
            $search->where('state_id', $request->state);
        }
        if ($request->state && !$request->zip && !$request->radius && $request->name) {
            if ($userType == config('constant.user_type.3')) {
                $search->where('state_id', $request->state)
                    ->whereHas('user_profile',function($query) use($request) {
                    $query->where('full_name', 'LIKE', '%'.$request->name.'%');
                });
            } elseif ($userType == config('constant.user_type.2')) {
                $search->where('state_id', $request->state)
                    ->whereHas('business_profile',function($query) use($request) {
                    $query->where('company_name', 'LIKE', '%'.$request->name.'%');
                });
            }
        }
        if ($request->state && $request->name && $request->zip && !$request->radius) {
            $isZip = ZipCode::where('id',$request->zip)->first();
            if(!$isZip){
                if ($userType == config('constant.user_type.2')) {
                    return view('frontend.network_portal.support',compact('states','request'),['search'=>[]]);
                }
                    return view('frontend.network_portal.social',compact('states','request'),['search'=>[]]);
            }
            if ($userType == config('constant.user_type.3')) {
                $search->where('state_id', $request->state)
                    ->where('zip_code',$isZip->zipcode)
                    ->whereHas('user_profile',function($query) use($request) {
                    $query->where('full_name', 'LIKE', '%'.$request->name.'%');
                });
            } elseif ($userType == config('constant.user_type.2')) {
                $search->where('state_id', $request->state)
                    ->where('zip_code',$isZip->zipcode)
                    ->whereHas('business_profile',function($query) use($request) {
                    $query->where('company_name', 'LIKE', '%'.$request->name.'%');
                });
            }
        }
        if ($request->state && $request->name && $request->zip && $request->radius) {
            $isZip = ZipCode::where('id',$request->zip)->first();
            if(!$isZip){
                if ($userType == config('constant.user_type.2')) {
                    return view('frontend.network_portal.support',compact('states','request'),['search'=>[]]);
                }
                    return view('frontend.network_portal.social',compact('states','request'),['search'=>[]]);
            }
            $search->where('zip_code',$isZip->zipcode);
            if ($userType == config('constant.user_type.3')) {
                $search->whereHas('user_profile',function($query) use($request) {
                    $query->where('full_name', 'LIKE', '%'.$request->name.'%');
                });
            } elseif ($userType == config('constant.user_type.2')) {
                $search->whereHas('business_profile',function($query) use($request) {
                    $query->where('company_name', 'LIKE', '%'.$request->name.'%');
                });
            }
            $search->selectRaw("id,city,zip_code,county,state_id,image, {$haversine} AS distance")
                ->whereRaw("{$haversine} < ?", [$request->radius]);
        }
        if ($request->state && !$request->name && $request->zip && $request->radius) {
            $isZip = ZipCode::where('id',$request->zip)->first();
            if(!$isZip){
                if ($userType == config('constant.user_type.2')) {
                    return view('frontend.network_portal.support',compact('states','request'),['search'=>[]]);
                }
                    return view('frontend.network_portal.social',compact('states','request'),['search'=>[]]);
            }
            $search->where('zip_code',$isZip->zipcode);
            $search->selectRaw("id,city,zip_code,county,state_id,image, {$haversine} AS distance")
                ->whereRaw("{$haversine} < ?", [$request->radius]);
        }
        if ($request->industry) {
            $search->whereHas('business_profile',
                function($query) use($request) {
                $query->where('industry_id', $request->industry);
            });
        }
        $searchResult = $search->latest()->paginate($request->limit);

        if ($userType == config('constant.user_type.3')) {
            return view('frontend.network_portal.social',compact('states','request'))->with(['search'=>$searchResult]);;
        }else{
            return view('frontend.network_portal.support',compact('states','request'))->with(['search'=>$searchResult]);
        }
    }

    public function myNetwork()
    {
        $allAssociates = Network::where(function($query) {
                $query
                ->where('from_user_id', Auth::id())
                ->orWhere('to_user_id', Auth::id());
            })
            ->where('status',
                config('constant.inverse_network_request.accepted'))
            ->get();
        return view('frontend.network_portal.my_network',
            compact('allAssociates'));
    }

    public function userDetails(Request $request, $id)
    {
        if ($id != Auth::id()) {
            $user = User::where('id', $id)
                    ->with('roles', 'business_profile', 'lerning_points')
                    ->with(['user_profile' => function($query) {
                            $query->with('user_interests');
                        }])->first();
            $network = Network::where('from_user_id', Auth::id())
                    ->where('to_user_id', $id)->first();

            $userRating      = $user->ratings()->where('from_user_id',
                    Auth::id())->first();
            $recommended     = Recommendation::where(['user_id' => $id, 'from_user_id' => Auth::id()])->first();
            $recommendations = Recommendation::where(['user_id' => $id])->get()->count();
            return view('frontend.network_portal.user_details',
                compact('user', 'network', 'allowedToRate', 'userRating',
                    'recommended', 'recommendations'));
        }
        return redirect()->back();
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

            $requests = Network::where('to_user_id', Auth::id())->where('status',
                    0)->with(['request_from_user' => function($query) {
                        $query->with('user_profile', 'business_profile');
                    }])->get();

//        dd(Auth::id());
//        dd($requests->toArray());
            return view('frontend.network_portal.recieved_requests',
                compact('requests'));
        }
        return redirect()->back()->withFlashSuccess('Request already sent.');
    }

    public function sentRequests()
    {
        if (Auth::check()) {

            $requests = Network::where('from_user_id', Auth::id())->where('status',
                    0)->with(['request_to_user' => function($query) {
                        $query->with('user_profile', 'business_profile');
                    }])->get();

//        dd($requests->toArray());
            return view('frontend.network_portal.sent_requests',
                compact('requests'));
        }
        return redirect()->back()->withFlashSuccess('Request already sent.');
    }

    public function acceptRequest($id)
    {
        if (Auth::check()) {
            $input['status'] = config('constant.inverse_network_request.accepted');
            if (Network::where('to_user_id', Auth::id())
                    ->where('from_user_id', $id)->update($input)) {
                return redirect()->back()->withFlashSuccess('Request has been accepted successfully');
            }
            return redirect()->back()->withFlashWarning('Request acceptance failed.');
        }
    }

    public function rejectRequest($id)
    {
        if (Auth::check()) {
            if (Network::where('to_user_id', Auth::id())
                    ->where('from_user_id', $id)->forcedelete()) {
                return redirect()->back()->withFlashSuccess('Request deleted successfully');
            }
            return redirect()->back()->withFlashWarning('Request deletion failed.');
        }
    }

    public function cancelRequest($id)
    {
        if (Auth::check()) {
            if (Network::where('from_user_id', Auth::id())
                    ->where('to_user_id', $id)->forcedelete()) {
                return redirect()->back()->withFlashSuccess('Request canceled successfully');
            }
            return redirect()->back()->withFlashWarning('Request cancelation failed.');
        }
    }

    public function deleteConnection($id)
    {
        if (Auth::check() && $id) {
            if (Network::where('id', $id)->forcedelete()) {
                return redirect()->back()->withFlashSuccess('Connection removed successfully');
            }
            return redirect()->back()->withFlashWarning('Connection did not removed.');
        }
    }

    public function profileRating(Request $request)
    {
        if (Auth::check()) {

            $rate = new ProfileRate();

            $rate->from_user_id = Auth::id();
            $rate->to_user_id   = $request->rated_id;
            $rate->rating       = $request->rating;

            if ($rate->save()) {
                return response(['success' => true, 'message' => 'Rated successfully.'],
                    200);
            }
            return response(['success' => false, 'message' => 'Rating failed.'],
                500);
        }
    }

    public function recommendBusiness($userId)
    {
        $user                    = User::find($userId);
        if (!$user && !isset($user->business_profile))
                return redirect()->back()->withFlashDanger('User not found');
        $recommended             = Recommendation::where(['user_id' => $userId, 'from_user_id' => Auth::id()])->first();
        if ($recommended)
                return redirect()->back()->withFlashDanger('You already recommended this');
        $recommend               = new Recommendation;
        $recommend->user_id      = $userId;
        $recommend->from_user_id = Auth::id();
        if ($recommend->save()) {
            $recommended     = Recommendation::where(['user_id' => $userId, 'from_user_id' => Auth::id()])->first();
            $recommendations = Recommendation::where(['user_id' => $userId])->get()->count();

            return response(['recommended' => $recommended, 'recommendations' => $recommendations,
                'success' => true, 'message' => 'Recommended Successfully!!'],
                200);
        }
        return response(['success' => false, 'message' => 'Recommendation failed.'], 500);
    }
}