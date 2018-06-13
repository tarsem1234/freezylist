@extends('frontend.layouts.app')

@section('title', app_name() . ' | Login')
@section('after-styles')
{{ Html::style(mix('css/dashboard.css')) }}
@endsection 
@section('content')
<div class="dashboard-page">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="row">


                    <div class="col-md-3 col-sm-3">
                        <div class="left-dashboard-div">
                            <ul>
                                <li>
                                    <a>
                                        <span class="icons-dashboard"><i class="fa fa-address-card"></i></span>Dashboard 
                                    </a>
                                </li>
                                <li>
                                    <a>
                                        <span class="icons-dashboard"><i class="fa fa-user-circle"></i></span>My Profile
                                    </a>
                                </li>
                                <li>
                                    <a>
                                        <span class="icons-dashboard"><i class="fa fa-edit"></i></span>Edit Profile 
                                    </a>
                                </li>
                                <li>
                                    <a>
                                        <span class="icons-dashboard"><i class="fa fa-edit"></i></span>My Network
                                    </a>
                                </li>
                                <li>
                                    <a>
                                        <span class="icons-dashboard"><i class="fa fa-list-alt"></i></span>My Listing
                                    </a>
                                </li>
                                <li>
                                    <a>
                                        <span class="icons-dashboard"><i class="fa fa-envelope"></i></span>My Messages
                                    </a>
                                </li>
                                <li>
                                    <a>
                                        <span class="icons-dashboard"><i class="fa fa-heart"></i></span>My Favorites 
                                    </a>
                                </li>
                                <li>
                                    <a>
                                        <span class="icons-dashboard"><i class="fa fa-id-card"></i></span>My Documents
                                    </a>
                                </li><li>
                                    <a>
                                        <span class="icons-dashboard"><i class="fa fa-address-card"></i></span>My Offer 
                                    </a>
                                </li>
                                <li>
                                    <a>
                                        <span class="icons-dashboard"><i class="fa fa-address-card"></i></span>Dashboard 
                                    </a>
                                </li>
                                <li>
                                    <a>
                                        <span class="icons-dashboard"><i class="fa fa-address-card"></i></span>Logout
                                    </a>
                                </li>
                               
                            </ul>
                            
                        
                        
                        
                        </div>
                            
                    </div>

                    <div class="col-md-9 col-sm-9">
                        <div class="right-dashboard-div">

                            <div class="right-dashboard-div-text">
                                <div class="right-content-div">
                                    <h4>My Dashboard</h4>
                                    @if(isset($user->user_profile))
                                    <h5 style="color:#0b2646;">Hello, {{ $user->user_profile->full_name }}</h5>
                                    @endif

                                    <h5>From your My Account Dashboard you have the ability to view a snapshot of your recent account activity and update your account information. Select a link below to view or edit information.</h5>
                                </div>
                            </div>




                            <!-- <div class="col-md-6 pull-right" style=" text-align: center; ">
                                 <div class="col-sm-3 col-xs-5  pull-right" id="myaccount-point-image">
                                     <img src="http://www.freezylist.com/learning_center/user_level_images/Expert.png" width="90%" style="max-width:100px">
                                 </div>
                                 <div class="col-sm-6 col-xs-7 pull-right" id="myaccount-points" style="position: relative; margin-top: 25px;">
                            <!--next_level_points comes empty in case if user has reached professional level(which is highest level)
                            <span style="color: #F57925; "><b><i> Current Standing: </i>327 Pts </b></span> <br>
                            <span style="color: #659BD7"><i>[Next Level: 400 Pts!]</i></span>
                        </div>
                
                    </div>-->

                            <div class="row">
                                <div class="col-md-8 col-lg-8 col-sm-8 col-xs-12">
                                    <div class="right-dashboard-div-text">
                                        <h4>Account Information</h4>
                                        <div class="pro-pic"></div>
                                        <table width="100%">
                                            <tbody><tr>
                                                <th width="30%">Name</th>
                                                <td width="20%"></td>
                                                <td width="50%">test111</td>
                                                </tr>
                                                <tr>
                                                <th width="30%">Email</th>
                                                <td width="20%"></td>
                                                <td width="50%">test111@yopmail.com</td>
                                                </tr>
                                                <tr>
                                                <th width="30%">Phone</th>
                                                <td width="20%"></td>
                                                <td width="50%">1234567890</td>
                                                </tr>
                                                <tr>
                                                <th width="30%">Address</th>
                                                <td width="20%"></td>
                                                <td width="50%">fswdq qe q wedwq  wq</td>
                                                </tr>
                                            </tbody></table>
                                    </div>

                                </div>

                                <div class="col-md-4 col-lg-4 col-sm-4 col-xs-12">
                                    <tr>
                                    <th width="30%"><a class="change-button" href="{{ route('frontend.password.edit') }}">Change Password</a></th>
                                   
                                    <th width="50%"><a class="edit-button" href="{{ route('frontend.profile.edit',$user->id) }}">Edit Information</a></th>
                                    </tr>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>      
            </div>
        </div>
    </div>
