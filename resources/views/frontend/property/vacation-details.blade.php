@extends ('frontend.layouts.app')
@section ('title', ('Property Details'))
<meta property="og:url" content="{{ route('frontend.vacationDetails',$vacation->id) }}" />
<meta property="og:type" content="website" />
<meta property="og:title" content="Freezylist" />
<meta property="og:description" content="@if($vacation->property_description){{ $vacation->property_description }} @else {{ $notAvailable }} @endif " />
<meta property="og:image" content="<?php if(isset($vacation->images[0]->image)){ ?> {{ asset('storage' . '/' . $vacation->images[0]->image) }}" <?php } ?> />
<meta property="fb:app_id" content="251462508896938" />
@section('after-styles')
{{ Html::style(mix('css/vacation-search.css')) }}
{{ Html::style("https://cdn.datatables.net/v/bs/dt-1.10.15/datatables.min.css") }}
{{ Html::style(mix('css/sale-rent-search.css')) }}
@endsection
@section('content')
<div id="fb-root"></div>
<script>
    (function (d, s, id) {
        var js, fjs = d.getElementsByTagName(s)[0];
        if (d.getElementById(id))
            return;
        js = d.createElement(s);
        js.id = id;
        js.src = '//connect.facebook.net/en_GB/sdk.js#xfbml=1&version=v3.1&appId=251462508896938';
        fjs.parentNode.insertBefore(js, fjs);
    }(document, 'script', 'facebook-jssdk'));
