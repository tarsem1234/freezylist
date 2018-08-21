@extends ('frontend.layouts.app')
@section ('title', ('Vacation Rental'))
@section('after-styles')
{{ Html::style(mix('css/vacation-search.css')) }}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.47/css/bootstrap-datetimepicker.min.css" />
<link rel="stylesheet" href="//netdna.bootstrapcdn.com/bootstrap/3.0.0/css/bootstrap-glyphicons.css" />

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
                        <a class="btn btn-list-view" data-show="list-view">List View</a>
                        <a class="btn btn-map-view" data-show="map-view">Map View</a> 
                    </div>
                </div>  
                <div class="col-sm-12 img-filter">
                    <img src="{{URL::asset('/img/frontend/filter.jpg')}}" alt="filter img" class="img-responsive filter-image">
                </div>
                {{ Form::open(['route' => 'frontend.vacationSearching', 'class' => 'form-horizontal', 'method'=>'get','id'=>'vacSearch' ]) }}
                <div class="col-sm-12 form-search-property">
                    <div class="col-sm-12 nested-div">
                        <div class="col-md-2 col-sm-4 formItem">
                            <div class="select formField">
                                <select class="form-control" name="cate" id="cate">
                                    <option value selected ="selected">Category</option>
                                    <option value="All">All</option>
                                    <option value="Timeshare">Timeshare</option>
                                    <option value="Owner Property">Owner Property</option>
                                </select>
                            </div>
                            <div class="select__arrow"></div>
                        </div>
                        <div class="col-md-2 col-sm-4 formItem">
                            <div class="select formField">
                                <select class="form-control" name="region" id="region">
                                    <option value selected ="selected">Region</option>
                                    <option value="Africa">Africa</option>
                                    <option value=Antarctica">Antarctica</option>
                                    <option value="Asia">Asia</option>
                                    <option value="Europe">Europe</option>
                                    <option value="North America">North America</option>
                                    <option value="Oceania">Oceania</option>
                                    <option value="South America">South America</option>
                                </select>
                            </div>
                            <div class="select__arrow"></div>
                        </div>
                        <div class="col-md-2 col-sm-4 formItem less-filter">
                            <div class="select formField">
                                <select disabled="disabled" class="form-control" name="subregion" id="subregion">
                                    <option value="Subregion">Subregion</option>
                                </select>
                            </div>
                            <div class="select__arrow"></div>
                        </div>
                        <div class="col-md-2 col-sm-4 formItem less-filter">
                            <div class="select formField">
                                <select disabled="disabled" class="form-control" name="country" id="country">
                                    <option value="Country">Country</option>
                                </select>
                            </div>
                            <div class="select__arrow"></div>
                        </div>
                        <div class="col-md-2 col-sm-4 formItem less-filter">
                            <div class="select formField">
                                <select disabled="disabled" class="form-control" name="state" id="state">
                                    <option value="US State">US State</option>
                                </select>
                            </div>
                            <div class="select__arrow"></div>
                        </div>
                        <div class="col-md-2 col-sm-4 formItem less-filter">
                            <div class="select formField">
                                <select disabled="disabled" class="form-control" name="city" id="city">
                                    <option value="City">City</option>
                                </select>
                            </div>
                            <div class="select__arrow"></div>
                        </div>
                        <div class="col-md-2 col-sm-4 formItem less-filter">
                            <div class="select formField">
                                <select disabled="disabled" class="form-control" name="city" id="city1">
                                    <option value="US Cities">US Cities</option>
                                </select>
                            </div>
                            <div class="select__arrow"></div>
                        </div>
                        <div class="col-md-2 col-sm-4 formItem less-filter">
                            <div class="select formField">
                                <select class="form-control" name="beds" id="beds">
                                    <option value selected ="selected">Beds</option>
                                    <option value="1">1</option>
                                    <option value="2">2</option>
                                    <option value="3">3</option>
                                    <option value="4">4</option>
                                    <option value="5">5</option>
                                    <option value="6">6</option>
                                    <option value="7">7</option>
                                    <option value="8">8</option>
                                    <option value="9">9</option>
                                    <option value="10+">10+</option>
                                </select>
                            </div>
                            <div class="select__arrow"></div>
                        </div>
                        <div class="col-md-2 col-sm-4 formItem less-filter">
                            <div class="select formField">
                                <select class="form-control" name="baths" id="baths">
                                    <option value selected ="selected">Baths</option>
                                    <option value="0.5">.5</option>
                                    <option value="1">1</option>
                                    <option value="1.5">1.5</option>
                                    <option value="2">2</option>
                                    <option value="2.5">2.5</option>
                                    <option value="3">3</option>
                                    <option value="3.5">3.5</option>
                                    <option value="4+">4+</option>
                                </select>
                            </div>
                            <div class="select__arrow"></div>
                        </div>
                        <div class="col-md-2 col-sm-4 formItem less-filter">
                            <div class="select formField">
                                <select class="form-control" name="pricefrom" id="pricefrom">
                                    <option value selected ="selected">Min Price</option>
                                    <option value="10000">$10000</option>
                                    <option value="20000">$20000</option>
                                    <option value="30000">$30000</option>
                                    <option value="40000">$40000</option>
                                    <option value="50000">$50000</option>
                                    <option value="60000">$60000</option>
                                    <option value="70000">$70000</option>
                                    <option value="80000">$80000</option>
                                </select>
                            </div>
                            <div class="select__arrow"></div>
                        </div>
                        <div class="col-md-2 col-sm-4 formItem less-filter">
                            <div class="select formField">
                                <select class="form-control" name="priceto" id="priceto">
                                    <option value selected ="selected">Max Price</option>
                                    <option value="10000">$10000</option>
                                    <option value="20000">$20000</option>
                                    <option value="30000">$30000</option>
                                    <option value="40000">$40000</option>
                                    <option value="50000">$50000</option>
                                    <option value="60000">$60000</option>
                                    <option value="70000">$70000</option>
                                    <option value="80000">$80000</option>
                                    <option value="90000">$90000</option>
                                </select>
                            </div>
                            <div class="select__arrow"></div>
                        </div>
                        <div class="col-md-2 col-sm-4 formItem less-filter">
                            <div class="select formField">
                                  <!--<input type='text' class="form-control" id='datetimepicker4' />-->
                                <input type="text" class="form-control" name="book" id="booking-datetimepicker" value="" placeholder="Booking Date">
                            </div>
                        </div>

                        <div class="col-md-2 col-sm-4 formItem less-filter">
                            <div class="select formField">
                                <select class="form-control" name="locks" id="locks">
                                    <option value selected ="selected">Lock-Out Units?</option>
                                    <option value="">Yes</option>
                                    <option value="">No</option>
                                </select>
                            </div>
                            <div class="select__arrow"></div>
                        </div>
                        <div class="col-md-2 col-sm-4 formItem less-filter">
                            <div class="select formField">
                                <select class="form-control" name="limit" id="limit">
                                    <option value selected ="selected">Results per page</option>
                                    <option value="">10</option>
                                    <option value="">25</option>
                                    <option value="">50</option>
                                    <option value="">100</option>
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
@if(isset($search) )
<div class="row map-view">
    <div class="col-sm-5 img-map">
        <div id="map"></div>
    </div>
    <div class="col-sm-7 house-images-row"> 
        <div class="col-sm-12 properties-for-sale-heading">
            <img src="{{URL::asset('/img/frontend/home_icon.png')}}" alt="home_icon img" class="img-responsive">
            <h2>Available Vacation Properties</h2>
        </div>
        <div class="col-sm-12 nested-divs first-img-row">
            @foreach($search as $srch)
            <div class="col-sm-6 images">

                <?php if ($srch->images->count()) { ?>
                    <img src="{{ asset("storage".'/'.$srch->images[0]->image) }}" class="img-responsive">
                <?php } else { ?>
                    <img src="{{ asset("img/frontend/no_image_available.jpg") }}" class="img-responsive">
                <?php } ?>
                <div class="more-info">
                    <a href="{{ route('frontend.vacationDetails',$srch->id)  }}"><i class="fa fa-arrow-circle-right" aria-hidden="true"></i>more info</a>
                </div>
                <div class="col-sm-12 adress-home-type">
                    <ul>
                        <div class="left-text">
                            <li class="address">{{ $srch->price }}</li>
                            <li class="address">{{ $srch->property_name }}</li>
                            <li class="address"><?php echo findCountry($srch->country_id); ?></li>
                        </div>
                        <div style="float:right;" class="right-text">
                            <li class="home-type">{{ config('constant.vacation_property_type.'.$srch->property_type)??"" }}</li><br>
                            <li class="city">{{ $srch->city }}</li>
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
                                    <p><i class="fa fa-bed color-green" aria-hidden="true"></i>{{$srch->bedrooms}}</p>
                                </td>
                                <td class="nested-all-divs bg-green baths">
                                    <p><i class="fa fa-bath color-black" aria-hidden="true"></i>{{$srch->bathrooms}}</p>
                                </td>
                                <td class="nested-all-divs price-div">
                                    <p><i class="fa fa-calendar" aria-hidden="true"></i>{{!$srch->availableWeeks->isEmpty() ? config('constant.available_weeks.'.$srch->availableWeeks[0]->checkin_day):"NA"}}</p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            @endforeach  
        </div>
    </div>
