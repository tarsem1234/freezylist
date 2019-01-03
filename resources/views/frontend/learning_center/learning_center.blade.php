@extends('frontend.layouts.app')
@section('title', app_name() . ' | Learning Center') 
@section('after-styles')
{{ Html::style(mix('css/dashboard.css')) }}  
<style>#learning_center{ font-weight: bold;color: #000;}
.learning-center{
    .l-topic-btns{   
                a {
                    max-width: 258px;
                    min-width: 258px;
                }
                a:nth-of-type(3n) {
                    margin-right: 0  ! important; 
                }
            }
}
</style> 
@endsection 
@section('content')
<div class="forum-page signer-page dashboard-page associates profile-view learning-center">     
    <div class="container">
        <div class="content">
            @include('frontend.includes.sidebar')
            <div class="col-md-9 col-sm-8">
                <div class="right-dashboard-div">
                    <div class="profile right-dashboard-div-text">
                        <div class="row">  
                            <div class="col-md-12"> 
                                <div class="col-sm-7 p-zero">
                                    <h4 class="pull-left">Welcome to your Learning Center!</h4>   
                                </div>
                                <div class="col-sm-5 level-img p-zero">
                                    <div id="learning-points" class="pull-left">
                                        <span class="current-std"><b><i> Current Standing: </i>{{$level['points']}} Pts </b></span> <br>
                                        <span class="next-level"><i>[Next Level: {{$level['next_level_points']}} Pts!]</i></span>
                                    </div>
                                    <div id="learning-level" class="pull-left">
                                        <img src="{{$level['level_image']}}" class="img-responsive">   
                                    </div>  
                                </div>
                            </div>
                        </div>
                        <hr class="lc_hr" />
                        <div class="description">
                            <ul>
                                <li>
                                    Here at the learning center, we offer a fun and friendly platform which allows you to earn points towards cool prizes and account stature!
                                </li>
                                <li>
                                    It’s fun and simple. Click on the learning links, enjoy the brief training modules at your leisure, and earn points towards your account!
                                </li>
                            </ul>
                            <h4 class="m-bottom">*We also offer a new bonus training session each week - Offers bonus points!*</h4>
                        </div>
                    </div>
                    <div class="learning-topics">
                        <div class="col-lg-12 col-sm-12 col-xs-12 mar-top">
                            <div class="row"> 
                                <div class="right-dashboard-div-text">
                                    <h4 class="m-bottom">Learning Topics</h4> 
                                    <hr class="lc_hr" /> 
                                    <div class="l-topic-btns text-center">
                                        @php $x = 0 @endphp
                                        <div class="col-sm-12 l-topic-btns btns-green-blue all-buttons clearfix">
                                        <div class="row">
                                            @foreach ($categories as $category) 
                                            @if ($x != 0 && $x % 4 == 0)                                                                                  
                                            @endif                                            
                                                <a class="btn btn-blue button" href="{{ route('frontend.learning.topic',$category->id) }}">
                                                    {{ $category->category }}
                                                </a>                                          
                                            @php ++$x @endphp
                                            @endforeach
                                        </div>
                                        </div>
                                    </div> 
                                    </div>
                                    <div class="description-btns">
                                        <h4 class="m-top"><i>*Click on any of the above links to go customize your learning experience*</i></h4>
                                        <h4 id="l-topics">OR</h4>
                                        <h4 class="click-bonus m-bottom">
                                            <a href="{{route('frontend.learning.bonus_session', $bonusSession->category_session_id)}}">
                                                Click Here - To Access the Weekly Bonus Training Event (+{{$bonusSession->status==0 ? config('lc_config.bonus_points') : 0}} Pts)
                                            </a>
                                        </h4>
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

@section('after-scripts')
@if (config('access.captcha.registration'))
{!! Captcha::script() !!}
@endif

@endsection

