@extends('frontend.layouts.app')

@section('title', app_name() . ' | Contact Us')

@section('content')
<div class="row">
    <h4 id="wlcm">Welcome to your Learning Center!</h4>
    <div class="col-md-6 pull-right" style=" text-align: center; ">
        <div class="col-xs-8 col-sm-6 pull-left" id="learning-points" style="margin-top: 28px; position: relative;">
            <span style="color: #F57925; "><b><i> Current Standing: </i>322 Pts </b></span> <br>
            <span style="color: #659BD7; "><i>[Next Level: 400 Pts!]</i></span>
        </div>
        <div class="col-xs-4 col-sm-3 pull-right" id="learning-point-image">
            <img src="http://www.freezylist.com/learning_center/user_level_images/Expert.png" width="90%" style="max-width:100px">
        </div>
    </div>
    <div class="col-sm-offset-1 col-sm-11">
        <p class="l-descr">Here at the learning center, we offer a fun and friendly platform which allows you to earn points towards cool prizes and account stature!</p>
        <p class="l-descr"> It’s fun and simple. Click on the learning links, enjoy the brief training modules at your leisure, and earn points towards your account! </p>
        <h3 class="l-offer">We also offer a new bonus training session each week - Offers bonus points!</h3>
    </div>
    <h4 id="l-topics">Learning Topics</h4>
    <hr style="height: 5px; background-color: gray;width: 100%;">
    <ul class="topics" style="width: 100%; float: left;">
        @if(isset($categories))
        @foreach($categories as $category)
        <li style="float: left; margin-right: 26px;">
            <a class="btn btn-primary " href="{{ route('frontend.learning.topic',$category->id) }}">{{ $category->category }}</a>
        </li>
        @endforeach
        @endif
    </ul>
    <hr style="height: 5px; background-color: gray;width: 100%;">
    <h3 class="customize_exp">-- Click on any of the above links to go customize your learning experience --</h3>
    <h4 id="or-opt">OR</h4>
    <hr style="height: 5px; background-color: gray;width: 100%;">
    <h4 class="click-bonus"><a href="">Click Here - To Access the Weekly Bonus Training Event (+20 Pts)</a></h4>
    <hr style="height: 5px; background-color: gray;width: 100%;">
</div>
@endsection

@section('after-scripts')
@if (config('access.captcha.registration'))
{!! Captcha::script() !!}
@endif
@endsection