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

/**
 * Class UserController.
 */
class AdminController extends Controller
{

    public function index(Request $request)
    {
        $adminUsers = User::whereHas('roles',
                    function($query) {
                    $query->where('name', 'Administrator');
                })
                ->with('business_profile', 'user_profile')->get();
//                dd($adminUsers);
        return view('backend.access.admin_index', compact('adminUsers'));
    }
}