
@extends ('frontend.layouts.app')
@section ('title', ('Vacation Rental'))
@section('after-styles')
{{ Html::style(mix('css/contact.css')) }}
{{ Html::style(mix('css/dashboard.css')) }}
{{ Html::style(mix('css/vacation-search.css')) }}
{{ Html::style(mix('css/sale-rent-search.css')) }}
@endsection
@section('content')
<div class="vacation-rental">
    <div class="content-wrapper register-page contact-page">
        <div class="row">
            <div class="col-md-12">
                <div class="row">
                    <div class="contact-banner">
                        <div class="text">Vacation Rental</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row search-property-row">
        <div class="container nested-div">
            <div class="row bg-white">
                <div class="col-sm-12 bg-black">
                    <div class=" search-property-text">
                        <h4>Search Property</h4>
                    </div>
                    <div class="btn-list-map-view">
                        <a class="btn btn-list-view abc" data-show="list-view-section">List View</a>
                        <a class="btn btn-map-view abc" data-show="images-row">Map View</a> 
                    </div>
                </div>  
                <div class="col-sm-12 img-filter">
                    <img src="../../img/frontend/filter.jpg" class="img-responsive">
                </div>
                {{ Form::open(['route' => 'frontend.vacationSearching', 'class' => 'form-horizontal', 'method'=>'get']) }}
                <div class="col-sm-12 form-search-property">
                    <div class="col-sm-12 nested-div">
                        <div class="col-md-2 col-sm-4 formItem">
                            <div class="select formField">
                                <select class="form-control" name="type" id="type">
                                    <option value="Sale">Catgeory</option>
                                    <option value="Rent">2</option>
                                </select>
                            </div>
                            <div class="select__arrow"></div>
                        </div>
                        <div class="col-md-2 col-sm-4 formItem">
                            <div class="select formField">
                                <select class="form-control" name="radius" id="radius">
                                    <option value="">Region</option>
                                    <option value="">list</option>
                                    <option value="">list</option>
                                    <option value="">list</option>
                                    <option value="">list</option>
                                </select>
                            </div>
                            <div class="select__arrow"></div>
                        </div>

                        <div class="col-md-2 col-sm-4 formItem less-filter">
                            <div class="select formField">
                                <select class="form-control" name="radius" id="radius">
                                    <option value="">Subregion</option>
                                    <option value="">list</option>
                                    <option value="">list</option>
                                    <option value="">list</option>
                                    <option value="">list</option>
                                </select>
                            </div>
                            <div class="select__arrow"></div>
                        </div>


                        <div class="col-md-2 col-sm-4 formItem less-filter">
                            <div class="select formField">
                                <select class="form-control" name="radius" id="radius">
                                    <option value="">Country</option>
                                    <option value="">list</option>
                                    <option value="">list</option>
                                    <option value="">list</option>
                                    <option value="">list</option>
                                </select>
                            </div>
                            <div class="select__arrow"></div>
                        </div>


                        <div class="col-md-2 col-sm-4 formItem less-filter">
                            <div class="select formField">
                                <select class="form-control" name="radius" id="radius">
                                    <option value="">US State</option>
                                    <option value="">list</option>
                                    <option value="">list</option>
                                    <option value="">list</option>
                                    <option value="">list</option>
                                </select>
                            </div>
                            <div class="select__arrow"></div>
                        </div>
                        <div class="col-md-2 col-sm-4 formItem less-filter">
                            <div class="select formField">
                                <select class="form-control" name="radius" id="radius">
                                    <option value="">City</option>
                                    <option value="">list</option>
                                    <option value="">list</option>
                                    <option value="">list</option>
                                    <option value="">list</option>
                                </select>
                            </div>
                            <div class="select__arrow"></div>
                        </div>

                        <div class="col-md-2 col-sm-4 formItem less-filter">
                            <div class="select formField">
                                <select class="form-control" name="radius" id="radius">
                                    <option value="">US Cities</option>
                                    <option value="">list</option>
                                    <option value="">list</option>
                                    <option value="">list</option>
                                    <option value="">list</option>
                                </select>
                            </div>
                            <div class="select__arrow"></div>
                        </div>

                        <div class="col-md-2 col-sm-4 formItem less-filter">
                            <div class="select formField">
                                <select class="form-control" name="radius" id="radius">
                                    <option value="">Beds</option>
                                    <option value="">list</option>
                                    <option value="">list</option>
                                    <option value="">list</option>
                                    <option value="">list</option>
                                </select>
                            </div>
                            <div class="select__arrow"></div>
                        </div>

                        <div class="col-md-2 col-sm-4 formItem less-filter">
                            <div class="select formField">
                                <select class="form-control" name="radius" id="radius">
                                    <option value="">Baths</option>
                                    <option value="">list</option>
                                    <option value="">list</option>
                                    <option value="">list</option>
                                    <option value="">list</option>
                                </select>
                            </div>
                            <div class="select__arrow"></div>
                        </div>

                        <div class="col-md-2 col-sm-4 formItem less-filter">
                            <div class="select formField">
                                <select class="form-control" name="radius" id="radius">
                                    <option value="">Min Price</option>
                                    <option value="">list</option>
                                    <option value="">list</option>
                                    <option value="">list</option>
                                    <option value="">list</option>
                                </select>
                            </div>
                            <div class="select__arrow"></div>
                        </div>

                        <div class="col-md-2 col-sm-4 formItem less-filter">
                            <div class="select formField">
                                <select class="form-control" name="radius" id="radius">
                                    <option value="">Max Price</option>
                                    <option value="">list</option>
                                    <option value="">list</option>
                                    <option value="">list</option>
                                    <option value="">list</option>
                                </select>
                            </div>
                            <div class="select__arrow"></div>
                        </div>
                        <div class="col-md-2 col-sm-4 formItem less-filter">
                            <div class="select formField">
                                <select class="form-control" name="radius" id="radius">
                                    <option value="">Booking</option>
                                    <option value="">list</option>
                                    <option value="">list</option>
                                    <option value="">list</option>
                                    <option value="">list</option>
                                </select>
                            </div>
                            <div class="select__arrow"></div>
                        </div>

                        <div class="col-md-2 col-sm-4 formItem less-filter">
                            <div class="select formField">
                                <select class="form-control" name="radius" id="radius">
                                    <option value="">Lock-Out</option>
                                    <option value="">list</option>
                                    <option value="">list</option>
                                    <option value="">list</option>
                                    <option value="">list</option>
                                </select>
                            </div>
                            <div class="select__arrow"></div>
                        </div>

                        <div class="col-md-4 col-sm-4 formItem less-filter">
                            <div class="select formField">
                                <select class="form-control" name="radius" id="radius">
                                    <option value="">Results per page</option>
                                    <option value="">list</option>
                                    <option value="">list</option>
                                    <option value="">list</option>
                                    <option value="">list</option>
                                </select>
                            </div>
                            <div class="select__arrow"></div>
                        </div>

                    </div>

                    <div class="col-sm-12 col-xs-12 btn-search">
                        <button type="submit" class="btn btn-search">Search</button>
                    </div>

                </div>
                {{ Form::close() }}
            </div>
            <div class="btn-clear-less-more-filetrs">
                <a class="btn btn-clear-filters">Clear Filters</a>
                <a class="btn btn-less-filters btns-less-more" data-show="btn-less-filters">Less Filters</a>
                <a class="btn btn-more-filters btns-less-more" data-show="btn-more-filters">More Filters</a>
            </div>
        </div> 
    </div>
