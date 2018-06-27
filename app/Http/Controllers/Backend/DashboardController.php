<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Access\User\User;
use App\Models\Property;
use App\Models\VacationProperty;

/**
 * Class DashboardController.
 */
class DashboardController extends Controller
{

    /**
     * @return \Illuminate\View\View
     */
    public function index()
    {
        //get business profile
        $businessProfiles = User::whereHas('business_profile')->with('business_profile')->count();

        //deactivated users
        $deactivatedUsers = User::where('status',0)->count();

        //get user profile
        $userUser = User::whereHas('user_profile')->with('user_profile')->count();

        //get rent property
        $rents    = Property::where('property_type',
                    config('constant.inverse_property_type.Rent'))
                ->whereHas('architechture')
                ->whereHas('images')
                ->whereHas('additional_information')
                ->with(['architechture', 'images', 'additional_information'])->count();

        //get sale property
        $sales = Property::where('property_type',
                    config('constant.inverse_property_type.Sale'))
                ->whereHas('architechture')
                ->whereHas('images')
                ->whereHas('additional_information')
                ->with(['architechture', 'images', 'additional_information'])->count();

        //get vacation property
        $vacations = VacationProperty::whereHas('images')->whereHas('availableWeeks')
                ->with('images', 'availableWeeks')->get()->count();

        return view('backend.dashboard',
            ['businessProfiles' => $businessProfiles, 'userUser' => $userUser,
            'rents' => $rents, 'sales' => $sales, 'vacations' => $vacations,'deactivatedUsers'=>$deactivatedUsers]);
    }
}