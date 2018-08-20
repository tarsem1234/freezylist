@extends('frontend.layouts.app')

@section('title', app_name() . ' | Learning Center')
@section('after-styles')
{{ Html::style(mix('css/dashboard.css')) }}  
<style>#learning_center{ font-weight: bold;color: #000;}</style>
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
                        <h4 class="pull-left">Welcome to your Learning Center!</h4>    
                     </div>
                  </div>
                  <div class="row">
                     <div class="col-sm-12">
                        <div id="learning-level" class="pull-left">
                           <img src="{{$level['level_image']}}" class="img-responsive">
                        </div>   
                        <div id="learning-points" class="pull-left">
                           <span style="color: #F57925; "><b><i> Current Standing: </i>{{$level['points']}} Pts </b></span> <br>
                           <span style="color: #659BD7; "><i>[Next Level: {{$level['next_level_points']}} Pts!]</i></span>
                        </div>
                     </div>
                  </div>
                  <hr class="lc_hr" />
                  <div class="col-sm-12 description">
                     <ul>
                        <li>
                           Here at the learning center, we offer a fun and friendly platform which allows you to earn points towards cool prizes and account stature!
                        </li>
                        <li>
                           It’s fun and simple. Click on the learning links, enjoy the brief training modules at your leisure, and earn points towards your account!
                        </li>
                     </ul>
                     <h4>*We also offer a new bonus training session each week - Offers bonus points!*</h4>
                  </div>
               </div>

               <div class="">
                  <div class="col-md-8 col-lg-8 col-sm-12 col-xs-12 mar-top">
                     <div class="row"> 
                        <div class="right-dashboard-div-text">
                           <h4>Learning Topics</h4>

                           <!--</div>-->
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
   </div>
</div>
@endsection

@section('after-scripts')
@if (config('access.captcha.registration'))
{!! Captcha::script() !!}
@endif
@endsection