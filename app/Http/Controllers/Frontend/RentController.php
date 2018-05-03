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
use App\Http\Requests\Frontend\TestUserRequest;

/**
 * Class LanguageController.
 */
class RentController extends Controller
{

    /**
     * @param $lang
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function rentCreate()
    {
        return view('properties.rent');
    }
}