</div> 
@endif

@if( isset($search) )
<div class="list-view">
    <div class="row properties-for-rent-row">
        <div class="container">    
            <div class="row">
                <div class="col-sm-12  properties-for-rent-div">
                    <div class="col-sm-12 properties-for-rent-text">
                        <img src="{{URL::asset('/img/frontend/home_icon.png')}}" alt="home_icon img" class="img-responsive">
                        <h2>Properties For Vacational Rental</h2>
                    </div>

                    <div class="col-sm-9 left-div">
                        @foreach($search as $srch)
                        <div class="col-sm-12 left-div-row">
                            <div class="col-sm-7 image-div">
                                <?php if ($srch->images->count()) { ?>
                                    <img src="{{ asset("storage".'/'.$srch->images[0]->image) }}" class="img-responsive">
                                <?php } else { ?>
                                    <img src="{{ asset("img/frontend/no_image_available.jpg") }}" class="img-responsive">
                                <?php } ?>
                                <div class="more-info">
                                    <a href="{{ route('frontend.vacationDetails',$srch->id)  }}"><i class="fa fa-arrow-circle-right" aria-hidden="true"></i>more info</a>
                                </div>
                            </div>
                            <div class="col-sm-5 text-div">
                                <div class="address-townhouse">
                                    <h3 class="townhouse">{{ $srch->property_name }}</h3>
                                    <p>{{ $srch->city }},<?php echo findCountry($srch->country_id); ?>,<?php echo findRegion($srch->region_id); ?></p>
                                </div>
                                <div class="state-plot-home">
                                    <p>Is this a lock-out unit ? : &nbsp;<span>{{config('constant.lock_out_unit.'.$srch->lock_out_unit)??""}}</span></p>
                                    <p>Points Based Timeshare ? : &nbsp;<span>{{config('constant.point_based_timeshare.'.$srch->point_based_timeshare)??""}}</span></p>
                                    <p>	Available Week(S)  : &nbsp;<span>{{ !$srch->availableWeeks->isEmpty()?$srch->availableWeeks->first()->available_week:"NA" }}</span></p>
                                    <p>Willing to exchange  : &nbsp;<span>{{config('constant.exchange_timeshare.'.$srch->exchange_timeshare)??""}}</span></p>
                                    <p>	Ownership Type  : &nbsp;<span>{{config('constant.ownership_type.'.$srch->ownership_type)??""}}</span></p>
                                </div>
                                <div class="beds-baths-row">
                                    <table> 
                                        <tbody>
                                            <tr>
                                                <td>
                                                    <p><i class="fa fa-bed color-green" aria-hidden="true"></i>{{$srch->bedrooms}}</p>
                                                </td>
                                                <td>
                                                    <p><i class="fa fa-bath color-black" aria-hidden="true"></i>{{$srch->bathrooms}}</p>
                                                </td>
                                                <td>
                                                    <p><i class="fa fa-square color-black" aria-hidden="true"></i>{{$srch->sleeps}}</p>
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
                                        <p>$&nbsp;{{$srch->price}}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach    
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
                            <img src="{{URL::asset('/img/frontend/banner-1.png')}}" alt="banner-1 img" class="img-responsive">
                            <div class="buyers-div">
                                <h2>Buyers</h2>
                                <p>Find your dream home with us</p>
                                <div class="btn-more-info">
                                    <a href="#" class="btn">More Info</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-12 nested-div p-bottom-0">
                            <img src="{{URL::asset('/img/frontend/banner-2.png')}}" alt="banner-2 img" class="img-responsive">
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
            <img src="{{URL::asset('/img/frontend/work.jpg')}}" alt="work img" class="img-responsive img-work">
        </div>
    </div>
