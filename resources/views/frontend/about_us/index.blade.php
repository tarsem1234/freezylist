@extends ('frontend.layouts.app')

@section ('title', ('About Us'))

@section('after-styles')
{{ Html::style(mix('css/about-us.css')) }}
@endsection 

@section('content') 
<div class="row">
   <div class="about-us-bg-img">
      <img src="/img/frontend/common_banner.jpg" class="img-responsive" />
      <div class="about-us-text">
         <a>
            <h1>About Us</h1>
         </a>
      </div>
   </div>
</div>

@include('frontend.common-home-icon.common_home_icon')
<div class="row about-freezylist-div">
   <div class="container">
      <div class="col-sm-12">
         <h2>About Freezylist</h2>
         <p>At FREEZYLIST, our passion is creating solutions that promote our values beyond our
            organization!
         </p>
         <div class="about-freezylist-para-div container">
            <div class="col-sm-12">
               <p class="about-freezylist-para">Our value proposition is derived from the foundation of <a>“FREE” (Free-zylist)</a>, which is 
                  commonly interpreted in a financial sense; however, the most significant distinction 
                  is the <a>freedom of choice and the ability to control one’s own path</a>.
               </p>
               <p class="about-freezylist-para">In alignment to this ideology, we provide our members solutions for <a>Sale,
                     Rent, Vacation </a>and Timeshare property transactions!
               </p>
            </div>
         </div>
         <div class="btn-read-more">
            <a href="#" class="btn">Read More</a>
         </div>
      </div>
   </div>
</div>
<div class="row">
   <div class="col-sm-12 our-vision-bg-img">
      <div class="row">
         <div class="col-sm-5 col-xs-5"></div>
         <div class="col-sm-7 col-xs-7">
            vedbcjdcdcdbf
            vfdbchnjmvgbh
         </div>
      </div>
      <img src="/img/frontend/about_banner.png" class="img-responsive"/>
   </div>
</div>

@endsection

@section('after-scripts')

<script>
   $(function () {

   });


</script>
@endsection 
