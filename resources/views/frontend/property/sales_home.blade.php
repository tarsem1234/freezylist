@extends ('frontend.layouts.app')

@section ('title', ('Sales'))

@section('after-styles')
{{ Html::style(mix('css/home.css')) }}
@endsection 

@section('content')
<div class="container-fluid">
   <div class="row properties-for-sale-bg-img">
      <div class="properties-sale-text">
         <a>
            <h1>Properties For Sale</h1>
            <p>Listings Will Help You <span>Relax!</span></p>
         </a>
      </div>
   </div>
   <div class="row owner-sol-offers-row">
      <div class="col-sm-offset-1 col-sm-10 col-sm-offset-1  owner-sol-offers">
         <div class="col-sm-12 heading-para">
            <h3>Our Owner Solutions Offer</h3>
            <p>Powerful Simplicity, Confidence, and Complete Control</p>
            <p class="bottom-para">We give homeowners all the resources they need to sell or rent their home for money and zero out-of-pocket fees.  We give buyers and 
               renters the negotiation power they need to get the best deal on their future home. Because when a homeowner saves on commission, so do 
               potential prospects..it’s a win-win!
            </p>
         </div>
      </div>
   </div>
   <div class="row all-icons-row">
      <div class="col-sm-offset-1 col-sm-10 col-sm-offset-1  home-tools-row">
         <div class="col-sm-4 col-xs-8 img-div">
            <img src="../../img/frontend/icon1.png">
            <p>Access to free premium home<br>tools</p>
         </div>
         <div class="col-sm-4 col-xs-8 img-div">
            <img src="../../img/frontend/icon2.png">
            <p>Professional home buying & renting<br>guidance.</p>
         </div>
         <div class="col-sm-4 col-xs-8 img-div">
            <img src="../../img/frontend/icon3.png">
            <p>Marketplace of trusted service<br>providers.</p>
         </div>
      </div>
   </div>
   <div class="row read-more-bg-black">
      <div class="col-sm-offset-1 col-sm-10 col-sm-offset-1 read-more-row">
         <div class="col-sm-4 read-more-info">
            <a href="#">Read More</a>
         </div>
         <div class="col-sm-4 read-more-info">
            <a href="#">Read More</a>
         </div>
         <div class="col-sm-4 read-more-info">
            <a href="#">Read More</a>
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
            <img src="../../img/frontend/image1.png">
         </div>
         <div class="col-sm-4 col-xs-12 recent-listings-img">
            <img src="../../img/frontend/image2.png">
         </div>
         <div class="col-sm-4 col-xs-12 recent-listings-img">
            <img src="../../img/frontend/image3.png">
         </div>
      </div>
   </div>
   <div class="row explore-our-listings">
      <a>Explore our Listings</a>
   </div>
   <div class="row realtors-contractors-bg-img">
      <div class="realtors-contractors-text">
         <a>
            <h2>Realtors, Property Managers, Travel Agencies, Attorneys, and Contractors</h2>
           
         </a>
      </div>
   </div>
   Realtors, Property Managers, Travel Agencies, Attorneys, and Contractors
</div>
@endsection

@section('after-scripts')

<script>
   $(function () {


   });


</script>
@endsection 
