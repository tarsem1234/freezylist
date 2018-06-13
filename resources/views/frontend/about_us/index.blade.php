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
<div class="row img-home-icon">
   <div class="container">
      <div class="col-sm-12">
         <img src="../../img/frontend/home_icon.png" class="img-responsive">
      </div>
   </div>
</div>
<div class="row about-freezylist-div">
   <div class="container">
      <div class="col-sm-12">
         <h2>About Freezylist</h2>
         <p>At FREEZYLIST, our passion is creating solutions that promote our values beyond our
            organization!
         </p>
         <div class="bottom-para container">
            <p>Our value proposition is derived from the foundation of <a>“FREE” (Free-zylist)</a>, which is 
               commonly interpreted in a financial sense; however, the most significant distinction 
               is the <a>freedom of choice and the ability to control one’s own path</a>.

               In alignment to this ideology, we provide our members solutions for <a>Sale,
                  Rent, Vacation </a>and Timeshare property transactions!
            </p>
         </div>
         <div class="btn-read-more">
            <a href="#" class="btn">Read More</a>
         </div>
      </div>
   </div>
</div>
<!--<div class="row effective-as-row">
   <div class="container">
      <div class="col-sm-12 col-xs-12  effective-as-div">
         <h3>(Effective as of 15-March-2016)</h3>
         <p>Welcome to Freezylist.com (the “Service”).  
            The following Terms of Use apply when you view or use the Service via our website located 
            at <a>www.freezylist.com.</a> Please review the following terms carefully.  By accessing or
            using the Service, you signify your agreement to these Terms of Use.If you do not 
            agree to these Terms of Use, you may not access or use the Service.
         </p>
      </div>
   </div>
</div>-->
<!--<div class="row effective-as-row">
   <div class="container">
      <div class="col-sm-12 col-xs-12  effective-as-div">
         <h3>(Effective as of 15-March-2016)</h3>
         <p>Welcome to Freezylist.com (the “Service”).  
            The following Terms of Use apply when you view or use the Service via our website located 
            at <a>www.freezylist.com.</a> Please review the following terms carefully.  By accessing or
            using the Service, you signify your agreement to these Terms of Use.If you do not 
            agree to these Terms of Use, you may not access or use the Service.
         </p>
      </div>
   </div>
</div>
<div class="row effective-as-row">
   <div class="container">
      <div class="col-sm-12 col-xs-12  effective-as-div">
         <h3>(Effective as of 15-March-2016)</h3>
         <p>Welcome to Freezylist.com (the “Service”).  
            The following Terms of Use apply when you view or use the Service via our website located 
            at <a>www.freezylist.com.</a> Please review the following terms carefully.  By accessing or
            using the Service, you signify your agreement to these Terms of Use.If you do not 
            agree to these Terms of Use, you may not access or use the Service.
         </p>
      </div>
   </div>
</div>
<div class="row effective-as-row">
   <div class="container">
      <div class="col-sm-12 col-xs-12  effective-as-div">
         <h3>(Effective as of 15-March-2016)</h3>
         <p>Welcome to Freezylist.com (the “Service”).  
            The following Terms of Use apply when you view or use the Service via our website located 
            at <a>www.freezylist.com.</a> Please review the following terms carefully.  By accessing or
            using the Service, you signify your agreement to these Terms of Use.If you do not 
            agree to these Terms of Use, you may not access or use the Service.
         </p>
      </div>
   </div>
</div>
<div class="row effective-as-row">
   <div class="container">
      <div class="col-sm-12 col-xs-12  effective-as-div">
         <h3>(Effective as of 15-March-2016)</h3>
         <p class="last-para">Welcome to Freezylist.com (the “Service”).  
            The following Terms of Use apply when you view or use the Service via our website located 
            at <a>www.freezylist.com.</a> Please review the following terms carefully.  By accessing or
            using the Service, you signify your agreement to these Terms of Use.If you do not 
            agree to these Terms of Use, you may not access or use the Service.
         </p>
      </div>
   </div>
</div>-->
@endsection

@section('after-scripts')

<script>
   $(function () {

   });


</script>
@endsection 