</div>
</div>
</div>
<!--    <div class="row">

        <div class="col-xs-12">

            <div class="panel panel-default">
                <div class="panel-heading">{{ trans('navs.frontend.dashboard') }}</div>

                <div class="panel-body">

                    <div class="row">

                        <div class="col-md-4 col-md-push-8">

                            <ul class="media-list">
                                <li class="media">
                                    <div class="media-left">
                                        <img class="media-object profile-picture" src="{{ $logged_in_user->picture }}" alt="Profile picture">
                                    </div>media-left

                                    <div class="media-body">
                                        <h4 class="media-heading">
                                            {{ $logged_in_user->name }}<br/>
                                            <small>
                                                {{ $logged_in_user->email }}<br/>
                                                Joined {{ $logged_in_user->created_at->format('F jS, Y') }}
                                            </small>
                                        </h4>

                                        {{ link_to_route('frontend.user.account', trans('navs.frontend.user.account'), [], ['class' => 'btn btn-info btn-xs']) }}

                                        @permission('view-backend')
                                            {{ link_to_route('admin.dashboard', trans('navs.frontend.user.administration'), [], ['class' => 'btn btn-danger btn-xs']) }}
                                        @endauth
                                    </div>media-body
                                </li>media
                            </ul>media-list

                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    <h4>Sidebar Item</h4>
                                </div>panel-heading

                                <div class="panel-body">
                                    Lorem ipsum dolor sit amet, consectetur adipisicing elit. Non qui facilis deleniti expedita fuga ipsum numquam aperiam itaque cum maxime.
                                </div>panel-body
                            </div>panel

                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    <h4>Sidebar Item</h4>
                                </div>panel-heading

                                <div class="panel-body">
                                    Lorem ipsum dolor sit amet, consectetur adipisicing elit. Non qui facilis deleniti expedita fuga ipsum numquam aperiam itaque cum maxime.
                                </div>panel-body
                            </div>panel
                        </div>col-md-4

                        <div class="col-md-8 col-md-pull-4">
                            <div class="row">
                                <div class="col-xs-12">
                                    <div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h4>Item</h4>
                                        </div>panel-heading

                                        <div class="panel-body">
                                            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Non qui facilis deleniti expedita fuga ipsum numquam aperiam itaque cum maxime.</p>
                                        </div>panel-body
                                    </div>panel
                                </div>col-xs-12
                            </div>row

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h4>Item</h4>
                                        </div>panel-heading

                                        <div class="panel-body">
                                            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Non qui facilis deleniti expedita fuga ipsum numquam aperiam itaque cum maxime.</p>
                                        </div>panel-body
                                    </div>panel
                                </div>col-md-6

                                <div class="col-md-6">
                                    <div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h4>Item</h4>
                                        </div>panel-heading

                                        <div class="panel-body">
                                            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Non qui facilis deleniti expedita fuga ipsum numquam aperiam itaque cum maxime.</p>
                                        </div>panel-body
                                    </div>panel
                                </div>col-md-6

                                <div class="col-md-6">
                                    <div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h4>Item</h4>
                                        </div>panel-heading

                                        <div class="panel-body">
                                            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Non qui facilis deleniti expedita fuga ipsum numquam aperiam itaque cum maxime.</p>
                                        </div>panel-body
                                    </div>panel
                                </div>col-md-6

                                <div class="col-md-6">
                                    <div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h4>Item</h4>
                                        </div>panel-heading

                                        <div class="panel-body">
                                            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Non qui facilis deleniti expedita fuga ipsum numquam aperiam itaque cum maxime.</p>
                                        </div>panel-body
                                    </div>panel
                                </div>col-md-6

                            </div>row

                        </div>col-md-8

                    </div>row

                </div>panel body

            </div> panel 

        </div> col-md-10 

    </div> row -->
@endsection
