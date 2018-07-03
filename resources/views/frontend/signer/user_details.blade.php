@extends('frontend.layouts.app')
@section('title', app_name() . ' | Profile')
{{ Html::style(mix('css/dashboard.css')) }}
@section('content')
<div class="dashboard-page profile-view">    
    <div class="container">
        <div class="row content">
            @include('frontend.includes.sidebar')
            <div class="row col-md-9 col-sm-8">
                <div class="right-dashboard-div">
                    <div class="profile right-dashboard-div-text">
                        <div class="profile-sidebar">
                            <!-- SIDEBAR USERPIC -->
                            <div class="profile-userpic">
                                @if($user->image)
                                <img src="" style="height: 100%; width: 100%" class='img-responsive'alt="profile photo" class="preview">
                                @else
                                <img src="{{asset('img/frontend/no_image_available.jpg')}}" style="height: 100%; width: 100%" class='img-responsive' alt="profile photo" class="preview">
                                @endif
                            </div>
                            <div class="profile-usertitle">
                                <div class="profile-usertitle-name">
                                    Bhavna
                                </div>
                            </div>
                            <div class="profile-usermenu">
                                <ul class="nav">
                                    <li>
                                        <p>
                                    <span><i class="fa fa-user-circle" aria-hidden="true"></i></span>
                                    Bhavna Singh
                                    </p>
                                    </li>
                                    <li>
                                        <p>
                                    <span><i class="fa fa-envelope-o" aria-hidden="true"></i></span>
                                    bhavnasingh@yopmail.com
                                    </p>
                                    </li>

                                    <li>
                                        <p>
                                    <span><i class="fa fa-phone" aria-hidden="true"></i></span>
                                    1234567890
                                    </p>
                                    </li>

                                    <li>
                                        <p>
                                    <span><i class="fa fa-paper-plane-o" aria-hidden="true"></i></span>
                                    <span class="fdcfg">Galot, Abbeville, 36310, Alabama</span>
                                    </p>
                                    </li>
                                    <li>
                                        <p>
                                    <span><i class="fa fa-heart" aria-hidden="true"></i></span>
                                    <span class="fdcfg">Buying, Selling, Renting, leasing, Timesharerentals</span>
                                    </p>
                                    </li>
                                </ul>
                            </div>
                            <!-- END MENU -->
                            <div class="profile-userbuttons text-center">
                                <a href="#" type="button" class="btn btn-default">Back</a>
                            </div>
                        </div><!--profile-sidebar-->   
                    </div>
                </div>
            </div<!--right-dashboard-div-->
        </div><!--col-9-->
    </div><!--row-->
</div><!--container-->
</div><!--dashboard-->
@endsection

@section('after-scripts')
<script>
</script>
@endsection
