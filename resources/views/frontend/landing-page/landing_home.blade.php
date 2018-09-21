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
<!--<div class="wrapper listing">  
    <div class="container"> 
        <div class="col-lg-12">
            <div class="img-home-icon">
                @include('frontend.common-home-icon.common_home_icon')
            </div>
            <h3 class="heading-para">Recent Listings</h3>
            <div class="bs-example bs-example-tabs" role="tabpanel" data-example-id="togglable-tabs">
                <ul id="myTab" class="nav nav-tabs nav-tabs-responsive text-center" role="tablist">       
                    <a class="btn btn-sm btn-main active" href="#home" role="presentation" id="home-tab" role="tab" data-toggle="tab" aria-controls="home" aria-expanded="true">
                        <span class="tab-text">Rent</span>
                    </a>           
                    <a href="#profile" class="btn btn-sm btn-main" role="tab" id="profile-tab" data-toggle="tab" aria-controls="profile">
                        <span class="tab-text">Sale</span>
                    </a>    
                    <a href="#samsa" class="btn btn-sm btn-main" role="tab" id="samsa-tab" data-toggle="tab" aria-controls="samsa">
                        <span class="tab-text">Vacation</span> 
                    </a>   
                </ul>

    <img src="https://benishop.co/imgcdn/800/http/4.bp.blogspot.com/-FtY-30m6u_Q/Un4kSRZKaQI/AAAAAAAABqQ/N0d-dwo9bBg/s1600/House-+HD-Wallpapers1391124.jpg_.jpg" style="width:100%">
