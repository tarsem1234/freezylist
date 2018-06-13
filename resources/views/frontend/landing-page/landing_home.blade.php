@extends ('frontend.layouts.app')

@section ('title', ('Landing-Page'))

@section('after-styles')
{{ Html::style(mix('css/landing-page.css')) }}
@endsection 

@section('content')
<!--<div class="container-fluid">-->
<div class="row bg-img">
   <img src="/img/frontend/landing-page.jpg" class="img-responsive" />
   <div class="jquery-carousel">
      <div class="carousel" id="jquery-carousel">
         <div class="col-sm-12 col-xs-12 slides">
            <div class="col-xs-12 slideItem">
               <a href="#"><img src="../../img/frontend/image3.png" class="img-responsive"></a>
               <div class="shadow">
                  <div class="shadowLeft"></div>
                  <div class="shadowMiddle"></div>
                  <div class="shadowRight"></div>
               </div>
            </div>
            <div class="col-xs-12 slideItem">
               <a href="#"><img src="../../img/frontend/image2.png" class="img-responsive"></a>
               <div class="shadow">
                  <div class="shadowLeft"></div>
                  <div class="shadowMiddle"></div>
                  <div class="shadowRight"></div>
               </div>
            </div>
            <div class="col-xs-12 slideItem">
               <a href="#"><img src="../../img/frontend/image3.png" class="img-responsive"></a>
               <div class="shadow">
                  <div class="shadowLeft"></div>
                  <div class="shadowMiddle"></div>
                  <div class="shadowRight"></div>
               </div>
            </div>
            <div class="col-xs-12 slideItem">
               <a href="#"><img src="../../img/frontend/image3.png" class="img-responsive"></a>
               <div class="shadow">
                  <div class="shadowLeft"></div>
                  <div class="shadowMiddle"></div>
                  <div class="shadowRight"></div>
               </div>
            </div>
            <div class="col-xs-12 slideItem">
               <a href="#"><img src="../../img/frontend/image3.png" class="img-responsive"></a>
               <div class="shadow">
                  <div class="shadowLeft"></div>
                  <div class="shadowMiddle"></div>
                  <div class="shadowRight"></div>
               </div>
            </div>
            <div class="slideItem">
               <a href="#"><img src="../../img/frontend/image3.png" class="img-responsive"></a>
               <div class="shadow">
                  <div class="shadowLeft"></div>
                  <div class="shadowMiddle"></div>
                  <div class="shadowRight"></div>
               </div>
            </div>
            <div class="col-xs-12 slideItem">
               <a href="#"><img src="../../img/frontend/image3.png" class="img-responsive"></a>
               <div class="shadow">
                  <div class="shadowLeft"></div>
                  <div class="shadowMiddle"></div>
                  <div class="shadowRight"></div>
               </div>
            </div>
            <div class="col-xs-12 slideItem">
               <a href="#"><img src="../../img/frontend/image3.png" class="img-responsive"></a>
               <div class="shadow">
                  <div class="shadowLeft"></div>
                  <div class="shadowMiddle"></div>
                  <div class="shadowRight"></div>
               </div>
            </div>
         </div> 
      </div>
   </div> 
</div>
<div class="row welcome-freezylist-row">
   <div class="container">
      <div class="col-sm-12 welcome-freezylist">
         <div class="col-sm-12  col-xs-12 heading-para">
            <h3>Welcome to Freezylist</h3>
            <p>Save Money & Stress by Hiring a Broker & Listing "By Owner" Simultaneously With Freezylist</p>
            <div class="container bottom-para">
               <p>
                  We give homeowners all the resources they need to sell or rent their home for money and zero out-of-pocket fees.  We give buyers and 
                  renters the negotiation power they need to get the best deal on their future home. Because when a homeowner saves on commission, so do 
                  potential prospects..it’s a win-win!
               </p>
            </div>
            <div class="col-sm-12 col-xs-12 btn-sign-up">
               <a href="#" class="btn btn-sm">Sign up</a>
            </div>   
         </div>
      </div>  
   </div>