</div>



<div class="row images-row" style="display: block;">
    <div class="col-sm-5 img-map">
        
    </div>
    <div class="col-sm-7 house-images-row"> 
        <div class="col-sm-12 properties-for-sale-heading">
            <img src="../../img/frontend/home_icon.png" class="img-responsive">
            <h2>Available Vacation Properties</h2>
<!--            <h4>Search your House</h4>-->
        </div>
        <div class="col-sm-12 nested-divs first-img-row">
            <div class="col-sm-6 images">
                <img src="../../img/frontend/house-1.jpg" class="img-responsive">
                <div class="more-info">
                    <a href="http://freezylist.lusites.xyz/property/vacation/details/1"><i class="fa fa-arrow-circle-right" aria-hidden="true"></i>more info</a>
                </div>
                <div class="col-sm-12 adress-home-type">
                    <ul>
                        <div class="left-text">
                            <li class="address">$12345</li>
                        </div>
                        <div style="float:right;" class="right-text">
                            <li class="home-type">TIMESHARE</li>
                        </div>
                    </ul>
                </div>
                <div class="col-sm-12 img-bottom-div">
                    <table>
                        <tbody>
                            <tr>
                            <td class="nested-all-divs bg-green">
                                <p><i class="fa fa-square color-black" aria-hidden="true"></i>500&nbsp;SqFt</p>
                            </td>
                            <td class="nested-all-divs bg-black beds">
                                <p><i class="fa fa-bed color-green" aria-hidden="true"></i>2</p>
                            </td>
                            <td class="nested-all-divs bg-green baths">
                                <p><i class="fa fa-bath color-black" aria-hidden="true"></i>1</p>
                            </td>
                            <td class="nested-all-divs price-div">
                                <p><i class="fa fa-calendar" aria-hidden="true"></i>Monday</p>
                            </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
             <div class="col-sm-6 images">
                <img src="../../img/frontend/house-4.jpg" class="img-responsive">
                <div class="more-info">
                    <a href="http://freezylist.lusites.xyz/property/vacation/details/1"><i class="fa fa-arrow-circle-right" aria-hidden="true"></i>more info</a>
                </div>
                <div class="col-sm-12 adress-home-type">
                    <ul>
                        <div class="left-text">
                            <li class="address">$12345</li>
                        </div>
                        <div style="float:right;" class="right-text">
                            <li class="home-type">TIMESHARE</li>
                        </div>
                    </ul>
                </div>
                <div class="col-sm-12 img-bottom-div">
                    <table>
                        <tbody>
                            <tr>
                            <td class="nested-all-divs bg-green">
                                <p><i class="fa fa-square color-black" aria-hidden="true"></i>500&nbsp;SqFt</p>
                            </td>
                            <td class="nested-all-divs bg-black beds">
                                <p><i class="fa fa-bed color-green" aria-hidden="true"></i>2</p>
                            </td>
                            <td class="nested-all-divs bg-green baths">
                                <p><i class="fa fa-bath color-black" aria-hidden="true"></i>1</p>
                            </td>
                            <td class="nested-all-divs price-div">
                                <p><i class="fa fa-calendar" aria-hidden="true"></i>Monday</p>
                            </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-sm-12 nested-divs first-img-row">
            <div class="col-sm-6 images">
                <img src="../../img/frontend/house-1.jpg" class="img-responsive">
                <div class="more-info">
                    <a href="http://freezylist.lusites.xyz/property/vacation/details/1"><i class="fa fa-arrow-circle-right" aria-hidden="true"></i>more info</a>
                </div>
                <div class="col-sm-12 adress-home-type">
                    <ul>
                        <div class="left-text">
                            <li class="address">$12345</li>
                        </div>
                        <div style="float:right;" class="right-text">
                            <li class="home-type">TIMESHARE</li>
                        </div>
                    </ul>
                </div>
                <div class="col-sm-12 img-bottom-div">
                    <table>
                        <tbody>
                            <tr>
                            <td class="nested-all-divs bg-green">
                                <p><i class="fa fa-square color-black" aria-hidden="true"></i>500&nbsp;SqFt</p>
                            </td>
                            <td class="nested-all-divs bg-black beds">
                                <p><i class="fa fa-bed color-green" aria-hidden="true"></i>2</p>
                            </td>
                            <td class="nested-all-divs bg-green baths">
                                <p><i class="fa fa-bath color-black" aria-hidden="true"></i>1</p>
                            </td>
                            <td class="nested-all-divs price-div">
                                <p><i class="fa fa-calendar" aria-hidden="true"></i>Monday</p>
                            </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
             <div class="col-sm-6 images">
                <img src="../../img/frontend/house-4.jpg" class="img-responsive">
                <div class="more-info">
                    <a href="http://freezylist.lusites.xyz/property/vacation/details/1"><i class="fa fa-arrow-circle-right" aria-hidden="true"></i>more info</a>
                </div>
                <div class="col-sm-12 adress-home-type">
                    <ul>
                        <div class="left-text">
                            <li class="address">$12345</li>
                        </div>
                        <div style="float:right;" class="right-text">
                            <li class="home-type">TIMESHARE</li>
                        </div>
                    </ul>
                </div>
                <div class="col-sm-12 img-bottom-div">
                    <table>
                        <tbody>
                            <tr>
                            <td class="nested-all-divs bg-green">
                                <p><i class="fa fa-square color-black" aria-hidden="true"></i>500&nbsp;SqFt</p>
                            </td>
                            <td class="nested-all-divs bg-black beds">
                                <p><i class="fa fa-bed color-green" aria-hidden="true"></i>2</p>
                            </td>
                            <td class="nested-all-divs bg-green baths">
                                <p><i class="fa fa-bath color-black" aria-hidden="true"></i>1</p>
                            </td>
                            <td class="nested-all-divs price-div">
                                <p><i class="fa fa-calendar" aria-hidden="true"></i>Monday</p>
                            </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>




