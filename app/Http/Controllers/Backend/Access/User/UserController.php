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
class UserController extends Controller
{
    /**
     * @var UserRepository
     */
    protected $users;

    /**
     * @var RoleRepository
     */
    protected $roles;

    /**
     * @param UserRepository $users
     * @param RoleRepository $roles
     */
    public function __construct(UserRepository $users, RoleRepository $roles)
    {
        $this->users = $users;
        $this->roles = $roles;
    }

    /**
     * @param ManageUserRequest $request
     *
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index(ManageUserRequest $request)
    {
        $users = User::whereHas('roles',function($query){
            $query->where('name','User');

        })->with('user_profile')->get();
//        dd($users[0]->action_buttons);
            return view('backend.access.index',compact('users'));
    }
//    public function index(ManageUserRequest $request)
//    {
//        return view('backend.access.index');
//    }

    /**
     * @param ManageUserRequest $request
     *
     * @return mixed
     */
    public function create(ManageUserRequest $request)
    {
        return view('backend.access.create')
                ->withRoles($this->roles->getAll());
    }

    /**
     * @param StoreUserRequest $request
     *
     * @return mixed
     */
    public function store(StoreUserRequest $request)
    {
        $this->users->create(
            [
                'data' => $request->only(
                    'first_name', 'last_name', 'email', 'password', 'status',
                    'confirmed', 'confirmation_email'
                ),
                'roles' => $request->only('assignees_roles'),
        ]);

        return redirect()->route('admin.access.user.index')->withFlashSuccess(trans('alerts.backend.users.created'));
    }

    /**
     * @param User              $user
     * @param ManageUserRequest $request
     *
     * @return mixed
     */
    public function show(User $user, ManageUserRequest $request)
    {
        return view('backend.access.show')
                ->withUser($user);
    }

    /**
     * @param User              $user
     * @param ManageUserRequest $request
     *
     * @return mixed
     */
    public function edit(User $user, ManageUserRequest $request)
    {
        $userFullData     = $user->where('id', $user->id)->whereHas('user_profile')->with('user_profile')->first();
        $userWithBusiness = $user->where('id', $user->id)->whereHas('business_profile')->with('business_profile')->first();

        $userWithUser     = '';
        $businessIndustry = '';
        if ($userFullData) {
            $userWithUser = $userFullData;
        }
        if ($userWithBusiness) {
            $userWithUser = $userWithBusiness;
//            dd($userWithBusiness);
            $businessIndustry = Industry::where('id',$userWithBusiness->business_profile['industry_id'])->first();
        }
        $industries = Industry::get();

//            dd($userWithUser);
        return view('backend.access.edit',
                    ['userWithUser' => $userWithUser, 'industries' => $industries,
                    'businessIndustry' => $businessIndustry])
                ->withUser($user)
                ->withUserRoles($user->roles->pluck('id')->all())
                ->withRoles($this->roles->getAll());
    }

    /**
     * @param User              $user
     * @param UpdateUserRequest $request
     *
     * @return mixed
     */
    public function update(User $user, UpdateUserRequest $request)
    {
//        dd($request->all());
        $userWithBusiness = $user->where('id', $user->id)->whereHas('business_profile')->with('business_profile')->first();
        $userFullData     = $user->where('id', $user->id)->whereHas('user_profile')->with('user_profile')->first();

        foreach ($request->assignees_roles as $role) {
            if ($role == config('constant.inverse_user_type.User')) {
                $input['full_name'] = $request->name;

                if (UserProfile::where('id', $userFullData->user_profile->id)->update($input)) {

                }

                $this->users->update($user,
                    [
                    'data' => $request->only(
                        'first_name', 'last_name', 'email', 'city', 'phone_no',
                        'status', 'confirmed'
                    ),
                    'roles' => $request->only('assignees_roles'),
                ]);

                return redirect()->route('admin.access.user.index')->withFlashSuccess(trans('alerts.backend.users.updated'));
            }
            if ($role == config('constant.inverse_user_type.Business')) {

                $checkIfIndustry = Industry::where('id', $request->industry)->first();
                if ($checkIfIndustry) {
                    $input['industry_id'] = $checkIfIndustry->id;
                }

                $input['company_name'] = $request->company_name;
                if (BusinessProfile::where('id',
                        $userWithBusiness->business_profile[0]->id)->update($input)) {

                }
                $this->users->update($user,
                    [
                    'data' => $request->only(
                        'first_name', 'last_name', 'email', 'city', 'status',
                        'confirmed'
                    ),
                    'roles' => $request->only('assignees_roles'),
                ]);
                return redirect()->route('admin.access.user.index')->withFlashSuccess(trans('alerts.backend.users.updated'));
            }
        }

        $this->users->update($user,
            [
            'data' => $request->only(
                'first_name', 'last_name', 'email', 'status', 'confirmed'
            ),
            'roles' => $request->only('assignees_roles'),
        ]);

        return redirect()->route('admin.access.user.index')->withFlashSuccess(trans('alerts.backend.users.updated'));
    }

    /**
     * @param User              $user
     * @param ManageUserRequest $request
     *
     * @return mixed
     */
    public function destroy(User $user, ManageUserRequest $request)
    {
        $this->users->delete($user);

        return redirect()->route('admin.access.user.deleted')->withFlashSuccess(trans('alerts.backend.users.deleted'));
    }
}