</div>
@endif

@endsection
@section('after-scripts')
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCeWkFkWq9GPY7zfmiozWCnNTYMZ0isyWs"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.15.1/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.47/js/bootstrap-datetimepicker.min.js"></script>

<script>
$(document).ready(function () {

    $('select').select2();

    $('.btn-search button').click(function () {
        $('#vacSearch').submit();
    });
    
    $('.btn-clear-filters').click(function(){
        $('.form-search-property input').val('');
        $(".form-search-property select").prop('selectedIndex',0);
        $('select').select2();
    });

    function initMap(searchArray) {
        var latLongArr = [];
        $.each(searchArray, function (i, val) {
            latLongArr.push({
                lat: val.latitude,
                lng: val.longitude
            });
        });

        var map = new google.maps.Map(document.getElementById("map"), {
            center: new google.maps.LatLng(42.73, -70.34),
            zoom: 6,
            mapTypeId: google.maps.MapTypeId.ROADMAP
        });

        for (var i = 0, length = latLongArr.length; i < length; i++) {
            var data = latLongArr[i],
                    latLng = new google.maps.LatLng(data.lat, data.lng);
            var marker = new google.maps.Marker({
                position: latLng,
                map: map
            });
        }
    }
    var searchArray = <?php if (isset($search)) {
                                    echo json_encode($search);
                                } else {
                                    echo "null";
                                } ?>;
    if (searchArray != null) {
        initMap(searchArray);
    }

    $("#booking-datetimepicker").datetimepicker();

    $('.btn-clear-less-more-filetrs .btns-less-more').on('click', function () {
        var $this = $(this);
        $('.' + $this.attr('data-show')).hide().siblings().show();
    });

    $(".btn-less-filters").click(function () {
        $(".less-filter").hide();
    });
    $(".btn-more-filters").click(function () {
        $(".less-filter").show();
    });

    $(document).on('click', '.btn-list-view', function () {
        $(".list-view").show();
        $(".map-view").hide();
    });
    $(document).on('click', '.btn-map-view', function () {
        $(".map-view").show();
        $(".list-view").hide();
    });


<?php if (isset($search)) { ?>
        $(".map-view,list-view").show();
        $(".btn-search").click(function (e) {
            e.preventDefault();
            $(".map-view,list-view").show();
        });
        $('.filter-image').show();
        $('.filter-image').click(function () {
            $('.form-search-property, .btn-clear-less-more-filetrs').toggle();
        });
<?php } ?>


});

</script>


@endsection   