<img src="https://benishop.co/imgcdn/800/http/1.bp.blogspot.com/--_CVZTFHub4/Un4kUxcXEbI/AAAAAAAABqo/cBm5ASbF9sk/s1600/House-+HD-Wallpapers139119.jpg_.jpg" style="width:100%">
<img src="http://freezylist.lusites.xyz/storage/2018-09-14-08-14-55/k2cilwB2k3azL0OKB48bhFqohrj2Gr8H7zUwha5i.jpeg" style="width:100%"></div>
<div class="column">
<img src="https://benishop.co/imgcdn/1024/http/3.bp.blogspot.com/-xf8ul8It6n8/Un4kOeErKZI/AAAAAAAABpQ/K_2yI8yhzW8/s1600/House-+HD-Wallpapers1391116.jpg_.jpg" style="width:100%">
<img src="https://benishop.co/imgcdn/800/http/2.bp.blogspot.com/-s0dQRycLFSs/Un4hcQtbqcI/AAAAAAAABoM/t6zisX1CZRY/s1600/House-+HD-Wallpapers139115.jpg_.jpg" style="width:100%">
</div> 
<div class="column">
<img src="https://benishop.co/imgcdn/800/http/4.bp.blogspot.com/-S0s7DJL5K64/U6vtowvZRxI/AAAAAAAAEvY/3-CPuidtPnk/s1600/Beautiful-House-Wallpapers-HD-With-Pool.jpg_.jpg" style="width:100%">
<img src="https://benishop.co/imgcdn/800/http/3.bp.blogspot.com/-oaG8cxgeHoQ/Un4kPOLX73I/AAAAAAAABpc/X--E-Uf5p6o/s1600/House-+HD-Wallpapers1391117.jpg_.jpg" style="width:100%">
<img src="https://benishop.co/imgcdn/800/http/coda-craven.org/wp-content/uploads/2016/10/beautiful-house--coda-craven-1280x1200.jpg_.jpg" style="width:100%">
</div> 
<div class="column">
<img src="https://benishop.co/imgcdn/1024/http/3.bp.blogspot.com/-xf8ul8It6n8/Un4kOeErKZI/AAAAAAAABpQ/K_2yI8yhzW8/s1600/House-+HD-Wallpapers1391116.jpg_.jpg" style="width:100%">
<img src="https://benishop.co/imgcdn/800/http/4.bp.blogspot.com/-S0s7DJL5K64/U6vtowvZRxI/AAAAAAAAEvY/3-CPuidtPnk/s1600/Beautiful-House-Wallpapers-HD-With-Pool.jpg_.jpg" style="width:100%">
<img src="https://benishop.co/imgcdn/800/http/4.bp.blogspot.com/-FtY-30m6u_Q/Un4kSRZKaQI/AAAAAAAABqQ/N0d-dwo9bBg/s1600/House-+HD-Wallpapers1391124.jpg_.jpg" style="width:100%">
</div> 
                <div id="myTabContent" class="tab-content">
                    <div role="tabpanel" class="tab-pane fade in active" id="home" aria-labelledby="home-tab">
                        <div class="row">
                            <div class="col-sm-3 col-xs-6 image-div">
                                <a href="#">   
                                    <div class="listing-image-div">
                                        <img src="https://benishop.co/imgcdn/800/http/4.bp.blogspot.com/-S0s7DJL5K64/U6vtowvZRxI/AAAAAAAAEvY/3-CPuidtPnk/s1600/Beautiful-House-Wallpapers-HD-With-Pool.jpg_.jpg" class="img-responsive image" alt="property_image"/>
                                        <div class="overlay">
                                            <div class="text">
                                                <h4>$1,200.00</h4>
                                                <p>7</p>
                                                <p>4250</p>
                                                <h6 class="single_fam">Townhouse</h6>
                                            </div>
                                        </div>
                                    </div>                             
                                </a>
                            </div> 
                            <div class="col-sm-3 col-xs-6 image-div">
                                <a href="#">  
                                    <div class="listing-image-div">
                                        <img src="https://benishop.co/imgcdn/800/http/4.bp.blogspot.com/-S0s7DJL5K64/U6vtowvZRxI/AAAAAAAAEvY/3-CPuidtPnk/s1600/Beautiful-House-Wallpapers-HD-With-Pool.jpg_.jpg" class="img-responsive image" alt="property_image"/>
                                        <div class="overlay">
                                            <div class="text">
                                                <h4>$1,200.00</h4>
                                                <p>7</p>
                                                <p>4250</p>
                                                <h6 class="single_fam">Townhouse</h6>
                                            </div>
                                        </div>
                                    </div>                             
                                </a>
                            </div> 
                            <div class="col-sm-3 col-xs-6 image-div">
                                <a href="#">  
                                    <div class="listing-image-div">
                                        <img src="https://benishop.co/imgcdn/800/http/4.bp.blogspot.com/-S0s7DJL5K64/U6vtowvZRxI/AAAAAAAAEvY/3-CPuidtPnk/s1600/Beautiful-House-Wallpapers-HD-With-Pool.jpg_.jpg" class="img-responsive image" alt="property_image"/>
                                        <div class="overlay">
                                            <div class="text">
                                                <h4>$1,200.00</h4>
                                                <p>7</p>
                                                <p>4250</p>
                                                <h6 class="single_fam">Townhouse</h6>
                                            </div>
                                        </div>
                                    </div>                             
                                </a>
                            </div> 
                            <div class="col-sm-3 col-xs-6 image-div">
                                <a href="#">  
                                    <div class="listing-image-div">
                                        <img src="https://benishop.co/imgcdn/800/http/4.bp.blogspot.com/-S0s7DJL5K64/U6vtowvZRxI/AAAAAAAAEvY/3-CPuidtPnk/s1600/Beautiful-House-Wallpapers-HD-With-Pool.jpg_.jpg" class="img-responsive image" alt="property_image"/>
                                        <div class="overlay">
                                            <div class="text">
                                                <h4>$1,200.00</h4>
                                                <p>7</p>
                                                <p>4250</p>
                                                <h6 class="single_fam">Townhouse</h6>
                                            </div>
                                        </div>
                                    </div>                             
                                </a>
                            </div> 
                           
                        </div>
                    </div>
                    <div role="tabpanel" class="tab-pane fade" id="profile" aria-labelledby="profile-tab">
                        <div class="row">
                            <div class="col-sm-3 col-xs-6 image-div">
                                <a href="#">  
                                    <div class="listing-image-div">
                                        <img src="https://benishop.co/imgcdn/800/http/4.bp.blogspot.com/-S0s7DJL5K64/U6vtowvZRxI/AAAAAAAAEvY/3-CPuidtPnk/s1600/Beautiful-House-Wallpapers-HD-With-Pool.jpg_.jpg" class="img-responsive image" alt="property_image"/>
                                        <div class="overlay">
                                            <div class="text">
                                                <h4>$1,200.00</h4>
                                                <p>7</p>
                                                <p>4250</p>
                                                <h6 class="single_fam">Townhouse</h6>
                                            </div>
                                        </div>
                                    </div>                             
                                </a>
                            </div> 
                            <div class="col-sm-3 col-xs-6 image-div">
                                <a href="#">  
                                    <div class="listing-image-div">
                                        <img src="https://benishop.co/imgcdn/800/http/4.bp.blogspot.com/-S0s7DJL5K64/U6vtowvZRxI/AAAAAAAAEvY/3-CPuidtPnk/s1600/Beautiful-House-Wallpapers-HD-With-Pool.jpg_.jpg" class="img-responsive image" alt="property_image"/>
                                        <div class="overlay">
                                            <div class="text">
                                                <h4>$1,200.00</h4>
                                                <p>7</p>
                                                <p>4250</p>
                                                <h6 class="single_fam">Townhouse</h6>
                                            </div>
                                        </div>
                                    </div>                             
                                </a>
                            </div> 
                            <div class="col-sm-3 col-xs-6 image-div">
                                <a href="#">  
                                    <div class="listing-image-div">
                                        <img src="https://benishop.co/imgcdn/800/http/4.bp.blogspot.com/-S0s7DJL5K64/U6vtowvZRxI/AAAAAAAAEvY/3-CPuidtPnk/s1600/Beautiful-House-Wallpapers-HD-With-Pool.jpg_.jpg" class="img-responsive image" alt="property_image"/>
                                        <div class="overlay">
                                            <div class="text">
                                                <h4>$1,200.00</h4>
                                                <p>7</p>
                                                <p>4250</p>
                                                <h6 class="single_fam">Townhouse</h6>
                                            </div>
                                        </div>
                                    </div>                             
                                </a>
                            </div> 
                            <div class="col-sm-3 col-xs-6 image-div">
                                <a href="#">  
                                    <div class="listing-image-div">
                                        <img src="https://benishop.co/imgcdn/800/http/4.bp.blogspot.com/-S0s7DJL5K64/U6vtowvZRxI/AAAAAAAAEvY/3-CPuidtPnk/s1600/Beautiful-House-Wallpapers-HD-With-Pool.jpg_.jpg" class="img-responsive image" alt="property_image"/>
                                        <div class="overlay">
                                            <div class="text">
                                                <h4>$1,200.00</h4>
                                                <p>7</p>
                                                <p>4250</p>
                                                <h6 class="single_fam">Townhouse</h6>
                                            </div>
                                        </div>
                                    </div>                             
                                </a>
                            </div> 
                           
                        </div>
                    </div>
                    <div role="tabpanel" class="tab-pane fade" id="samsa" aria-labelledby="samsa-tab">
                        <div class="row">
                            <div class="col-sm-3 col-xs-6 image-div">
                                <a href="#">  
                                    <div class="listing-image-div">
                                        <img src="https://benishop.co/imgcdn/800/http/4.bp.blogspot.com/-S0s7DJL5K64/U6vtowvZRxI/AAAAAAAAEvY/3-CPuidtPnk/s1600/Beautiful-House-Wallpapers-HD-With-Pool.jpg_.jpg" class="img-responsive image" alt="property_image"/>
                                        <div class="overlay">
                                            <div class="text">
                                                <h4>$1,200.00</h4>
                                                <p>7</p>
                                                <p>4250</p>
                                                <h6 class="single_fam">Townhouse</h6>
                                            </div>
                                        </div>
                                    </div>                             
                                </a>
                            </div> 
                            <div class="col-sm-3 col-xs-6 image-div">
                                <a href="#">  
                                    <div class="listing-image-div">
                                        <img src="https://benishop.co/imgcdn/800/http/4.bp.blogspot.com/-S0s7DJL5K64/U6vtowvZRxI/AAAAAAAAEvY/3-CPuidtPnk/s1600/Beautiful-House-Wallpapers-HD-With-Pool.jpg_.jpg" class="img-responsive image" alt="property_image"/>
                                        <div class="overlay">
                                            <div class="text">
                                                <h4>$1,200.00</h4>
                                                <p>7</p>
                                                <p>4250</p>
                                                <h6 class="single_fam">Townhouse</h6>
                                            </div>
                                        </div>
                                    </div>                             
                                </a>
                            </div> 
                            <div class="col-sm-3 col-xs-6 image-div">
                                <a href="#">  
                                    <div class="listing-image-div">
                                        <img src="https://benishop.co/imgcdn/800/http/4.bp.blogspot.com/-S0s7DJL5K64/U6vtowvZRxI/AAAAAAAAEvY/3-CPuidtPnk/s1600/Beautiful-House-Wallpapers-HD-With-Pool.jpg_.jpg" class="img-responsive image" alt="property_image"/>
                                        <div class="overlay">
                                            <div class="text">
                                                <h4>$1,200.00</h4>
                                                <p>7</p>
                                                <p>4250</p>
                                                <h6 class="single_fam">Townhouse</h6>
                                            </div>
                                        </div>
                                    </div>                             
                                </a>
                            </div> 
                            <div class="col-sm-3 col-xs-6 image-div">
                                <a href="#">  
                                    <div class="listing-image-div">
                                        <img src="https://benishop.co/imgcdn/800/http/4.bp.blogspot.com/-S0s7DJL5K64/U6vtowvZRxI/AAAAAAAAEvY/3-CPuidtPnk/s1600/Beautiful-House-Wallpapers-HD-With-Pool.jpg_.jpg" class="img-responsive image" alt="property_image"/>
                                        <div class="overlay">
                                            <div class="text">
                                                <h4>$1,200.00</h4>
                                                <p>7</p>
                                                <p>4250</p>
                                                <h6 class="single_fam">Townhouse</h6>
                                            </div>
                                        </div>
                                    </div>                             
                                </a>
                            </div>                           
                        </div> 
                    </div>

                </div>
            </div> 
        </div>
    </div>
