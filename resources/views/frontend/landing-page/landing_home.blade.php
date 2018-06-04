@extends ('frontend.layouts.app')

@section ('title', ('Landing-Page'))

@section('after-styles')
{{ Html::style(mix('css/landing-page.css')) }}
@endsection 

@section('content')
<!--<div class="container-fluid">-->
<div class="row bg-img">
   <img src="/img/frontend/banner.jpg" class="img-responsive" />
   <div class="jquery-carousel">

   </div> 
</div>
<div class="row welcome-freezylist-row">
   <div class="col-sm-offset-1 col-sm-10 col-sm-offset-1  welcome-freezylist">
      <div class="col-sm-12  col-xs-12 heading-para">
         <h3>Welcome to Freezylist</h3>
         <p>Save Money & Stress by Hiring a Broker & Listing "By Owner" Simultaneously With Freezylist</p>
         <p class="bottom-para">We give homeowners all the resources they need to sell or rent their home for money and zero out-of-pocket fees.  We give buyers and 
            renters the negotiation power they need to get the best deal on their future home. Because when a homeowner saves on commission, so do 
            potential prospects..it’s a win-win!
         </p>
         <div class="col-sm-12 col-xs-12 btn-sign-up">
            <a href="#" class="btn btn-sm">Sign up</a>
         </div>   
      </div>
   </div>  
</div>


<div class="row btn-main-support-div">
   <div class="btn-main-support-row">
      <!--<div class="grid">-->
         <a href="#" class="btn btn-sm btn-main">Main</a>
          <a href="#" class="btn btn-sm btn-support">Support</a>
         <div class="row images-row">
            <div class="col-sm-3 col-xs-6 main-support-img">
               <img src="../../img/frontend/banner.jpg" class="img-responsive">
            </div>
             <div class="col-sm-3 col-xs-6 main-support-img">
               <img src="../../img/frontend/banner.jpg" class="img-responsive">
            </div>
             <div class="col-sm-3 col-xs-6 main-support-img">
               <img src="../../img/frontend/banner.jpg" class="img-responsive">
            </div>
             <div class="col-sm-3 col-xs-6 main-support-img">
               <img src="../../img/frontend/banner.jpg" class="img-responsive">
            </div>
         </div>
         
<!--         <div class="grid-item images-row">
            <div class="col-sm-3 col-xs-6 main-support-img">
               <img src="../../img/frontend/banner.jpg" class="img-responsive">
            </div>
         </div>
         <div class="grid-item images-row">
            <div class="col-sm-3 col-xs-6 main-support-img">
               <img src="../../img/frontend/banner.jpg" class="img-responsive">
            </div>
         </div>
         <div class="grid-item images-row">
            <div class="col-sm-3 col-xs-6 main-support-img">
               <img src="../../img/frontend/banner.jpg" class="img-responsive">
            </div>
         </div>-->
      </div>
      <!--<a href="#" class="btn btn-sm btn-support">Support</a>-->
   </div>
   <!--   <div class="row images-row">
         <div class="col-sm-3 col-xs-6 main-support-img">
            <img src="../../img/frontend/banner.jpg" class="img-responsive">
         </div>
         <div class="col-sm-3 col-xs-6 main-support-img">
            <img src="../../img/frontend/banner.jpg" class="img-responsive">
         </div>
         <div class="col-sm-3 col-xs-6 main-support-img ">
            <img src="../../img/frontend/banner.jpg" class="img-responsive">
         </div>
         <div class="col-sm-3 col-xs-6 main-support-img " >
            <img src="../../img/frontend/banner.jpg" class="img-responsive">
         </div>
      </div>-->
<!--<!--</div>--->

<div class="row need-some-assistance"> 
   <div class="col-sm-12 col-xs-12">
      <p>Need some assistance?<a href="#" class="btn btn-lg btn-contact-us">Contact us</a></p>
   </div>
</div>

{{ Form::open(['class' => 'form-horizontal form-we-help-you','files' => 'true']) }}
<div class="form-div">
   <div class="heading">
      <h2>What can we help you with?</h2> 
      <p>LET’S TALK</p>
   </div>
   <div class="row inputs-field-textarea">
      <div class="col-sm-12 input-text-row">
         <div class="col-sm-6 col-xs-12 input-text p-left-0">
            {{ Form::text('name', null,  ['class' => 'form-control', 'maxlength' => '191', 'required' => 'required', 'placeholder' => 'Name']) }}
         </div>
         <div class="col-sm-6 col-xs-12 input-text p-right-0">
            {{ Form::text('email', null,  ['class' => 'form-control ', 'maxlength' => '191', 'required' => 'required', 'placeholder' => 'Email']) }}
         </div>
      </div>
      <div class="col-sm-12 input-text-row">
         <div class="col-sm-6 col-xs-12 input-text p-left-0">
            {{ Form::text('phone', null,  ['class' => 'form-control ', 'maxlength' => '191', 'required' => 'required', 'placeholder' => 'Phone']) }}
         </div>
         <div class="col-sm-6 col-xs-12 input-text p-right-0">
            {{ Form::text('address', null,  ['class' => 'form-control ', 'maxlength' => '191', 'required' => 'required', 'placeholder' => 'Address']) }}
         </div>
      </div>
      <div class="col-sm-12 comment-textarea">
         {{ Form::textarea('comment', null,['class' => 'form-control ', 'required' => 'required' , 'placeholder' => 'Comment']) }}
      </div>
      {{ Form::submit('Send', ['class' => 'btn btn-send']) }}
   </div>
</div>
{{ Form::close() }} 
@endsection

@section('after-scripts')

<script>
   $(function () {

      $(".btn-contact-us").click(function (e) {
         $(".form-we-help-you").toggle();
         e.preventDefault();
      });
//      $.grid.isotope({
//         filter: '*',
//         itemSelector: '.grid-item'
////         layoutMode: 'fitRows'
//      });

   });


</script>
@endsection 