<div class="list-view-section">
    <div class="row properties-for-rent-row">
        <div class="container">
            <div class="row">
                <div class="col-sm-12  properties-for-rent-div">
                    <div class="col-sm-12 properties-for-rent-text">
                        <img src="../../img/frontend/home_icon.png" class="img-responsive">
                        <h2>Properties For Vactional Rental</h2>
<!--                        <h4>Search your House</h4>-->
                    </div>

                    <div class="col-sm-9 left-div">

                        <div class="col-sm-12 left-div-row">
                            <div class="col-sm-7 image-div">
                                <img src="../../img/frontend/house-2.jpg" class="img-responsive">
                                <div class="more-info">
                                    <a href="#"><i class="fa fa-arrow-circle-right" aria-hidden="true"></i>more info</a>
                                </div>
                            </div>
                            <div class="col-sm-5 text-div">
                                <div class="address-townhouse">
<!--                                    <h3 class="street-address">street</h3>-->
                                    <h3 class="townhouse">vacation</h3>
                                    <p>Flying Fish Cove,Christmas Island,Asia</p>
                                </div>
                                <div class="state-plot-home">
                                    <p>Is this a lock-out unit ? : &nbsp;<span>Yes</span></p>
                                    <p>Points Based Timeshare ? : &nbsp;<span>No</span></p>
                                    <p>	Available Weeks ? : &nbsp;<span>2</span></p>
                                    <p>Willing to exchange ? : &nbsp;<span>No</span></p>
                                   <p>	Ownership Type ? : &nbsp;<span>Deed</span></p>
                                </div>
                                <div class="beds-baths-row">
                                    <table> 
                                        <tbody>
                                            <tr>
                                            <td>
                                                <p><i class="fa fa-bed color-green" aria-hidden="true"></i>2</p>
                                            </td>
                                            <td>
                                                <p><i class="fa fa-bath color-black" aria-hidden="true"></i>1</p>
                                            </td>
                                            <td>
                                                <p><i class="fa fa-square color-black" aria-hidden="true"></i>500&nbsp;SqFt</p>
                                            </td>
                                            <td class="last-child">
                                                <p><span>Pets :&nbsp;</span>allowed</p>
                                            </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="col-sm-12 rent-list-price">
                                    <div class="col-sm-6 rent">
                                        <p>For Rent</p>
                                    </div>
                                    <div class="col-sm-6 list-price">
                                        <p>$12,345.00</span></p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        
                        
                        <div class="col-sm-12 left-div-row">
                            <div class="col-sm-7 image-div">
                                <img src="../../img/frontend/house-2.jpg" class="img-responsive">
                                <div class="more-info">
                                    <a href="#"><i class="fa fa-arrow-circle-right" aria-hidden="true"></i>more info</a>
                                </div>
                            </div>
                            <div class="col-sm-5 text-div">
                                <div class="address-townhouse">
