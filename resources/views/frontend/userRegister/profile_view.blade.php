@extends('frontend.layouts.app')

@section('title', app_name() . ' | Profile')
{{ Html::style(mix('css/dashboard.css')) }}
@section('content')
<div class="dashboard-page">    
    <div class="container">
        <div class="row content">
            <div class="col-md-3 col-sm-4 sidenav hidden-xs">
               @include('frontend.includes.sidebar')
            </div>
            <div class="col-md-9 col-sm-8">
                <div class="right-dashboard-div">
                    <div class="profile right-dashboard-div-text">
                        <div class="profile-sidebar">
                            <!-- SIDEBAR USERPIC -->
                            <div class="profile-userpic">
                                <img src="user.jpg" class="img-responsive img-circle" alt="">@if($user->image)
                                    <img src="{{ asset('storage'.'/'. $user->image )}}" class='img-responsive'alt="profile photo" class="preview">
                                    @else
                                    <img src="http://www.freezylist.com/img/nophoto.jpg" class='img-responsive' alt="profile photo" class="preview">
                                    @endif
                            </div>
                            <div class="profile-usertitle">
                                <div class="profile-usertitle-name">
                                    Marcus Doe
                                </div>
                                <div class="profile-usertitle-job">
                                    Developer
                                </div>
                            </div>
                            <div class="profile-usermenu">
                                <ul class="nav">
                                    <li>
                                        <p>
                                            <i class="fa fa-user-circle aria-hidden="true"></i>
                                            Marcus Doe</p>
                                    </li>
                                    <li>
                                        <p>
                                            <i class="fa fa-envelope-o" aria-hidden="true"></i>
                                            test111@yopmail.com </p>
                                    </li>

                                    <li>
                                        <p>
                                            <i class="fa fa-phone" aria-hidden="true"></i>
                                            1234567890 </p>
                                    </li>

                                    <li>
                                        <p>
                                            <i class="fa fa-paper-plane-o" aria-hidden="true"></i>
                                    
                                        NARWHAL REALTY, INC Resident Agents Inc. 8 The Green, STE R Dover, DE 19901
                                    
                                       </p>
                                    </li>
                                </ul>
                            </div>
                            <!-- END MENU -->
                            <div class="profile-userbuttons text-center">
                                <a href="{{route('frontend.profile.edit',Auth::id())}}" type="button" class="btn btn-default">Edit Profile</a>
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
<script src="https://maps.googleapis.com/maps/api/js?region=usa&key=AIzaSyC11rgDxrNC5An9e2ez7Exq1v93PMjRSH0&libraries=places" type="text/javascript"></script>
<script>
</script>
@endsection
