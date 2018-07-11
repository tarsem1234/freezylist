@extends ('frontend.layouts.app')
@section ('title', ('Property Details'))

@section('after-styles')
{{ Html::style("https://cdn.datatables.net/v/bs/dt-1.10.15/datatables.min.css") }}
{{ Html::style(mix('css/sale-rent-search.css')) }}
@endsection

@section('content')

<div class="row img-slider-row bg-white-border">
    <!--<div class="row">-->
    <div class="col-sm-4 col-xs-12 left-div-img">
        <div id="owl-carousel" class="owl-carousel owl-theme owl-loaded owl-drag">



            <div class="owl-stage-outer">
                <div class="owl-stage" style="transform: translate3d(-414px, 0px, 0px); transition: 0.25s; width: 828px;">
                    <div class="owl-item" style="width: 414px;"><img src="http://freezylist.lusites.xyz/storage/2018-07-05-07-20-22/MOlFFnE2U0WGzn8FuCcueB0DTNoYeIORYpXefS23.png" alt="" class="img-responsive"></div><div class="owl-item active" style="width: 414px;"><img src="http://freezylist.lusites.xyz/storage/2018-07-05-08-25-57/c8V5d8yrROqv5cni8NzYq8EFchjbxvgFNUC41I8t.jpeg" alt="" class="img-responsive"></div></div></div><div class="owl-nav disabled"><button type="button" role="presentation" class="owl-prev"><span aria-label="Previous">‹</span></button><button type="button" role="presentation" class="owl-next"><span aria-label="Next">›</span></button></div><div class="owl-dots"><button role="button" class="owl-dot"><span></span></button><button role="button" class="owl-dot active"><span></span></button>
            </div>
        </div>
    </div>
    <div class="col-sm-8 col-xs-12 right-div-data"> 
        <div class="col-sm-12 additional-features-row">
            <h3 style="float: left;">vacation </h3>
            <h3>Rental Price : $12,345 Negotiable ?<span class="text-color">No</span> </h3>
        </div>
        <div class="col-md-6 col-sm-12 left-div table-responsive  no-padding">
            <table class="table">
                <tbody>
                    <tr class="bg-grey">
                    <th class="table-heading">Property Type</th>
                    <td>Timeshare </td>
                    </tr>
                    <tr>
                    <th class="table-heading">Sub-Region</th>
                    <td>Oceania </td>
                    </tr>
                    <tr class="bg-grey">
                    <th class="table-heading">City</th>
                    <td>Flying Fish Cove </td>
                    </tr>
                    <tr>
                    <th class="table-heading">Address</th>
                    <td>NA </td>
                    </tr>

                </tbody>
            </table>
        </div>
        <div class="col-md-6 col-sm-12 right-div table-responsive no-padding">
            <table class="table">
                <tbody>
                    <tr>
                    <th class="table-heading">Region</th>
                    <td>Asia </td>
                    </tr>
                    <tr class="bg-grey">
                    <th class="table-heading">Country</th>
                    <td>Christmas Island </td>
                    </tr>
                    <tr>
                    <th class="table-heading">Zip Code</th>
                    <td>NA</td>
                    </tr>
                    <tr class="bg-grey">
                    <th class="table-heading">Available Week(s)</th>
                    <td>1,2,3</td>
                    </tr>
                </tbody>
            </table>
            
        </div>
            <div class="col-sm-12 col-xs-12 all-buttons right-div table-responsive no-padding">
        <div class="col-md-2 col-sm-4 col-xs-6 schedule-a-viewing particular-btn">
            <a href="#" class="btn">View Availability</a>
        </div>
        <div class="col-md-2 col-sm-4 col-xs-6 last-div phone particular-btn">
            <a href="#" class="btn">Back to Listings</a>
        </div>
    </div>
    </div>

</div>






