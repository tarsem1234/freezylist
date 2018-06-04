@extends ('frontend.layouts.app')

@section ('title', ('Sales'))

@section('after-styles')
{{ Html::style(mix('css/home.css')) }}
@endsection 

@section('content') 
<!--<div class="container-fluid">-->
<div id="owl-carousel" class="owl-carousel owl-theme owl-loaded owl-drag" >
   <div class="item row properties-for-sale-bg-img ">
      <img src="/img/frontend/banner.jpg" class="img-responsive" />
      <div class="properties-sale-text">
         <a>
            <h1>Properties For Sale</h1>
            <p>Listings Will Help You <span>Relax!</span></p>
         </a>
      </div>
   </div>

   <div class="item row properties-for-sale-bg-img ">
      <img src="/img/frontend/banner.jpg" class="img-responsive" />
      <div class="properties-sale-text">
         <a>
            <h1>Properties For Sale</h1>
            <p>Listings Will Help You <span>Relax!</span></p>
         </a>
      </div>
   </div>
   <div class="item row properties-for-sale-bg-img ">
      <img src="/img/frontend/banner.jpg" class="img-responsive" />
      <div class="properties-sale-text">
         <a>
            <h1>Properties For Sale</h1>
            <p>Listings Will Help You <span>Relax!</span></p>
         </a>
      </div>
   </div>

<!--   <div class="owl-nav disabled">
      <button type="button" role="presentation" class="owl-prev">
         <span aria-label="Previous">Prev</span>
      </button>
      <button type="button" role="presentation" class="owl-next">
         <span aria-label="Next">Next</span>
      </button> 
   </div> -->
   <!--            <div class="owl-dots">
                  <button role="button" class="owl-dot active">
                     <span></span>
                  </button>
                  <button role="button" class="owl-dot">
                     <span></span>
                  </button>
                  <button role="button" class="owl-dot">
                     <span></span>
                  </button>
               </div> -->
</div>
<div class="row owner-sol-offers-row">
   <div class="col-sm-offset-1 col-sm-10 col-sm-offset-1  owner-sol-offers">
      <div class="col-sm-12 col-xs-12 heading-para">
         <h3>Our Owner Solutions Offer</h3>
         <p>Powerful Simplicity, Confidence, and Complete Control</p>
         <p class="bottom-para">We give homeowners all the resources they need to sell or rent their home for money and zero out-of-pocket fees.  We give buyers and 
            renters the negotiation power they need to get the best deal on their future home. Because when a homeowner saves on commission, so do 
            potential prospects..it’s a win-win!
         </p>
      </div>
   </div>
</div>
<div class="row col-xs 12 all-icons-row">
   <div class="col-sm-offset-1 col-sm-10 col-sm-offset-1  home-tools-row">
      <div class="col-sm-4 col-xs-12 img-div">
         <img src="../../img/frontend/icon1.png" class="img-responsive">
         <p>Access to free premium home<br>tools</p>
      </div>
      <div class="col-sm-4 col-xs-12 img-div">
         <img src="../../img/frontend/icon2.png" class="img-responsive">
         <p>Professional home buying & renting<br>guidance.</p>
      </div>
      <div class="col-sm-4 col-xs-12 img-div">
         <img src="../../img/frontend/icon3.png" class="img-responsive">
         <p>Marketplace of trusted service<br>providers.</p>
      </div>
   </div>
</div>
<div class="row read-more-bg-black">
   <div class="col-sm-offset-1 col-sm-10 col-sm-offset-1 read-more-row">
      <div class="col-sm-4 col-xs-4 read-more-info btn-display-none">
         <a href="#" class="btn">Read More</a>
      </div>
      <div class="col-sm-4 col-xs-12 read-more-info">
         <a href="#" class="btn">Read More</a>
      </div>
      <div class="col-sm-4 col-xs-4 read-more-info btn-display-none">
         <a href="#" class="btn">Read More</a>
      </div>
   </div>
</div>
<div class="row recent-listings">
   <div class="heading-para">
      <h3>Recent Listings</h3>
      <p>View our recent listings</p>
   </div>
   <div class="row images-row">
      <div class="col-sm-4 col-xs-12 recent-listings-img">
         <img src="../../img/frontend/image1.png" class="img-responsive">
      </div>
      <div class="col-sm-4 col-xs-12 recent-listings-img" class="img-responsive">
         <img src="../../img/frontend/image2.png">
      </div>
      <div class="col-sm-4 col-xs-12 recent-listings-img p-bottom-0" class="img-responsive">
         <img src="../../img/frontend/image3.png">
      </div>
   </div>
</div>
<div class="row explore-our-listings">
   <div>
      <a href="#" class="btn btn-lg">Explore our Listings</a>
   </div>
</div>
<div class="row realtors-contractors-bg-img"> 
   <img src="/img/frontend/contact_image2.png" class="img-responsive" />
   <div class="realtors-contractors-text">
      <div class="col-md-8 col-sm-10 col-xs-10 heading">
         <h2>Realtors, Property Managers, Travel Agencies, Attorneys, and Contractors</h2>
      </div>
      <div class="col-sm-12 col-xs-12 connect-with-us">
         <a href="#" class="btn btn-lg">Connect with us</a>
      </div>
      <div class="col-sm-12 col-xs-12 contact-us">
         <p>Need some assistance?<a href="#" class="btn btn-lg btn-contact-us">Contact us</a></p>
      </div>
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

      $("#owl-carousel").owlCarousel({
         responsive: {
            0: {
               items: 1
            },
            600: {
               items: 1
            },
            1000: {
               items: 1
            }
         }
      });

   });


</script>
@endsection 
