<?php

namespace App\Http\Controllers\Backend\Access\User;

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
class BusinessController extends Controller
{
    public function index(Request $request)
    {
        return view('backend.access.index');
    }
}