<div class="row all-details-div bg-white-border">
    <div class="price-property-info-tabs">
        <div class="col-sm-12 price-heading">
            <h4 class="bld">Price :<span>11000  </span></h4>
            <a href="#" class="btn btn-contact-seller">Contact Seller</a>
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
                <p>The lorem ipsum text is typically a scrambled section of De finibus bonorum et malorum, a 1st-century BC Latin text by Cicero, with words altered, added, and removed to make it nonsensical, improper Latin. </p>
            </div>
            <div class="row general-information all-headings-values bg-grey">
                <div class="col-sm-12">
                    <h2>General Information</h2>
                </div>
            </div>
            <div class="row general-information-li">
                <div class="col-sm-12">
                    <div class="col-lg-6 col-md-12 left-div table-responsive  no-padding">
                        <div id="ere-overview" class="tab-pane fade in active">                           
                            <table class="table" id="detail-inner-table" style="width:100%; float:left;">
                                <tbody>
                                    <tr class="bg-grey">
                                    <th class="table-heading">Beds</th>
                                    <td>2 </td>
                                    </tr>
                                    <tr>
                                    <th class="table-heading">Baths</th>
                                    <td>1 </td>
                                    </tr>
                                    <tr class="bg-grey">
                                    <th class="table-heading">Sleeps</th>
                                    <td>4-6 </td>
                                    </tr>
                                    <tr class="">
                                    <th class="table-heading">Lock-out Unit? :</th>
                                    <td>Yes</td>
                                    </tr>
                                    <tr class="bg-grey">
                                    <th class="table-heading">Variable Booking Dates?</th>
                                    <td>No</td>
                                    </tr>
                                    <tr class="">
                                    <th class="table-heading">Check-In Day :</th>
                                    <td>Monday</td>
                                    </tr>
                                 </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12 right-div table-responsive  no-padding">
                        <div id="ere-overview" class="tab-pane fade in active">                           
                            <table class="table" id="detail-inner-table" style="width:100%; float:left;">
                                <tbody>
                                    <tr>
                                    <th class="table-heading">Available for Sale?</th>
                                    <td>Yes</td>
                                    </tr>
                                    <tr class="bg-grey">
                                    <th class="table-heading">Annual Maint. Fees ($):</th>
                                    <td>7410 </td>
                                    </tr>
                                    <tr>
                                    <th class="table-heading">Ownership Type :</th>
                                    <td>Deed</td>
                                    </tr>
                                    <tr class="bg-grey">
                                    <th class="table-heading">Sale Price ($):</th>
                                    <td>123 </td>
                                    </tr>
                                    <tr>
                                    <th class="table-heading">Points(#)</th>
                                    <td>NA</td>
                                    </tr>
                                    <tr class="bg-grey">
                                    <th class="table-heading">Lease Expiration :</th>
                                    <td>2022 </td>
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
                    <span>
                        <p>Willing to exchange :No</br>
                        Noted Exchange Locations :kale panni</p>
                    </span>
                </div>
            </div>

          <!--<div class="row">-->
<!--            <div class="btn-favorite"> 
                <a href="#" class="btn">Favorites</a>
            </div>  -->
        </div>
        <div id="photos-details" style="display: none;">
            <div class="col-sm-12 all-headings-values p-right-0">
                <h2>Photo Gallery</h2>
                <div class="col-sm-4 img-photo-gallery">
                    <img src="../../img/frontend/house-1.jpg" alt="" class="img-responsive">
                </div> 
                <div class="col-sm-4 img-photo-gallery">
                    <img src="../../img/frontend/house-2.jpg" alt="" class="img-responsive">
                </div> 

            </div>
        </div>
    </div>  
</div>















<div class="col-sm-12 btn-back">
    <a href="#" class="btn">Back</a>
</div>

@endsection

@section('after-scripts')
{{ Html::script("https://cdn.datatables.net/v/bs/dt-1.10.15/datatables.min.js") }}
{{ Html::script("js/backend/plugin/datatables/dataTables-extend.js") }}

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
    });
</script>
@endsection