</div>
<div class="row btn-main-support-div">
   <div class="container btn-main-support-row">
      <div class="filter-button-group">
         <a data-filter="main" class="btn btn-sm btn-main">Main</a>
         <a  data-filter="support" class="btn btn-sm btn-support">Support</a>
      </div>
      <div class="col-sm-12 images-row">
         <div class="row grid">
            <div class="col-sm-3 col-xs-6 main-support-img" data-filter="main">
               <img src="../../img/frontend/image3.png" class="img-responsive">
            </div>
            <div class="col-sm-3 col-xs-6 main-support-img" data-filter="support">
               <img src="../../img/frontend/banner.jpg" class="img-responsive">
            </div>
            <div class="col-sm-3 col-xs-6 main-support-img" data-filter="main">
               <img src="../../img/frontend/image3.png" class="img-responsive">
            </div>
            <div class="col-sm-3 col-xs-6 main-support-img" data-filter="support">
               <img src="../../img/frontend/banner.jpg" class="img-responsive">
            </div>
            <div class="col-sm-3 col-xs-6 main-support-img" data-filter="main">
               <img src="../../img/frontend/image3.png" class="img-responsive">
            </div>
            <div class="col-sm-3 col-xs-6 main-support-img" data-filter="support">
               <img src="../../img/frontend/banner.jpg" class="img-responsive">
            </div>
            <div class="col-sm-3 col-xs-6 main-support-img" data-filter="main">
               <img src="../../img/frontend/image3.png" class="img-responsive">
            </div>
            <div class="col-sm-3 col-xs-6 main-support-img" data-filter="support">
               <img src="../../img/frontend/banner.jpg" class="img-responsive">
            </div>
         </div>
      </div>
   </div>
</div>

<div class="row need-some-assistance"> 
   <div class="container">
      <div class="col-sm-12 col-xs-12">
         <p>
            Need some assistance?<a href="#" class="btn btn-lg btn-contact-us">Contact us</a>
         </p>
      </div>
   </div>
</div>

{{ Form::open(['class' => 'form-horizontal form-we-help-you','files' => 'true']) }}
<div class="form-div">
   <div class="container">
      <div class="heading">
         <h2>What can we help you with?</h2> 
         <p>LET’S TALK</p>
      </div>
      <div class="row inputs-field-textarea">
         <div class="col-sm-12 input-text-row">
            <div class="col-sm-6 col-xs-12 input-text">
               {{ Form::text('name', null,  ['class' => 'form-control', 'maxlength' => '191', 'required' => 'required', 'placeholder' => 'Name']) }}
            </div>
            <div class="col-sm-6 col-xs-12 input-text">
               {{ Form::text('email', null,  ['class' => 'form-control ', 'maxlength' => '191', 'required' => 'required', 'placeholder' => 'Email']) }}
            </div>
         </div>
         <div class="col-sm-12 input-text-row">
            <div class="col-sm-6 col-xs-12 input-text">
               {{ Form::text('phone', null,  ['class' => 'form-control ', 'maxlength' => '191', 'required' => 'required', 'placeholder' => 'Phone']) }}
            </div>
            <div class="col-sm-6 col-xs-12 input-text">
               {{ Form::text('address', null,  ['class' => 'form-control ', 'maxlength' => '191', 'required' => 'required', 'placeholder' => 'Address']) }}
            </div>
         </div>
         <div class="col-sm-12 textarea-comment">
            {{ Form::textarea('comment', null,['class' => 'form-control ', 'required' => 'required' , 'placeholder' => 'Comment']) }}
         </div>
         {{ Form::submit('Send', ['class' => 'btn btn-send']) }}
      </div>
   </div>
</div>
{{ Form::close() }} 
@endsection

@section('after-scripts')

<script>
   $(function () {

      /*form-open*/
      $(".btn-contact-us").click(function (e) {
         $(".form-we-help-you").toggle();
         e.preventDefault();
      });

      /*isotope-plugin*/
      var $grid = $('.grid').isotope({
         itemSelector: '.main-support-img'
//                 layoutMode: 'fitRows'
      });
      $('.filter-button-group a').on('click', function () {
         var filterValue = $(this).attr('data-filter');
         $grid.isotope({
            filter: function () {
               return $(this).attr('data-filter') === filterValue;
            }
         });
      });
      $('.filter-button-group a').first().trigger('click');

      /*jquery-carousel-plugin*/

      $('#jquery-carousel').carousel({
         carouselWidth: 930,
         carouselHeight: 330,
         directionNav: true,
         buttonNav: 'bullets',
         frontWidth: 400,
         frontHeight: 330,
         responsive: true,
         shadow: false,
//                backOpacity: 1,
         reflection: false,
         autoplay: false

//      hMargin: 0.4,
//      vMargin: 0.2,



      });
   });


</script>
@endsection 
