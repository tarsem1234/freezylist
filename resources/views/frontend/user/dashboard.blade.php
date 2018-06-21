@extends('frontend.layouts.app')

@section ('title', ('Dashboard'))
@section('after-styles')
{{ Html::style(mix('css/dashboard.css')) }}
@endsection 
@section('content')
<div class="dashboard-page">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-md-3 col-sm-4">
                        <div  class="left-dashboard-div">
                            <ul>
                                <li>
                                    <a>
                                        <span class="icons-dashboard"><i class="fa fa-address-card"></i></span><span class="bold">Dashboard </span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('frontend.profile.view') }}">
                                        <span class="icons-dashboard"><i class="fa fa-user-circle"></i></span>My Profile
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('frontend.profile.ed                    it',$user->id) }}">
                                        <span class="icons-dashboard"><i class="fa fa-edit"></i></span>Edit Profile
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('frontend.signer.index') }}">
                                        <span class="icons-dashboard"><i class="fa fa-venus-double" aria-hidden="true"></i></span>My Signers
                                    </a>
                                </li>

                                <li class="dropdown">
                                    <a>
                                        <span class="icons-dashboard"><i class="fa fa-handshake-o" aria-hidden="true"></i></span>My Network
                                        <span class="arrow-dashboard"><i class="fa fa-angle-down" aria-hidden="true"></i></span>
                                        <span class="div-network">7</span>
                                    </a>
                                    <ul class="dropdown-content">
                                        <li><a>Dashboard </a></li>
                                        <li><a>Dashboard </a></li>
                                        <li><a>Dashboard </a></li>
                                        <li><a>Dashboard </a></li>
                                        <li><a>Dashboard </a></li>
                                    </ul>
                                </li>


                                <li class="dropdown">
                                    <a>
                                        <span class="icons-dashboard"><i class="fa fa-list-alt" aria-hidden="true"></i></span>My Listing
                                        <span class="arrow-dashboard"><i class="fa fa-angle-down" aria-hidden="true"></i></span>
                                        <span class="div-listing">4</span>
                                    </a>
                                    <ul class="dropdown-content">
                                        <li><a>Dashboard </a></li>
                                        <li><a>Dashboard </a></li>
                                    </ul>
                                </li>

                                <li class="dropdown">
                                    <a>
                                        <span class="icons-dashboard"><i class="fa fa-envelope-o" aria-hidden="true"></i></span>My Messages
                                        <span class="arrow-dashboard"><i class="fa fa-angle-down" aria-hidden="true"></i></span>
                                        <span class="div-message">4</span>
                                    </a>
                                    <ul class="dropdown-content">
                                        <li><a>Dashboard </a></li>
                                        <li><a>Dashboard </a></li>
                                    </ul>
                                </li>
                                <li>
                                    <a href="{{ route('frontend.favorites') }}">
                                        <span class="icons-dashboard"><i class="fa fa-heart"></i></span>My Favorites
                                    </a>
                                </li>
                                <li> <li class="dropdown">
                                    <a>
                                        <span class="icons-dashboard"><i class="fa fa-id-card-o" aria-hidden="true"></i></span>My Documents
                                        <span class="arrow-dashboard"><i class="fa fa-angle-down" aria-hidden="true"></i></span>
                                        <span class="div-document">4</span>
                                    </a>
                                    <ul class="dropdown-content">
                                        <li><a>Dashboard </a></li>
                                    </ul>
                                </li>
                                <li class="dropdown">
                                    <a>
                                        <span class="icons-dashboard"><i class="fa fa-cc-diners-club" aria-hidden="true"></i></span>My Offer
                                        <span class="arrow-dashboard"><i class="fa fa-angle-down" aria-hidden="true"></i></span>
                                        <span class="div-offer">4</span>
                                    </a>
                                    <ul class="dropdown-content">
                                        <li><a>Dashboard </a></li>
                                    </ul>
                                </li>
                                </li>
                                <li>
                                    <a href="{{ route('frontend.learning.center') }}">
                                        <span class="icons-dashboard"><i class="fa fa-file-text-o" aria-hidden="true"></i></span>Learning Center
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('frontend.auth.logout') }}">
                                        <span class="icons-dashboard"><i class="fa fa-sign-out" aria-hidden="true"></i></span>Logout
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-9 col-sm-8">
                        <div class="right-dashboard-div">
                            <div class="right-dashboard-div-text">
                                <div class="right-content-div">
                                    <h4>My Dashboard</h4>
                                    @if(isset($user->user_profile))
                                    <h6>Hello, {{ $user->user_profile->full_name }}</h6>
                                    @endif
                                    <h5>From your My Account Dashboard you have the ability to view a snapshot of your recent account activity and update your account information. Select a link below to view or edit information.</h5>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-8 col-lg-8 col-sm-12 col-xs-12">
                                    <div class="right-dashboard-div-text">
                                        <h4>Account Information</h4>
                                        <div class="pro-pic">
                                            @if($user->image)
                                            <img src="{{ asset('storage'.'/'. $user->image )}}" class='img-responsive'alt="profile photo" class="preview">
                                            @else
                                            <img src="http://www.freezylist.com/img/nophoto.jpg" class='img-responsive' alt="profile photo" class="preview">
                                            @endif
                                        </div>
                                        <h3>FOLLOW</h3>
                                    </div>

                                    <div class="right-dashboard-div-table">
                                        <table width="100%">
                                            <tbody>
                                                <tr>
                                                    <th width="30%">Name</th>
                                                    @if($logged_in_user->phone_no)
                                                    <td width="50%">{{ $logged_in_user->name }}</td>
                                                    @else
                                                    <td width="50%">NA</td>
                                                    @endif
                                                </tr>
                                                <tr>
                                                    <th width="30%">Email</th>
                                                    @if($logged_in_user->phone_no)
                                                    <td width="50%">{{ $logged_in_user->email }}</td>
                                                    @else
                                                    <td width="50%">NA</td>
                                                    @endif
                                                </tr>
                                                <tr>
                                                    <th width="30%">Phone</th>
                                                    @if($logged_in_user->phone_no)
                                                    <td width="50%">{{ $logged_in_user->phone_no }}</td>
                                                    @else
                                                    <td width="50%">NA</td>
                                                    @endif
                                                </tr>
                                                <tr>
                                                    <th width="30%">Address</th>
                                                    @if(isset($user->user_profile))
                                                    <td width="50%">{{ $user->user_profile->address }}</td>
                                                    @elseif(isset($user->user_profile))
                                                    <td width="50%">{{ $user->business_profile->address }}</td>
                                                    @else
                                                    <td width="50%">NA</td>
                                                    @endif
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="col-md-4 col-lg-4 col-sm-12 col-xs-12 button-div">
                                    <a class="change-button" href="{{ route('frontend.password.edit') }}">Change Password</a>
                                    <a class="edit-button" href="{{ route('frontend.profile.edit',$user->id) }}">Edit Information</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
