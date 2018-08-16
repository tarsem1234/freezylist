<?php

namespace App\Http\Controllers\Backend\Access\User;

use Request;
use App\Models\Access\User\User;
use App\Http\Controllers\Controller;
use App\Repositories\Backend\Access\Role\RoleRepository;
use App\Repositories\Backend\Access\User\UserRepository;
use App\Http\Requests\Backend\Access\User\StoreUserRequest;
use App\Http\Requests\Backend\Access\User\ManageUserRequest;
use App\Http\Requests\Backend\Access\User\UpdateUserRequest;
use App\Models\UserProfile;
use App\Models\BusinessProfile;
use App\Models\Industry;
use Auth;

/**
 * Class UserController.
 */
class BusinessController extends Controller
{

    public function index(Request $request)
    {
        $businessUsers = User::whereHas('roles',
                    function($query) {
                    $query->where('name', 'Business');
                })
                ->with('business_profile')->get();
//                dd($businessUsers);
        return view('backend.access.business_index', compact('businessUsers'));
    }
}