<!--                                    <h3 class="street-address">street</h3>-->
                                    <h3 class="townhouse">vacation</h3>
                                    <p>Flying Fish Cove,Christmas Island,Asia</p>
                                </div>
                                <div class="state-plot-home">
                                    <p>Is this a lock-out unit ? : &nbsp;<span>Yes</span></p>
                                    <p>Points Based Timeshare ? : &nbsp;<span>No</span></p>
                                    <p>	Available Weeks ? : &nbsp;<span>2</span></p>
                                    <p>Willing to exchange ? : &nbsp;<span>No</span></p>
                                   <p>	Ownership Type ? : &nbsp;<span>Lease</span></p>
                                </div>
                                <div class="beds-baths-row">
                                    <table> 
                                        <tbody>
                                            <tr>
                                            <td>
                                                <p><i class="fa fa-bed color-green" aria-hidden="true"></i>2</p>
                                            </td>
                                            <td>
                                                <p><i class="fa fa-bath color-black" aria-hidden="true"></i>1</p>
                                            </td>
                                            <td>
                                                <p><i class="fa fa-square color-black" aria-hidden="true"></i>500&nbsp;SqFt</p>
                                            </td>
                                            <td class="last-child">
                                                <p><span>Pets :&nbsp;</span>allowed</p>
                                            </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="col-sm-12 rent-list-price">
                                    <div class="col-sm-6 rent">
                                        <p>For Rent</p>
                                    </div>
                                    <div class="col-sm-6 list-price">
                                        <p>$12,345.00</span></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-3 right-div">
                        <div class="col-sm-12 nested-div">
                            <div class="explore-products">
                                <div class="col-sm-12 bg-black">
                                    <h2>Explore other &nbsp;<span>Products</span></h2>
                                </div>
                                <div class="col-sm-12 bg-white">
                                    <div class="text">
                                        <p><i class="fa fa-key" aria-hidden="true"></i>
                                            For Sale Products</p>
                                    </div>
                                    <div class="text m-bottom">
                                        <p><i class="fa fa-key" aria-hidden="true"></i>
                                            Timeshares / VRBO</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-12 nested-div">
                            <img src="../../img/frontend/banner-1.png" class="img-responsive"> 
                            <div class="buyers-div">
                                <h2>Buyers</h2>
                                <p>Find your dream home with us</p>
                                <div class="btn-more-info">
                                    <a href="#" class="btn">More Info</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-12 nested-div p-bottom-0">
                            <img src="../../img/frontend/banner-2.png" class="img-responsive">  
                            <div class="sellers-div">
                                <h2>Sellers</h2>
                                <div class="btn-more-info">
                                    <a href="#" class="btn">More Info</a>
                                </div>
                            </div>
                            <div class="bg-blue">
                                <p>It's Free & Easy To List Your&nbsp;<span>Properties</span></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row how-it-works-row">
        <div class="col-sm-12 nested-div">
            @include('frontend.common-home-icon.common_home_icon')
            <h2>How it works</h2>
            <h4>Simple Solution - Amazing Results!</h4>
            <img src="../../img/frontend/work.jpg" class="img-responsive img-work">  
        </div>
    </div>