</script>
<?php $notAvailable = "NA" ?>
<div class="row img-slider-row bg-white-border">
    <div class="col-sm-4 col-xs-12 left-div-img">
        <div id="owl-carousel" class="owl-carousel owl-theme owl-loaded owl-drag" >
            <?php if ($vacation->images) { ?>
                @foreach($vacation->images as $image)
                <img src="{{ asset('storage' . '/' . $image->image) }}" alt="" class="img-responsive">
                @endforeach
            <?php } else { ?>
                <p>NA</p>
            <?php } ?>    
        </div>
    </div>
    <div class="col-sm-8 col-xs-12 right-div-data"> 
        @if( isset($vacation) )
        <div class="col-sm-12 additional-features-row"> 
            <div class="prop-name-price">
                <h3>{{$vacation->property_name}}</h3><br>
                <h3>Rental Price :<span>$&nbsp;{{$vacation->price}}</span> </h3>
            </div>
            <div class="negotiable">
                <h3>Negotiable ?<span class="text-color">{{config('constant.rental_price_negotiable.'.$vacation->rental_price_negotiable)??""}}</span></h3>
            </div>
        </div>
        @endif
        <div class="col-md-6 col-sm-12 left-div table-responsive">
            <table class="table">
                <tbody>
                    <tr class="bg-grey">
                        <th class="table-heading">Property Type</th>
                        <td>@if($vacation->property_type){{config('constant.property_type.'.$vacation->property_type)??""}} @else {{ $notAvailable }} @endif</td>
                    </tr>
                    <tr>
                        <th class="table-heading">Sub-Region</th>
                        <td>@if($vacation->subregion_id)<?php echo findSubRegion($vacation->subregion_id); ?> @else {{ $notAvailable }} @endif </td>
                    </tr>
                    <tr class="bg-grey">
                        <th class="table-heading">City</th>
                        <td>@if($vacation->city){{$vacation->city}} @else {{ $notAvailable }} @endif</td>
                    </tr>
                    <tr>
                        <th class="table-heading">Address</th>
                        <td>@if($vacation->address){{$vacation->address}} @else {{ $notAvailable }} @endif</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="col-md-6 col-sm-12 right-div table-responsive no-padding">
            <table class="table">
                <tbody>
                    <tr>
                        <th class="table-heading">Region</th>
                        <td>@if($vacation->region_id)<?php echo findRegion($vacation->region_id); ?> @else {{ $notAvailable }} @endif </td>
                    </tr>
                    <tr class="bg-grey">
                        <th class="table-heading">Country</th>
                        <td>@if($vacation->country_id)<?php echo findCountry($vacation->country_id); ?> @else {{ $notAvailable }} @endif </td>
                    </tr>
                    <tr>
                        <th class="table-heading">Zip Code</th>
                        <td>@if($vacation->zip_code){{$vacation->zip_code}} @else {{ $notAvailable }} @endif</td>
                    </tr>
                    <tr class="bg-grey">
                        <th class="table-heading">Available Week(s)</th>
                        <td>{{$vacation->availableWeeks->first()->available_week ?? $notAvailable }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="col-sm-12 col-xs-12 all-buttons right-div table-responsive no-padding">
            @if(!Auth::check() || (Auth::check() && Auth::user()->id != $vacation->user_id))
            <div class="col-md-2 col-sm-4 col-xs-6 schedule-a-viewing particular-btn">
                @if(!Auth::check())
                <a href="{{route('frontend.auth.login')}}" class="btn">View Availability</a>
                @else
                <a class="btn" id="view_availabilites">View Availability</a>
                @endif
            </div>
            @endif
            <div class="col-md-2 col-sm-4 col-xs-6 last-div phone particular-btn">
                <a href="{{ URL::previous() }}" class="btn">Back to Listings</a>
            </div>
            <div class="fb-share-button" data-href="{{route('frontend.vacationDetails', $vacation->id)}}" data-layout="button_count" data-size="small" data-mobile-iframe="true">
                <a target="_blank" href="https://www.facebook.com/sharer/sharer.php?u={{urlencode(route('frontend.vacationDetails', $vacation->id))}}%2F&amp;src=sdkpreparse" class="fb-xfbml-parse-ignore">Share</a>
            </div>
        </div>
    </div>
</div>
<div class="row all-details-div bg-white-border">
    <div class="price-property-info-tabs">
        <div class="col-sm-12 price-heading">
            <h4 class="bld">Price : $&nbsp;<span>@if($vacation->price){{ $vacation->price }} @else {{ $notAvailable }} @endif </span></h4>
            <div class="btns-price-row">
                @if(Auth::id() == $vacation->user_id)
                <a href="#" class="btn btn-your-own-property">Your Own Property</a>
                @else
                <a id="view_seller_modal" class="btn btn-contact-seller">Contact Seller</a>
                @endif
            </div>
        </div>
        <div class="col-sm-12 property-info-tabs">
            <ul id="ere-features-tabs" class="nav nav-tabs ">
                <li class="active"><a href="" class="overview btn" data-show="overview-details" data-toggle="tab" aria-expanded="true">Overview</a>
                </li>
                <li class=""><a href="" class="photos btn" data-show="photos-details" data-toggle="tab" aria-expanded="false">Photos</a>
                </li>
            </ul>
        </div>
    </div>
    <div class="overview-schools-photos">
        <div class="col-sm-12" id="overview-details" style="">
            <div class="all-headings-values">
                <h2>Property Description</h2>
                <p>@if($vacation->property_description){{ $vacation->property_description }} @else {{ $notAvailable }} @endif </p>
            </div>
            <div class="row general-information all-headings-values bg-grey">
                <div class="col-sm-12">
                    <h2>General Information</h2>
                </div>
            </div>
            <div class="row general-information-li">
                <div class="col-sm-12">
                    <div class="col-lg-6 col-md-12 left-div table-responsive">
                        <div id="ere-overview" class="tab-pane fade in active">                           
                            <table class="table" id="detail-inner-table" style="width:100%; float:left;">
                                <tbody>
                                    <tr class="bg-grey">
                                        <th class="table-heading">Beds</th>
                                        <td>@if($vacation->bedrooms){{ $vacation->bedrooms }} @else {{ $notAvailable }} @endif </td>
                                    </tr>
                                    <tr>
                                        <th class="table-heading">Baths</th>
                                        <td>@if($vacation->bathrooms){{ $vacation->bathrooms }} @else {{ $notAvailable }} @endif </td>
                                    </tr>
                                    <tr class="bg-grey">
                                        <th class="table-heading">Sleeps</th>
                                        <td>@if($vacation->sleeps){{ $vacation->sleeps }} @else {{ $notAvailable }} @endif </td>
                                    </tr>
                                    <tr class="">
                                        <th class="table-heading">Lock-out Unit? :</th>
                                        <td>@if($vacation->lock_out_unit){{config('constant.lock_out_unit.'.$vacation->lock_out_unit)??""}} @else {{ $notAvailable }} @endif </td>
                                    </tr>
                                    <tr class="bg-grey">
                                        <th class="table-heading">Variable Booking Dates?</th>
                                        <td>@if($vacation->variable == "0"){{config('constant.variable.'.$vacation->variable)??""}} @else {{ $notAvailable }} @endif </td>
                                    </tr>
                                    <tr class="">
                                        <th class="table-heading">Check-In Day:</th>
                                        <td>{{$vacation->availableWeeks->first() == null ? $notAvailable : $vacation->availableWeeks->first()->checkin_day}}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12 right-div table-responsive">
                        <div id="ere-overview" class="tab-pane fade in active">                           
                            <table class="table" id="detail-inner-table" style="width:100%; float:left;">
                                <tbody>
                                    <tr>
                                        <th class="table-heading">Available for Sale?</th>
                                        <td>@if($vacation->is_available_for_sale){{config('constant.is_available_for_sale.'.$vacation->is_available_for_sale)??""}} @else {{ $notAvailable }} @endif </td>
                                    </tr>
                                    <tr class="bg-grey">
                                        <th class="table-heading">Annual Maint. Fees ($):</th>
                                        <td>@if($vacation->annual_maintenance_fees){{$vacation->annual_maintenance_fees}} @else {{ $notAvailable }}  @endif</td>
                                    </tr>
                                    <tr>
                                        <th class="table-heading">Ownership Type :</th>
                                        <td>@if($vacation->ownership_type){{config('constant.ownership_type.'.$vacation->ownership_type)??""}} @else {{ $notAvailable }} @endif </td>
                                    </tr>
                                    <tr class="bg-grey">
                                        <th class="table-heading">Sale Price ($):</th>
                                        <td>@if($vacation->sale_price){{$vacation->sale_price}} @else {{ $notAvailable }}  @endif</td>
                                    </tr>
                                    <tr>
                                        <th class="table-heading">Points(#):</th>
                                        <td>@if($vacation->how_many_points){{$vacation->how_many_points}} @else {{ $notAvailable }} @endif </td>
                                    </tr>
                                    <tr class="bg-grey">
                                        <th class="table-heading">Lease Expiration :</th>
                                        <td>@if($vacation->lease_expire_year){{$vacation->lease_expire_year}} @else {{ $notAvailable }} @endif </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row interior-features all-headings-values bg-grey">
                <div class="col-sm-12">
                    <h2>Exchange Locations</h2>
                    <div>
                        <p>Willing to exchange :
                            <span>
                                @if($vacation->exchange_timeshare){{config('constant.exchange_timeshare.'.$vacation->exchange_timeshare)??""}} @else {{ $notAvailable }} @endif
                            </span>
                            </br>
                            Noted Exchange Locations :
                            <span>
                                @if($vacation->locations){{$vacation->locations}} @else {{ $notAvailable }} @endif
                            </span></p>
                    </div>
                </div>
            </div>
        </div>
        <div id="photos-details" style="display: none;">
            <div class="col-sm-12 all-headings-values p-righit-0">
                <h2>Photo Gallery</h2>
                <?php if ($vacation->images) { ?>
                    @foreach($vacation->images as $image)
                    <div class="col-sm-4 img-photo-gallery">
                        <img src="{{ asset('storage' . '/' . $image->image) }}" alt="" class="img-responsive">
                    </div> 
                    @endforeach
                <?php } else { ?>
                    <p>NA</p>
                <?php } ?>    
            </div>
        </div>
    </div>  
</div>

<div class="col-sm-12 btn-back">
    <a href="{{ URL::previous() }}" class="btn">Back</a>
</div>

<!--contact seller modal popup-->
<div class="modal fade" role="dialog" id="contact_seller_modal">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <div class="col-sm-12">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Contact Seller</h4>
                </div>
            </div>
            <div class="modal-body">
                <form action="#" class="form-horizontal list-seller-form">
                    <div class="row form-group">
                        <div class="col-sm-12">
                            <div class="col-sm-3"><label for="seller-message">Message</label></div>
                            <div class="col-sm-9">
                                <textarea name="seller-message" class="message-seller"></textarea>
                            </div>
                        </div>
                        <div class="col-sm-offset-3 col-sm-9 btns-green-blue">
                            <button type="submit" name="submit" class="btn btn-primary btn-blue">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" role="dialog" id="availablity_modal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-body">
                <div id="calendar"></div>
            </div>
            <div class="modal-footer btns-green-blue">
                <a type="button" class="btn btn-blue" data-dismiss="modal">Close</a>
            </div>
        </div>
    </div>
</div>
@endsection

@section('after-scripts')
{{ Html::script("https://cdn.datatables.net/v/bs/dt-1.10.15/datatables.min.js") }}
{{ Html::script("js/backend/plugin/datatables/dataTables-extend.js") }}
<link href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.9.0/fullcalendar.min.css" rel="stylesheet" type="text/css"/>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.15.1/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.9.0/fullcalendar.min.js"></script>
<script>
    $(document).ready(function () {
        $('#ere-features-tabs a').on('click', function () {
            var $this = $(this);
            $('#' + $this.attr('data-show')).show().siblings().hide();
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
        var events = <?= $vacation->availabilities->pluck('start_date') ?>;
        $('#calendar').fullCalendar({
            header: {
                left: 'title',
                right: 'prev,next today'
            },
            selectable: false,
            eventAfterAllRender() {
                updateSelectedEvents();
            }
        });
        function updateSelectedEvents() {
            $.each(events, function (i, v) {
                $('[data-date=' + v + ']').addClass('selectedEvent');
            });
        }
        $('#view_availabilites').click(function () {
            $('#availablity_modal').modal('show');
        });
        $("#view_seller_modal").click(function () {
            $("#contact_seller_modal").modal('show');
        });
    });
</script>
@endsection

