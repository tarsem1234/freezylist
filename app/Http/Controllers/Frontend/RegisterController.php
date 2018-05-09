<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UserProfile;
use App\Models\BusinessProfile;
use App\Models\UserInterest;
use App\Models\State;
use App\Models\Industry;
use App\Models\Service;
use App\Models\SubscribeServices;
use App\Models\Access\User\User;
use App\Notifications\Frontend\Auth\UserNeedsConfirmation;
use App\Http\Requests\Frontend\RegisterRequest;

/**
 * Class LanguageController.
 */
class RegisterController extends Controller
{

    /**
     * @param $lang
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function userCreate()
    {
        return view('frontend.userRegister.userCreate');
    }

    public function businessCreate()
    {
        $industries = Industry::get();

        return view('frontend.userRegister.businessCreate',
            ['industries' => $industries]);
    }

    public function businessServices(Request $request)
    {
        $services = Service::where('industry_id', $request->industry_id)->get();
        $services = view('frontend.userRegister.appendServices',
            compact('services'))->render();

        return response(['success' => true, 'services' => $services], 200);
    }

    public function userstore(RegisterRequest $request)
    {

//        dd($request->all());
//        $a = Industry::with('services')->get();
//        dd($request->all());
//        $validState = State::where('state', '=', $request->state)->first();
//        if ($validState === null) {
//            
//        }

        if ($request->user_type == config('constant.user_type.2') || $request->user_type
            == config('constant.user_type.3')) {

            $data = $request->all();

            if (!empty($data['state'])) {
                $checkState = State::where('state', $data['state'])->first();
//                if(!($checkState)){
//                    $state = new State();
//                    $state->postal =  $data['postal'];
//                    $state->state =  $data['state'];
//                    $state->save();
//                }
            }
//            dd($checkState);

            $user                    = new User();
            $user->email             = $data['email'];
            $user->password          = bcrypt($data['password']);
            $user->confirmation_code = md5(uniqid(mt_rand(), true));
            $user->state_id          = $checkState->id;
            $user->county            = $data['county'];
            $user->city              = $data['city'];
            $user->zip_code          = $data['zip_code'];
            $user->phone_no          = $data['phone_no'];
            $user->confirmed         = config('access.users.confirm_email') ? 0 : 1;

            if ($user->save()) {

                $user->notify(new UserNeedsConfirmation($user->confirmation_code));

                $userProfile = new UserProfile;
                if ($request->user_type == config('constant.user_type.3')) {
                    $user->attachRole(config('constant.inverse_user_type.user'));

                    $fullName = implode(' ', $request->full_name);

                    $userProfile->user_id       = $user->id;
                    $userProfile->name          = $data['name'];
                    $userProfile->share_profile = config('constant.inverse_share_profile.'.$data['share_profile']);
                    $userProfile->loan_status   = config('constant.inverse_loan_status.'.$data['loan_status']);
                    $userProfile->full_name     = $fullName;
//                    $user->electronic_signature = $data['phone_no'];
//                    $user->secure_code = $data['phone_no'];
                    if ($userProfile->save()) {

                    }

                    foreach ($data['interest'] as $interest) {
                        $userInterest = new UserInterest();

                        $userInterest->user_profile_id = $userProfile->id;
                        $userInterest->interest_type   = config('constant.inverse_interests.'.$interest);
                        $userInterest->save();
                    }
                    return redirect()->route('frontend.auth.index')->with('flash_success',
                            'User profile successfully saved. Please confirm your account via email. Thank You.');
                }

                if ($request->user_type == config('constant.user_type.2')) {

                    $user->attachRole(config('constant.inverse_user_type.business'));

                    $businessProfile                  = new BusinessProfile();
                    $businessProfile->user_id         = $user->id;
                    $businessProfile->company_name    = $data['company_name'];
                    $businessProfile->company_address = $data['company_address'];
                    $businessProfile->company_website = $data['company_website'];
                    $businessProfile->industry_id     = $data['industry'];
                    $businessProfile->area_of_service = $data['area_of_service'];

                    $businessProfile->save();

                    foreach ($data['services'] as $service) {
                        $subscribeServices             = new SubscribeServices;
                        $subscribeServices->service_id = $service;
                        $subscribeServices->user_id    = $user->id;
                        $subscribeServices->save();
                    }
                    return redirect()->route('frontend.auth.index')->with('flash_success',
                            'Business profile successfully saved. Please confirm your account via email. Thank You.');
                }
            } else {

                return redirect()->route('frontend.vacationCreate')->with('flash_danger',
                        'Profile not saved.');
            }
        }

        return view('frontend.userRegister.UserCreate')->with('flash_danger',
                'Enter data correctly.');
    }
}