</div>-->
<div class="row btn-main-support-div"> 
   <div class="container btn-main-support-row">
      <div class="filter-button-group">
         <a data-filter="main" class="btn btn-sm btn-main">Main</a>
         <a  data-filter="support" class="btn btn-sm btn-support">Support</a>
      </div>
      <div class="col-sm-12 images-row"> 
         <div class="row grid">
            <div class="col-sm-3 col-xs-6 image-div main-support-img" data-filter="main">
               <img src="https://benishop.co/imgcdn/800/http/4.bp.blogspot.com/-S0s7DJL5K64/U6vtowvZRxI/AAAAAAAAEvY/3-CPuidtPnk/s1600/Beautiful-House-Wallpapers-HD-With-Pool.jpg_.jpg" class="img-responsive">
            </div> 
            <div class="col-sm-3 col-xs-6 image-div main-support-img" data-filter="support">
               <img src="https://benishop.co/imgcdn/800/http/4.bp.blogspot.com/-S0s7DJL5K64/U6vtowvZRxI/AAAAAAAAEvY/3-CPuidtPnk/s1600/Beautiful-House-Wallpapers-HD-With-Pool.jpg_.jpg" class="img-responsive">
            </div>
            <div class="col-sm-3 col-xs-6 image-div main-support-img" data-filter="main">
               <img src="https://benishop.co/imgcdn/800/http/4.bp.blogspot.com/-S0s7DJL5K64/U6vtowvZRxI/AAAAAAAAEvY/3-CPuidtPnk/s1600/Beautiful-House-Wallpapers-HD-With-Pool.jpg_.jpg" class="img-responsive">
            </div>
            <div class="col-sm-3 col-xs-6 image-div main-support-img" data-filter="support">
               <img src="https://benishop.co/imgcdn/800/http/4.bp.blogspot.com/-S0s7DJL5K64/U6vtowvZRxI/AAAAAAAAEvY/3-CPuidtPnk/s1600/Beautiful-House-Wallpapers-HD-With-Pool.jpg_.jpg" class="img-responsive">
            </div>
            <div class="col-sm-3 col-xs-6 image-div main-support-img" data-filter="main">
               <img src="https://benishop.co/imgcdn/800/http/4.bp.blogspot.com/-S0s7DJL5K64/U6vtowvZRxI/AAAAAAAAEvY/3-CPuidtPnk/s1600/Beautiful-House-Wallpapers-HD-With-Pool.jpg_.jpg" class="img-responsive">
            </div>
            <div class="col-sm-3 col-xs-6 image-div main-support-img" data-filter="support">
               <img src="https://benishop.co/imgcdn/800/http/4.bp.blogspot.com/-S0s7DJL5K64/U6vtowvZRxI/AAAAAAAAEvY/3-CPuidtPnk/s1600/Beautiful-House-Wallpapers-HD-With-Pool.jpg_.jpg" class="img-responsive">
            </div>
            <div class="col-sm-3 col-xs-6 image-div main-support-img" data-filter="main">
               <img src="https://benishop.co/imgcdn/800/http/4.bp.blogspot.com/-S0s7DJL5K64/U6vtowvZRxI/AAAAAAAAEvY/3-CPuidtPnk/s1600/Beautiful-House-Wallpapers-HD-With-Pool.jpg_.jpg" class="img-responsive">
            </div>
            <div class="col-sm-3 col-xs-6 image-div main-support-img" data-filter="support">
               <img src="https://benishop.co/imgcdn/800/http/4.bp.blogspot.com/-S0s7DJL5K64/U6vtowvZRxI/AAAAAAAAEvY/3-CPuidtPnk/s1600/Beautiful-House-Wallpapers-HD-With-Pool.jpg_.jpg" class="img-responsive"> 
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
            carouselWidth: 1140,
            carouselHeight: 383, 
            directionNav: true,
            buttonNav: 'bullets',
            frontWidth: 500, 
            frontHeight: 380, 
            responsive: true,
            shadow: false,
            reflection: false,
            autoplay: false
        });
    });

    (function ($) {

        'use strict';

        $(document).on('show.bs.tab', '.nav-tabs-responsive [data-toggle="tab"]', function (e) {
            var $target = $(e.target);
            var $tabs = $target.closest('.nav-tabs-responsive');
            var $current = $target.closest('li');
            var $parent = $current.closest('li.dropdown');
            $current = $parent.length > 0 ? $parent : $current;
            var $next = $current.next();
            var $prev = $current.prev();
            var updateDropdownMenu = function ($el, position) {
                $el
                        .find('.dropdown-menu')
                        .removeClass('pull-xs-left pull-xs-center pull-xs-right')
                        .addClass('pull-xs-' + position);
            };

            $tabs.find('>li').removeClass('next prev');
            $prev.addClass('prev');
            $next.addClass('next');

            updateDropdownMenu($prev, 'left');
            updateDropdownMenu($current, 'center');
            updateDropdownMenu($next, 'right');
        });

    })(jQuery);
</script>
@endsection 
