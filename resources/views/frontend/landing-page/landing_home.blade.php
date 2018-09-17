@extends ('frontend.layouts.app')
@section ('title', ('Home Page'))
@section('after-styles')
{{ Html::style(mix('css/landing-page.css')) }}
@endsection 
@section('content')
<div class="bg-img">
   <img src="/img/frontend/landing-page.jpg" class="img-responsive img-landing-page" />
   <div class="jquery-carousel">
      <div class="carousel" id="jquery-carousel">
         <div class="slides">
            <div class="slideItem"> 
               <a href="#"><img src="http://freezylist.lusites.xyz/storage/2018-08-08-09-08-49/YuxHFw4vuZudXDBewHi9TxFuFYXWaF24tuTgiiXo.jpeg" class="img-responsive"></a>
               <div class="shadow">
                  <div class="shadowLeft"></div>
                  <div class="shadowMiddle"></div> 
                  <div class="shadowRight"></div>
               </div>
            </div>
            <div class="slideItem">
               <a href="#"><img src="http://freezylist.lusites.xyz/storage/2018-08-16-10-06-17/Arrck2I1l4WEzhPuIarDTilnyxYATwoY7rpMeTYj.jpeg" class="img-responsive"></a>
               <div class="shadow">
                  <div class="shadowLeft"></div>
                  <div class="shadowMiddle"></div>
                  <div class="shadowRight"></div>
               </div>
            </div>
            <div class="slideItem">
               <a href="#"><img src="http://freezylist.lusites.xyz/storage/2018-09-14-08-21-19/8ky9bK9Yr0Dsb3T4cJHQNJqdCmLNwFCnOueS4Fga.jpeg" class="img-responsive"></a>
               <div class="shadow">
                  <div class="shadowLeft"></div>
                  <div class="shadowMiddle"></div>
                  <div class="shadowRight"></div>
               </div>
            </div>
            <div class="slideItem">
               <a href="#"><img src="http://freezylist.lusites.xyz/storage/2018-09-14-08-20-26/mnzvq4HHNaNJIizFl1zGfEiW9y8WWPXaCLNl1rKC.jpeg" class="img-responsive"></a>
               <div class="shadow">
                  <div class="shadowLeft"></div>
                  <div class="shadowMiddle"></div>
                  <div class="shadowRight"></div>
               </div>
            </div>
            <div class="slideItem">
               <a href="#"><img src="http://freezylist.lusites.xyz/storage/2018-09-14-08-14-55/k2cilwB2k3azL0OKB48bhFqohrj2Gr8H7zUwha5i.jpeg" class="img-responsive"></a>
               <div class="shadow">
                  <div class="shadowLeft"></div>
                  <div class="shadowMiddle"></div>
                  <div class="shadowRight"></div>
               </div>
            </div>
            <div class="slideItem">
               <a href="#"><img src="http://freezylist.lusites.xyz/storage/2018-09-14-08-20-26/mnzvq4HHNaNJIizFl1zGfEiW9y8WWPXaCLNl1rKC.jpeg" class="img-responsive"></a>
               <div class="shadow">
                  <div class="shadowLeft"></div>
                  <div class="shadowMiddle"></div>
                  <div class="shadowRight"></div>
               </div>
            </div>
            <div class="slideItem">
               <a href="#"><img src="http://freezylist.lusites.xyz/storage/2018-08-08-09-08-49/YuxHFw4vuZudXDBewHi9TxFuFYXWaF24tuTgiiXo.jpeg" class="img-responsive"></a>
               <div class="shadow">
                  <div class="shadowLeft"></div>
                  <div class="shadowMiddle"></div>
                  <div class="shadowRight"></div>
               </div>
            </div>
            <div class="slideItem">
               <a href="#"><img src="http://www.freezylist.com/uploads/792391_1532418716.jpeg" class="img-responsive"></a>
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
      <div class="img-home-icon">
         @include('frontend.common-home-icon.common_home_icon')
      </div>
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
            <?php if (!Auth::check()) { ?>
               <div class="col-sm-12 col-xs-12 btn-sign-up">
                  <a href="{{ route('frontend.userCreate') }}" class="btn btn-user">Signup For User </a>
                  <a href="{{ route('frontend.businessCreate') }}" class="btn btn-business">Signup For Business</a>
               </div>
            <?php } ?>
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
               <img src="../../img/frontend/image3.png" class="img-responsive">
            </div>
            <div class="col-sm-3 col-xs-6 main-support-img" data-filter="main">
               <img src="../../img/frontend/image3.png" class="img-responsive">
            </div>
            <div class="col-sm-3 col-xs-6 main-support-img" data-filter="support">
               <img src="../../img/frontend/image3.png" class="img-responsive">
            </div>
            <div class="col-sm-3 col-xs-6 main-support-img" data-filter="main">
               <img src="../../img/frontend/image3.png" class="img-responsive">
            </div>
            <div class="col-sm-3 col-xs-6 main-support-img" data-filter="support">
               <img src="../../img/frontend/image3.png" class="img-responsive">
            </div>
            <div class="col-sm-3 col-xs-6 main-support-img" data-filter="main">
               <img src="../../img/frontend/image3.png" class="img-responsive">
            </div>
            <div class="col-sm-3 col-xs-6 main-support-img" data-filter="support">
               <img src="../../img/frontend/image2.png" class="img-responsive"> 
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
@include('frontend.form-contact-us.form_contact_us')
@endsection

@section('after-scripts')

<script>

   $(function () {

      $('.form-we-help-you').validate({
         rules: {
            email: {
               email: true
            }
         },
         messages: {
            name: "Please enter your name",
            email: {
               required: "Please fill your email id",
               email: "Please enter your correct email id"
            },
            phone: "Please enter your phone number",
            address: "Please enter your address",
            comment: "Plese share your views"
         }
      });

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
         carouselWidth: 1170,
         carouselHeight: 383,   
         directionNav: true,
         buttonNav: 'bullets',
         frontWidth: 500,
         frontHeight: 390, 
         responsive: true,
         shadow: false,
         reflection: false,
         autoplay: false
      });
   });


</script>
@endsection 
 