</div>

@endsection
@section('after-scripts')
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCeWkFkWq9GPY7zfmiozWCnNTYMZ0isyWs"></script>
<script>
//$(document).ready(function () {
//    var map;
//    function initMap() {
//        map = new google.maps.Map(document.getElementById('map'), {
//            center: {lat: -34.397, lng: 150.644},
//            zoom: 8
//        });
//    }
//    initMap();
//    $('.btn-clear-less-more-filetrs .btns-less-more').on('click', function () {
//        var $this = $(this);
//        $('.' + $this.attr('data-show')).hide().siblings().show();
//    });
//
//    $(".btn-less-filters").click(function () {
//        $(".less-filter").hide();
//    });
//    $(".btn-more-filters").click(function () {
//        $(".less-filter").show();
//    });
//
//    $(document).on('click', '.btn-list-view', function () {
//        $(".list-view-section").show();
//        $(".images-row").hide();
//    });
//    $(document).on('click', '.btn-map-view', function () {
//        console.log('div')
//        $(".images-row").show();
//        $(".list-view-section").hide();
//    });
////                           $('.btn-list-map-view a').on('click', function () {
////                              var $this = $(this);
////                              $('.' + $this.attr('data-show')).show().siblings().hide();
////                           });
//
//<?php if (isset($search)) { ?>
//        $(".images-row,list-view-section").show();
//        $(".btn-search").click(function (e) {
//            e.preventDefault();
//            $(".images-row,list-view-section").show();
//        });
//<?php } ?>
//
//
//});

</script>


@endsection   
