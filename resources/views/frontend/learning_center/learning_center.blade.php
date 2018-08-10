@extends('frontend.layouts.app')

@section('title', app_name() . ' | Learning Center')
@section('after-styles')
{{ Html::style(mix('css/dashboard.css')) }}
<style>#mysigner{ font-weight: bold;color: #000;}</style>
@endsection 
@section('content')
<div class="forum-page signer-page dashboard-page associates profile-view">    
    <div class="container">
        <div class="content">
            @include('frontend.includes.sidebar')
            <div class="col-md-9 col-sm-8">
                <div class="right-dashboard-div">
                    <div class="row">
                        <div class="profile right-dashboard-div-text">
                            <div class="row">  
                                <div class="col-md-12 no-padding">
                                    <h4 class="pull-left">Welcome to your Learning Center!</h4>    
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-5 col-md-offset-7">
                                    <div id="learning-points" class="pull-left">
                                        <span style="color: #F57925; "><b><i> Current Standing: </i>{{$level['points']}} Pts </b></span> <br>
                                        <span style="color: #659BD7; "><i>[Next Level: {{$level['next_level_points']}} Pts!]</i></span>
                                    </div>
                                    <div id="learning-level" class="pull-left">
                                        <img src="{{$level['level_image']}}" style="max-width:100px">
                                    </div>
                                </div>
                            </div>
                            <hr class="lc_hr" />
                            <div class="col-sm-12">
                                <p class="l-descr">Here at the learning center, we offer a fun and friendly platform which allows you to earn points towards cool prizes and account stature!</p>
                                <p class="l-descr"> It’s fun and simple. Click on the learning links, enjoy the brief training modules at your leisure, and earn points towards your account! </p>
                                <h3 class="l-offer">We also offer a new bonus training session each week - Offers bonus points!</h3>
                                <h4 id="l-topics">Learning Topics</h4>

                            </div>
                            <hr class="lc_hr" />
                            <div class="col-sm-12">
                                <ul class="l_topics btns-green-blue">
                                    @if(isset($categories))
                                    @foreach($categories as $category)
                                    <li>
                                        <a class="btn btn-blue " href="{{ route('frontend.learning.topic',$category->id) }}">
                                            {{ $category->category }}
                                        </a>
                                    </li>
                                    @endforeach
                                    @endif
                                </ul>
                            </div>
                            <div class="col-sm-12">
                                <hr class="lc_hr" />
                                <h3 class="customize_exp">&mdash; Click on any of the above links to go customize your learning experience &mdash;</h3>
                                <h4 id="l-topics">OR</h4>
                                <hr class="lc_hr" />
                                <h4 class="click-bonus text-center"><a href="#">Click Here - To Access the Weekly Bonus Training Event (+20 Pts)</a></h4>
                                <hr class="lc_hr" />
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