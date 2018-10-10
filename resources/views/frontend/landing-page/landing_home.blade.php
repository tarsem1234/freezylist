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
                <h3>Real Estate Solutions For a New Generation</h3>
                <p>A FREE &vert; ‘BY OWNER’ FOCUSED &vert; TECHNOLOGY PLATFORM FEATURING EXPANSIVE REAL ESTATE SOLUTONS</p>
                <div class="container bottom-para">
                    <p>
                        We get it, at this point you are thinking… “Every real estate platform says it’s new and innovative, yet they all do the same thing...” right?
                        Sadly, yes. Most simply list your property for a fee and/or reduced commission. However, we are not typical of the real estate industry.
                    </p>
                    <p>
                        We focus on real ‘By Owner’ Solutions and help navigate our users directly to the services which best suit their needs:
                        <span class="para-blue">Buying/Selling &vert; Renting/Leasing &vert; Vacation Rentals/Timeshares &vert; Support Networks & Consumer Reviews &vert; Local Networking &vert; Education &vert; Contract
                            Automation &vert; Electronic Signatures &vert; Availability and Scheduling Tools &vert; Messaging &vert; Integrated Search &vert; Free Contract Templates</span>
                    </p>
                    <p>
                        The results... see for yourself! Sign-up below or simply navigate via the links below to the service we can assist you with.
                    </p>
                    <div class="bottom-para-btns btns-green-blue">
                        <a href="" class="btn-blue">Consumer Sign-Up</a>
                        <a href="" class="btn-green">Business Sign-Up</a>
                    </div>
                    <p>
                        <span class="para-green">Did we mention our platform is 100% free for both consumers and businesses? - Why? Well that’s a long story... See our Blog for more details.</span>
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
<div class="wrapper listing main-support">    
    <div class="container"> 
        <div class="col-lg-12">
            <div class="img-home-icon">
                @include('frontend.common-home-icon.common_home_icon')
            </div>
            <h3 class="heading-para">Recent Listings</h3>
            <div class="bs-example bs-example-tabs" role="tabpanel" data-example-id="togglable-tabs">
                <ul id="myTab" class="nav nav-tabs nav-tabs-responsive text-center" role="tablist">       
                    <a class="btn btn-sm btn-main active" href="#home" role="presentation" id="home-tab" role="tab" data-toggle="tab" aria-controls="home" aria-expanded="true">
                        <span class="tab-text">Main</span>
                    </a>           
                    <a href="#profile" class="btn btn-sm btn-main btn-support" role="tab" id="profile-tab" data-toggle="tab" aria-controls="profile">
                        <span class="tab-text">Support</span>
                    </a>     
                </ul>
                <div id="myTabContent" class="tab-content">
                    <div role="tabpanel" class="tab-pane fade in active" id="home" aria-labelledby="home-tab">
                        <div class="row">
                            <div class="col-sm-3 col-xs-6 image-div">
                                <a href="{{route('frontend.sales-home')}}" target="_blank">    
                                    <div class="listing-image-div">
                                        <img src="../img/frontend/sale-list.jpg" class="img-responsive image" alt="property_image"/>  
                                        <div class="overlay">
                                            <div class="text-overlay-div">
                                                <button class="text-button">For Sale</button>
                                            </div>
                                        </div>
                                    </div>                              
                                </a>
                            </div> 
                            <div class="col-sm-3 col-xs-6 image-div">
                                <a href="{{route('frontend.rents-home')}}"  target="_blank">  
                                    <div class="listing-image-div">
                                        <img src="../img/frontend/rent-list.jpg" class="img-responsive image" alt="property_image"/> 
                                        <div class="overlay">
                                            <div class="text-overlay-div">
                                                <button class="text-button">For Rent</button> 
                                            </div>
                                        </div>
                                    </div>                             
                                </a>
                            </div> 
                            <div class="col-sm-3 col-xs-6 image-div">
                                <a href="{{route('frontend.vacations-home')}}" target="_blank">  
                                    <div class="listing-image-div">
                                        <img src="../img/frontend/vacation.jpg" class="img-responsive image" alt="property_image"/> 
                                        <div class="overlay">
                                            <div class="text-overlay-div">
                                                <button class="text-button">VRBO/Timeshare</button>
                                            </div>
                                        </div>
                                    </div>                             
                                </a>
                            </div> 
                            <div class="col-sm-3 col-xs-6 image-div"  target="_blank">
                                <a href="#">  
                                    <div class="listing-image-div">
                                        <img src="../img/frontend/blog.jpg" class="img-responsive image" alt="property_image"/>
                                        <div class="overlay">
                                            <div class="text-overlay-div">
                                                <button class="text-button">Coming Soon</button>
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
                                <a href="{{ route('frontend.learning.center') }}" target="_blank">  
                                    <div class="listing-image-div">
                                        <img src="../img/frontend/learning-center.jpg" class="img-responsive image" alt="property_image"/> 
                                        <div class="overlay">
                                            <div class="text-overlay-div">
                                                <button class="text-button">Learning Center</button>
                                            </div>
                                        </div>
                                    </div>                             
                                </a>
                            </div> 
                            <div class="col-sm-3 col-xs-6 image-div">
                                <a href="{{ url('/forums') }}"  target="_blank">   
                                    <div class="listing-image-div">
                                        <img src="../img/frontend/forum.jpg" class="img-responsive image" alt="property_image"/> 
                                        <div class="overlay">
                                            <div class="text-overlay-div">
                                                <button class="text-button">Forum</button> 
                                            </div>
                                        </div>
                                    </div>                              
                                </a>
                            </div> 
                            <div class="col-sm-3 col-xs-6 image-div">
                                <a href="{{ route('frontend.blogs') }}"  target="_blank">  
                                    <div class="listing-image-div">
                                        <img src="../img/frontend/blog.jpg" class="img-responsive image" alt="property_image"/> 
                                        <div class="overlay">
                                            <div class="text-overlay-div">
                                                <button class="text-button">Blog</button>
                                            </div>
                                        </div>
                                    </div>                             
                                </a> 
                            </div> 
                            <div class="col-sm-3 col-xs-6 image-div">
                                <a href="{{route('frontend.network.support')}}"  target="_blank">   
                                    <div class="listing-image-div">
                                        <img src="../img/frontend/support.jpg" class="img-responsive image" alt="property_image"/>
                                        <div class="overlay"> 
                                            <div class="text-overlay-div">
                                                <button class="text-button">Support network</button>
                                            </div>
                                        </div>
                                    </div>                             
                                </a>
                            </div> 
                            
                            <div class="col-sm-3 col-xs-6 image-div">
                                <a href="{{route('frontend.network.support')}}"  target="_blank">   
                                    <div class="listing-image-div">
                                        <img src="../img/frontend/social.jpg" class="img-responsive image" alt="property_image"/>
                                        <div class="overlay"> 
                                            <div class="text-overlay-div">
                                                <button class="text-button">Social network</button>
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
