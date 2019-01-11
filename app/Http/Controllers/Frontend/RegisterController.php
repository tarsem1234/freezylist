<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UserProfile;
use App\Models\BusinessProfile;
use App\Models\UserInterest;
use App\Models\State;
use App\Models\County;
use App\Models\ZipCode;
use App\Models\City;
use App\Models\Industry;
use App\Models\Service;
use App\Models\ProfileImage;
use App\Models\SubscribeServices;
use App\Models\Access\User\User;
use App\Notifications\Frontend\Auth\UserNeedsConfirmation;
use App\Http\Requests\Frontend\RegisterRequest;
use App\Http\Requests\Frontend\UpdateRegisterRequest;
use Auth;
use File;
use Illuminate\Support\Facades\Input;
use Hash;

/**
 * Class LanguageController.
 */
class RegisterController extends Controller
{

    public function profile()
    {
        if (Auth::check()) {
            $user = User::where('id', Auth::id())->with('user_profile',
                    'business_profile')->first();
//            dump($user->toArray());

            return view('frontend.userRegister.profile_view', compact('user'));
        }
        return redirect()->route('frontend.auth.login')->with('flash_warning',
                'Please login to view your profile');
    }

    public function userCreate(Request $request)
    {
        $user = false;
        if ($request->time && $request->code) {

            $user = User::where('confirmation_code', $request->code)->where('created_at',
                    $request->time)->first();
            if ($user) {

                return view('frontend.userRegister.userCreate', compact('user'));
            } else {

                return redirect()->route('frontend.auth.login')->with('flash_danger',
                        'Invalid URL.');
            }
        } else {

            return view('frontend.userRegister.userCreate');
        }
    }

    public function businessCreate(Request $request)
    {
        $industries = Industry::get();

        $user = false;
        if ($request->time && $request->code) {

            $user = User::where('confirmation_code', $request->code)->where('created_at',
                    $request->time)->first();
            if ($user) {

                return view('frontend.userRegister.businessCreate',
                    compact('user', 'industries'));
            } else {

                return redirect()->route('frontend.auth.login')->with('flash_danger',
                        'Invalid URL.');
            }
        } else {

            return view('frontend.userRegister.businessCreate',compact('industries'));
        }
    }

    public function businessServices(Request $request)
    {
        $services = Service::where('industry_id', $request->industry_id)->pluck('service','id');
//        $services = view('frontend.userRegister.appendServices',
//            compact('services'))->render();

        return response(['success' => true, 'services' => $services], 200);
    }

    public function userstore(RegisterRequest $request)
    {
        $data = $request->all();

        // update new signer User
        if (isset($data['savedTime'])) {
            $existingUser = User::where('email', $data['email'])->where('created_at',
                    $data['savedTime'])->first();
            if ($existingUser) {
                $this->_updateExistingUser($existingUser, $data);

                return redirect()->route('frontend.index')->with('flash_success',
                        'User profile successfully saved.');
            }
        }

        if ($data['user_type'] == config('constant.user_type.2') || $data['user_type']
            == config('constant.user_type.3')) {

            $checkState              = $this->_checkState($data);   //find if state exists or not
            $user                    = new User();
            $user->email             = $data['email'];
            $user->password          = bcrypt($data['password']);
            $user->confirmation_code = md5(uniqid(mt_rand(), true));
            $user->state_id          = $checkState->id;
            $user->county            = $data['county'];
            $user->city              = $data['city'];
            $user->zip_code          = $data['zip_code'];
            $user->phone_no          = $data['phone_no'];
            $user->longitude         = $data['longitude'];
            $user->latitude          = $data['latitude'];
            $user->confirmed         = config('access.users.confirm_email') ? 0 : 1;

            if ($user->save()) {
                $user->notify(new UserNeedsConfirmation($user->confirmation_code));
                $userProfile = new UserProfile;
                if ($data['user_type'] == config('constant.user_type.3')) {

//                    $fullName = implode(' ', $request->full_name);

                    $userProfile->user_id              = $user->id;
                    $userProfile->full_name            = $data['name'];
                    $userProfile->address              = $data['address'];
                    $userProfile->share_profile        = config('constant.inverse_share_profile.'.$data['share_profile']);
                    $userProfile->loan_status          = config('constant.inverse_loan_status.'.$data['loan_status']);
                    $userProfile->first_name           = $data['first_name'];
                    $userProfile->middle_name          = $data['middle_name'];
                    $userProfile->last_name            = $data['last_name'];
                    $userProfile->electronic_signature = $data['electronic_signature'];
//                    $user->secure_code = $data['phone_no'];
                    if ($userProfile->save()) {

                        $user->attachRole(config('constant.inverse_user_type.User'));   //assign user role

                        foreach ($data['interest'] as $interest) {
                            $userInterest = new UserInterest();

                            $userInterest->user_profile_id = $userProfile->id;
                            $userInterest->interest_type   = config('constant.inverse_interests.'.$interest);
                            $userInterest->save();
                        }

                        return redirect()->route('frontend.index')->with('flash_success',
                                'User profile successfully saved. Please confirm your account via email. Thank You.');
                    }
                }

                if ($data['user_type'] == config('constant.user_type.2')) {
                    $businessProfile                  = new BusinessProfile();
                    $businessProfile->user_id         = $user->id;
                    $businessProfile->company_name    = $data['company_name'];
                    $businessProfile->company_address = $data['company_address'];
                    $businessProfile->company_website = $data['company_website'];
                    $businessProfile->industry_id     = $data['industry'];
                    $businessProfile->area_of_service = config('constant.inverse_area_of_service.'.$data['area_of_service']);

                    if ($businessProfile->save()) {

                        $user->attachRole(config('constant.inverse_user_type.Business'));   //assign business role

                        if ($data['services']) {
                            foreach ($data['services'] as $service) {
                                $subscribeServices             = new SubscribeServices;
                                $subscribeServices->service_id = $service;
                                $subscribeServices->user_id    = $user->id;
                                $subscribeServices->save();
                            }
                        }
                        return redirect()->route('frontend.index')->with('flash_success',
                                'Business profile successfully saved. Please confirm your account via email. Thank You.');
                    }
                }
            } else {

                return redirect()->route('frontend.vacationCreate')->with('flash_danger',
                        'Profile not saved.');
            }
        }

        return view('frontend.userRegister.UserCreate')->with('flash_danger',
                'Enter data correctly.');
    }

