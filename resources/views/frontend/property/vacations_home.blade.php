@extends ('frontend.layouts.app')

@section ('title', ('Vacations'))

@section('after-styles')
{{ Html::style(mix('css/home.css')) }}
@endsection 

@section('content') 
<div class="row">
    <div id="owl-carousel" class="owl-carousel owl-theme owl-loaded owl-drag" >
        <div class="item properties-for-vacation-bg-img ">
            <img src="/img/frontend/vacation.jpg" class="img-responsive" />
            <div class="text-heading">
                <a>
                    <h1 class="vacation-heading">Properties For Vacation</h1>
                    <p class="vacation-para">Listings Will Help You <span>Relax!</span></p>
                </a>
            </div>
        </div>

        <div class="item properties-for-vacation-bg-img ">
            <img src="/img/frontend/vacation.jpg" class="img-responsive" />
            <div class="text-heading">
                <a>
                    <h1 class="vacation-heading">Properties For Vacation</h1>
                    <p class="vacation-para">Listings Will Help You <span>Relax!</span></p>
                </a>
            </div>
        </div>
        <div class="item properties-for-vacation-bg-img ">
            <img src="/img/frontend/vacation.jpg" class="img-responsive" />
            <div class="text-heading">
                <a>
                    <h1 class="vacation-heading">Properties For Vacation</h1>
                    <p class="vacation-para">Listings Will Help You <span>Relax!</span></p>
                </a>
            </div>
        </div>
    </div>
</div>
@include('frontend.common-home-icon.common_home_icon')
<div class="row owner-sol-offers-row">
    <div class="container">
        <div class="col-sm-12 col-xs-12  owner-sol-offers">
            <h3>Our Owner Solutions Offer</h3>
            <p>Powerful Simplicity, Confidence, and Complete Control</p>
            <div class="container bottom-para">
                <p>We give homeowners all the resources they need to sell or rent their home for money and zero out-of-pocket fees.  We give buyers and 
                    renters the negotiation power they need to get the best deal on their future home. Because when a homeowner saves on commission, so do 
                    potential prospects..it’s a win-win!
                </p>
            </div>
        </div>
    </div>
</div>
<div class="row col-xs 12 all-icons-row">
    <div class="container">
        <div class="col-sm-12 col-xs-12 home-tools-row">
            <div class="col-sm-4 col-xs-12 img-div">
                <img src="../../img/frontend/icon1.png" class="img-responsive img-tools"> 
                <p>Access to free premium home<br>tools</p>
                <div class="col-sm-12 col-xs-12 btn-read-more">
                    <a href="#" class="btn">Read More</a>
                </div>
            </div>
            <div class="col-sm-4 col-xs-12 img-div">
                <img src="../../img/frontend/icon2.png" class="img-responsive">
                <p>Professional home buying & renting<br>guidance.</p>
                <div class="col-sm-12 col-xs-12 btn-read-more">
                    <a href="#" class="btn">Read More</a>
                </div>
            </div>
            <div class="col-sm-4 col-xs-12 img-div marketplace-div">
                <img src="../../img/frontend/icon3.png" class="img-responsive">
                <p>Marketplace of trusted service<br>providers.</p>
                <div class="col-sm-12 col-xs-12 btn-read-more">
                    <a href="#" class="btn">Read More</a>
                </div>
            </div>
        </div>
    </div>
</div>
@include('frontend.common-home-icon.common_home_icon')
<div class="row recent-listings">
    <div class="container">
        <div class="heading-para">
            <h3>Recent Listings</h3>
            <p>View our recent listings</p>
        </div>
        <div class="col-sm-12 images-row">
            <div class="row">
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
    </div>
</div>
<div class="row explore-our-listings">
    <div>
        <a href="{{route('frontend.vacationSearch')}}" class="btn btn-lg">Explore our Listings</a>
    </div>
</div>
<div class="row realtors-contractors-bg-img"> 
    <img src="/img/frontend/contact_image2.png" class="img-responsive" />
    <div class="container">
        <div class="realtors-contractors-text">
            <div class="col-md-8 col-sm-10 col-xs-10 heading">
                <h2>Realtors, Property Managers, Travel Agencies, Attorneys, and Contractors</h2>
            </div>
            <div class="col-sm-12 col-xs-12 connect-with-us">
                <a href="{{ route('frontend.businessCreate') }}" class="btn btn-lg">Connect with us</a>
            </div>
            <div class="col-sm-12 col-xs-12 contact-us">
                <p>Need some assistance?<a href="#" class="btn btn-lg btn-contact-us">Contact us</a></p>
            </div>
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

        $(".btn-contact-us").click(function (e) {
            $(".form-we-help-you").toggle();
            e.preventDefault();
        });

        $("#owl-carousel").owlCarousel({
            responsive: {
                0: {
                    items: 1
                },
                480: {
                    items: 1
                },
                767: {
                    items: 1
                },
                991: {
                    items: 1
                }
            }
        });

    });


</script>
@endsection 

