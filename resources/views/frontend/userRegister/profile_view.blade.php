@extends('frontend.layouts.app')

@section('title', app_name() . ' | Profile')
{{ Html::style(mix('css/dashboard.css')) }}
@section('content')
<div class="dashboard-page profile-view">    
    <div class="container">
        <div class="row content">
            @include('frontend.includes.sidebar')
            <div class="col-md-9 col-sm-8">
                <div class="right-dashboard-div">
                    <div class="profile right-dashboard-div-text">
                        <div class="profile-sidebar">
                            <!-- SIDEBAR USERPIC -->
                            <div class="profile-userpic">
                                <img src="user.jpg" class="img-responsive img-circle" alt="">@if($user->image)
                                <img src="{{ asset('storage'.'/'. $user->image )}}" style="height: 100%;" class='img-responsive'alt="profile photo" class="preview">
                                @else
                                <img src="http://www.freezylist.com/img/nophoto.jpg" class='img-responsive' alt="profile photo" class="preview">
                                @endif
                            </div>
                            <div class="profile-usertitle">
                                <div class="profile-usertitle-name">
                                    {{$user->user_profile->full_name}}
                                </div>
                            </div>
                            <div class="profile-usermenu">
                                <ul class="nav">
                                    <li>
                                        <p>
                                            <i class="fa fa-user-circle" aria-hidden="true"></i>
                                            {{$user->user_profile->full_name}}
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            <i class="fa fa-envelope-o" aria-hidden="true"></i>
                                             {{$user->email}}
                                        </p>
                                    </li>

                                    <li>
                                        <p>
                                            <i class="fa fa-phone" aria-hidden="true"></i>
                                             {{$user->phone_no}}
                                        </p>
                                    </li>

                                    <li>
                                        <p>
                                            <i class="fa fa-paper-plane-o" aria-hidden="true"></i>
                                             {{$user->user_profile->address}}
                                        </p>
                                        </li>
                                </ul>
                            </div>
                            <!-- END MENU -->
                            <div class="profile-userbuttons text-center                                                                                ">
                                <a href="{{route('frontend.profile.edit',Auth::id())}}" typ                                                                                e="button" class="btn                                                                                btn-default">Edit Prof                                                                                ile</a>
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