    private function _checkState($data)
    {
        $checkState = State::where('state', $data['state'])->first();

        if (!$checkState) {
            return redirect()->route('frontend.rentCreate')->with('flash_danger',
                    'State not found.');
        }

        return $checkState;
    }

    private function _updateExistingUser($existingUser, $data)
    {
        $checkState                 = $this->_checkState($data);   //find if state exists or not
//        $input['email']             = $data['email'];
        $input['password']          = bcrypt($data['password']);
        $input['state_id']          = $checkState->id;
        $input['confirmation_code'] = $data['code'];
        $input['county']            = $data['county'];
        $input['city']              = $data['city'];
        $input['phone_no']          = $data['phone_no'];
        $input['zip_code']          = $data['zip_code'];
        $input['status']            = 1;
        $input['confirmed']         = 1;

        if (User::where('email', $data['email'])->where('created_at',
                $data['savedTime'])->update($input)) {
            $userProfile                       = new UserProfile();
            $userProfile->user_id              = $existingUser->id;
            $userProfile->full_name            = $data['name'];
            $userProfile->address              = $data['address'];
            $userProfile->share_profile        = config('constant.inverse_share_profile.'.$data['share_profile']);
            $userProfile->loan_status          = config('constant.inverse_loan_status.'.$data['loan_status']);
            $userProfile->first_name           = $data['first_name'];
            $userProfile->middle_name          = $data['middle_name'];
            $userProfile->last_name            = $data['last_name'];
            $userProfile->electronic_signature = $data['electronic_signature'];

            if ($userProfile->save()) {
                foreach ($data['interest'] as $interest) {
                    $userInterest                  = new UserInterest();
                    $userInterest->user_profile_id = $userProfile->id;
                    $userInterest->interest_type   = config('constant.inverse_interests.'.$interest);
                    $userInterest->save();
                }
            }
        }
    }

    public function profileEdit($id)
    {
        $user = User::where('id', Auth::id())->with(['user_profile' => function($q) {
                    $q->with('user_interests');
                }])->with(['business_profile','subscribeServices'])->first();
        $state = State::where('id', $user->state_id)->first();
        $counties= County::where('state_id', $user->state_id)->orderBy('county','asc')->get();
        if ($user->business_profile) {
            $industry      = Industry::where('id',$user->business_profile->industry_id)->whereHas('services')->with('services')->first();
            $allIndustries = Industry::get();
        }
//        dump($user->toArray());
//        dump($allIndustries->toArray());
//        dd($industry->toArray());
        return view('frontend.user.profile_edit')->with(compact('user', 'state',
                    'allIndustries', 'industry','counties'));
    }

