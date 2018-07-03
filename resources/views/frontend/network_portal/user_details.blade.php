@extends('frontend.layouts.app')

@section('title', app_name() . ' | User Details')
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
                                <img src="user.jpg" class="img-responsive img-circle" alt="">
                                @if($user->image)
                                <img src="{{ asset('storage'.'/'. $user->image )}}" style="height: 100%;" class='img-responsive'alt="profile photo" class="preview">
                                @else
                                <img src="{{ asset('img/frontend/no_image_available.jpg' )}}" style="height: 100%;" class='img-responsive' alt="profile photo" class="preview">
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
                                        <p><span class="heading-head">Name:</span>{{$user->user_profile->full_name}}</p>
                                    </li>
                                    <li>
                                        <p> <span class="heading-head">Interests:</span>
                                            @foreach($user->user_profile->user_interests as $interest)
                                            <span class="alert alert-info" style="padding:4px 21px; margin:1px;">{{ config('constant.interests.'.$interest->interest_type) }}</span>
                                            @endforeach
                                        </p>
                                    </li>

                                    <li>
                                        <p><span class="heading-head">Member Since:</span> {{date("d F Y", strtotime($user->created_at))}}</p>
                                    </li>

                                    <li>
                                        <?php
                                        $points = 0;
                                        if (isset($user->lerning_points)) {
                                            foreach ($user->lerning_points as $point) {
                                                $points = $point->points + $points;
                                            }
                                        }
                                        ?>
                                        <p><span class="heading-head">Account Standing:</span>  {{$points}}</p>
                                    </li>
                                    <li>
                                        <p><span class="heading-head">Total Connections:</span> Total Connections: 0</p>
                                    </li>
                                </ul>
                            </div>
                            <!-- END MENU -->

                            <div class="signer-buttons">
                                <?php if ($network) { ?>
                                    <?php
                                    if ($network->status != 0) {
                                        ?>
                                        <a type="button"class="btn btn-default">Friend</a>
                                    <?php } else { ?>
                                        <a type="button" disabled="disabled" class="btn btn-default">Request Sent</a>
                                    <?php } ?>
                                <?php } else { ?>
                                    <a href="{{route('frontend.request.sent',$user->id)}}" type="button"class="btn btn-default">Add to My Network</a>
                                <?php } ?>
                                <a type="button" class="btn btn-default">Send Message</a>
                                <a href="{{route('frontend.searched.network')}}" type="button" class="btn btn-default">back</a>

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