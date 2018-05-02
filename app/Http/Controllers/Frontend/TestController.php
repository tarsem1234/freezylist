<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UserProfile;
use App\Models\BusinessProfile;
use App\Models\UserInterest;
use App\Models\State;
use App\Http\Requests\Frontend\TestUserRequest;

/**
 * Class LanguageController.
 */
class TestController extends Controller
{

    /**
     * @param $lang
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function testUserCreate()
    {
        return view('test.dummyUserCreate');
    }

    public function testBusinessCreate()
    {
        return view('test.dummyBusinessCreate');
    }

    public function testUserstore(TestUserRequest $request)
    {

        dd($request->all());

//        $validState = State::where('state', '=', $request->state)->first();
//        if ($validState === null) {
//            
//        }

        if ($request->user_type == config('constant.user_type.0') || $request->user_type
            == config('constant.user_type.1')) {

            $data = $request->all();

            $user           = new User();
            $user->email    = $data['email'];
            $user->password = bcrypt($data['password']);
            $user->state    = $data['state'];
            $user->country  = $data['country'];
            $user->city     = $data['city'];
            $user->zip_code = $data['zip_code'];
            $user->phone_no = $data['phone_no'];

            if ($user->save()) {
                $userProfile = new UserProfile;
                if ($request->user_type == config('constant.user_type.0')) {
                    $fullName = collect();
                    foreach ($data['full_name'] as $name) {
                        $full_name = $full_name->merge($name);
                    }

                    $userProfile->user_id       = $user->id;
                    $userProfile->name          = $data['name'];
                    $userProfile->share_profile = config('constant.share_profile.'.$data['share_profile']);
                    $userProfile->loan_status   = config('constant.share_profile.'.$data['loan_status']);
                    $userProfile->full_name     = $request->full_name[0].' '.$request->full_name[1].' '.$request->full_name[2];
//                    $user->electronic_signature = $data['phone_no'];
//                    $user->secure_code = $data['phone_no'];
                    $userProfile->save();

                    foreach ($data['interest'] as $interest) {
                        $userInterest = new UserInterest();

                        $userInterest->userProfile   = $userProfile->id;
                        $userInterest->interest_type = config('constant.inverse_interests.'.$interest);
                        $userInterest->save();
                    }
                }

                if ($request->user_type == config('constant.user_type.1')) {

                    $businessProfile                  = new BusinessProfile();
                    $businessProfile->user_id         = $user->id;
                    $businessProfile->company_name    = $data['company_name'];
                    $businessProfile->company_address = $data['company_address'];
                    $businessProfile->company_website = $data['company_website'];
                    $businessProfile->company_name    = $data['company_name'];
                    $businessProfile->industry        = $data['industry'];
                    $businessProfile->service         = $data['service'];
                    $businessProfile->area_of_service = $data['area_of_service'];

                    $businessProfile->save();
                }
            }
        }

        return view('test.dummyUserCreate');
    }
}