    public function profileUpdate(UpdateRegisterRequest $request)
    {
//        dd($request->all());
        $data       = $request->all();
        $checkState = State::where('state', $data['state'])->first();

        if (!$checkState) {
            return redirect()->back()->with('flash_danger', 'State not found.');
        }

        if ($data['password'] && $data['password_confirmation']) {
            $this->validate($request,
                [
                'password' => 'required|min:6|confirmed',
            ]);
            $input['password'] = bcrypt($data['password']);
        }

        $input['zip_code'] = $data['zip_code'];
        $input['county']   = $data['county'];
        $input['city']     = $data['city'];
        $input['phone_no'] = $data['phone_no'];

        if (User::where('id', Auth::id())->update($input)) {

            if ($data['user_type'] == config('constant.user_type.3')) {

                $loggedInUser = User::where('id', Auth::id())->with('user_profile')->first();

                $userInput['full_name']            = $data['name'];
                $userInput['address']              = $data['address'];
                $userInput['share_profile']        = config('constant.inverse_share_profile.'.$data['share_profile']);
                $userInput['loan_status']          = config('constant.inverse_loan_status.'.$data['loan_status']);
                $userInput['first_name']           = $data['first_name'];
                $userInput['middle_name']          = $data['middle_name'];
                $userInput['last_name']            = $data['last_name'];
                $userInput['electronic_signature'] = $data['electronic_signature'];

                if (UserProfile::where('id', $loggedInUser->user_profile->id)->update($userInput)) {

                    $ifInterestExist = UserInterest::where('user_profile_id',
                            $loggedInUser->user_profile->id)->forcedelete();
                    foreach ($data['interest'] as $interest) {
                        $userInterest = new UserInterest();

                        $userInterest->user_profile_id = $loggedInUser->user_profile->id;
                        $userInterest->interest_type   = config('constant.inverse_interests.'.$interest);
                        $userInterest->save();
                    }

                    return redirect()->route('frontend.user.dashboard')->with('flash_success',
                            'User updated successfully.');
                }
            }

            if ($data['user_type'] == config('constant.user_type.2')) {

                $loggedInUser = User::where('id', Auth::id())->with('business_profile')->first();

                $businessInput['company_name']    = $data['company_name'];
                $businessInput['company_address'] = $data['company_address'];
                $businessInput['company_website'] = $data['company_website'];
                $businessInput['industry_id']     = $data['industry'];
                $businessInput['area_of_service'] = $data['area_of_service'];

                if (BusinessProfile::where('id',
                        $loggedInUser->business_profile->id)->update($businessInput)) {
                    if ($data['services']) {
                        foreach ($data['services'] as $service) {
                            SubscribeServices::where('user_id',Auth::id())->where('service_id', $service)->forcedelete();
                            $subscribeServices             = new SubscribeServices;
                            $subscribeServices->service_id = $service;
                            $subscribeServices->user_id    = Auth::id();
                            $subscribeServices->save();
                        }
                    }

                    return redirect()->route('frontend.user.dashboard')->with('flash_success',
                            'User updated successfully.');
                }
            }
        }

        return view('frontend.user.profile_edit', ['user' => $user]);
    }

    public function profileImage(Request $request)
    {
        $this->validate($request,
            [
            'profile_image' => 'required|mimes:jpeg,jpg,png|max:1000',
        ]);
        if ($request->hasFile('profile_image')) {

            $user = User::where('id', Auth::id())->first();
            File::delete(storage_path(config('constant.profile_images_path') . Auth::id() . '/' . $user->image));
            $imageName = store_profile_image($request->profile_image);

            $Input['image'] = $imageName;
            if (User::where('id', Auth::id())->update($Input)) {

                return response()->json(['success' => true,
                        'imageName' => $imageName, 'message' => 'Profile Image saved successfully.'],
                        200);
            }

            return response()->json(['success' => false, 'message' => 'Profile Image not saved.'],
                    500);
        }
        return response()->json(['success' => false, 'message' => 'Please enter a valid image.'],
                500);
    }

    public function editPassword()
    {
        return view('frontend.user.password_change');
    }

    public function passwordChange(Request $request)
    {
        if (Auth::check()) {

            if (!Hash::check($request->old_password, Auth::user()->password)) {
                return back()->with('flash_danger',
                        'Please specify the good current password');
            }

            $this->validate($request,
                [
                'old_password' => 'required',
                'password' => 'required|min:6|confirmed',
            ]);

            $input['password'] = bcrypt($request->password);
            if (User::where('id', Auth::id())->update($input)) {

                return redirect()->route('frontend.user.dashboard')->with('flash_success',
                        'Password updated successfully.');
            }

            return redirect()->back()->with('flash_success',
                    'Password Updation Failed.');
        }
    }
}