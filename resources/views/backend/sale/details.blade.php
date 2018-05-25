@extends ('backend.layouts.app')
@section ('title', ('Sale Details'))

@section('after-styles')
{{ Html::style("https://cdn.datatables.net/v/bs/dt-1.10.15/datatables.min.css") }}
@endsection
<?php // dd($saleDetails->toArray()); ?>
@section('page-header')
<h1>Sale Details</h1>
@endsection

@section('content')

<div class="row">
    <div class="col-lg-12">
        <h2 class="page-header">View Sale Listing</h2>
    </div>
    <!-- /.col-lg-12 -->
</div>
<div class="row">
    <div class="col-lg-12 ">
        <div class="col-lg-12">
            <div class="row">
                <div class="col-md-12">
                    <span class="bld">78451 : </span><span>jg hweqdu io qaho dw</span>
                    <hr>
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table">
                                <tbody>
                                    <tr>
                                        <th id="table-heading" style="width: 125px;">Beds</th>
                                        <td>@if(isset($saleDetails->architechture->beds)){{ $saleDetails->architechture->beds }} @endif</td>
                                    </tr>
                                    <tr>
                                        <th id="table-heading">Baths</th>
                                        <td>@if(isset($saleDetails->architechture->beds)){{ $saleDetails->architechture->baths }} @endif</td>
                                    </tr>
                                    <tr>
                                        <th id="table-heading">House Size</th>
                                        <td>@if(isset($saleDetails->architechture->beds)){{ $saleDetails->architechture->plot_size }} @endif</td>
                                    </tr>
                                    <tr>
                                        <th id="table-heading">County</th>
                                        <td>Middlesex County</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table">
                                <tbody>
                                    <tr>
                                        <th id="table-heading">Year Built</th>
                                        <td>@if(isset($saleDetails->architechture->beds)){{ $saleDetails->architechture->year_built }} @endif</td>
                                    </tr>
                                    <tr>
                                        <th id="table-heading">@if(isset($state)){{ $state->state }} @endif</th>
                                        <td>Connecticut</td>
                                    </tr>
                                    <tr>
                                        <th id="table-heading">City</th>
                                        <td>@if(isset($city)){{ $city->city }} @endif</td>
                                    </tr>
                                    <tr>
                                        <th id="table-heading">@if(isset($zipCode)){{ $zipCode->zipcode }} @endif</th>
                                        <td>6231</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <span class="bld">Price : </span><span>@if(isset($saleDetails->price)){{ $saleDetails->price }} @endif </span>
                    </div>
                    <div class="panel-body">
                        <ul class="nav nav-pills">
                            <li class="active"><a href="#settings-pills" data-toggle="tab" aria-expanded="true">Property Overview</a>
                            </li>
                            <li class=""><a href="#home-pills" data-toggle="tab" aria-expanded="false">Nearby Schools</a>
                            </li>
                            <li class=""><a href="#profile-pills" data-toggle="tab" aria-expanded="false">Photos</a>
                            </li>
                        </ul>
                    </div>
                    <div class="tab-content">

                        <div class="tab-pane fade" id="settings-pills">
                            <h4>Property Details</h4>
                            <p>wdqd eq qw</p>
                            <hr>
                            <h4>General Information</h4>
                            <p>
                            </p><div class="row">
                                <div class="col-md-6 col-sm-6">
                                    <div class="table-responsive">
                                        <table class="table" id="detail-inner-table" style="width:100%; float:left;">
                                            <tbody>
                                                <tr>
                                                    <td id="table-heading" style="width: 150px;">Beds</td>
                                                    <td>4</td>
                                                </tr>
                                                <tr>
                                                    <td id="table-heading">Baths</td>
                                                    <td>1.5</td>
                                                </tr>
                                                <tr>
                                                    <td id="table-heading">House Size</td>
                                                    <td>4000</td>
                                                </tr>
                                                <tr>
                                                    <td id="table-heading">Cooling Type</td>
                                                    <td>Evaporative</td>
                                                </tr>
                                                <tr>
                                                    <td id="table-heading">Heating Type</td>
                                                    <td>Forced air</td>
                                                </tr>
                                                <tr>
                                                    <td id="table-heading">Rooms</td>
                                                    <td>Dining room</td>
                                                </tr>
                                                <tr>
                                                    <td id="table-heading">Total Rooms</td>
                                                    <td> wsq  q w q w q w</td>
                                                </tr>
                                                <tr>
                                                    <td id="table-heading">Outdoor Amenities</td>
                                                    <td>Barbecue area</td>
                                                </tr>
                                                <tr>
                                                    <td id="table-heading">Capacity of Garage</td>
                                                    <td>8</td>
                                                </tr>
                                                <tr>
                                                    <td id="table-heading">View</td>
                                                    <td>Mountain, Park, Territorial</td>
                                                </tr>
                                                <tr>
                                                    <td id="table-heading">Virtual Tour</td>
                                                    <td>qewq.com</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6">
                                    <div class="table-responsive">
                                        <table class="table">
                                            <tbody>
                                                <tr>
                                                    <td id="table-heading" style="width: 150px;">Home Type</td>
                                                    <td>Condominium</td>
                                                </tr>
                                                <tr>
                                                    <td id="table-heading">Updated Year</td>
                                                    <td>NA</td>
                                                </tr>
                                                <tr>
                                                    <td id="table-heading">HOA dues/mo ($)</td>
                                                    <td>7845</td>
                                                </tr>
                                                <tr>
                                                    <td id="table-heading">Floor Covering</td>
                                                    <td>Carpet</td>
                                                </tr>
                                                <tr>
                                                    <td id="table-heading">Heating Fuel</td>
                                                    <td>Electric</td>
                                                </tr>
                                                <tr>
                                                    <td id="table-heading">Development Amenities</td>
                                                    <td>Basketball court</td>
                                                </tr>
                                                <tr>
                                                    <td id="table-heading">Architectural style</td>
                                                    <td>Cape Cod</td>
                                                </tr>
                                                <tr>
                                                    <td id="table-heading">Number of Stories</td>
                                                    <td>8</td>
                                                </tr>
                                                <tr>
                                                    <td id="table-heading">Basement</td>
                                                    <td>Finished</td>
                                                </tr>
                                                <tr>
                                                    <td id="table-heading">Roof Type</td>
                                                    <td>Built-up</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <p></p>
                            <hr>
                            <h4>Interior Features</h4>
                            <p>Cable ready</p>
                            <hr>
                            <h4>Exterior</h4>
                            <p>Cement or Concrete</p>
                            <hr>
                            <h4>Appliances</h4>
                            <p>Dishwasher, Range / Oven</p>
                            <hr>
                            <h4>Parkings</h4>
                            <p>Carport</p>
                            <hr>
                            <h4>Additional Features</h4>
                            <p>w s sq sqq q eq</p>

                            <a href="http://www.freezylist.com/view_disclosures.php?type=sale&amp;listingid=184" target="_blank"> <button style="text-align: left; margin-top:10px; margin-bottom:0" type="submit" class="btn btn-info">View Disclosure</button> </a>


                        </div>

                        <div class="tab-pane fade active in" id="home-pills">
                            <p>
                            </p><div class="table-responsive">
                                <style>
                                    div#pop-up17817 {
                                        display: none;
                                        position: absolute;
                                        width: 280px;
                                        padding: 10px;
                                        background: #eeeeee;
                                        color: #000000;
                                        border: 1px solid #1a1a1a;
                                        font-size: 12px;
                                    }
                                </style>
                                <script type="text/javascript">
                                    $(function () {
                                        var moveLeft = 20;
                                        var moveDown = 10;

                                        $('a#trigger17817').hover(function (e) {
                                            $('div#pop-up17817').show();
                                            //.css('top', e.pageY + moveDown)
                                            //.css('left', e.pageX + moveLeft)
                                            //.appendTo('body');
                                        }, function () {
                                            $('div#pop-up17817').hide();
                                        });

                                        $('a#trigger17817').mousemove(function (e) {
                                            $("div#pop-up17817").css('top', e.pageY + moveDown).css('left', e.pageX + moveLeft);
                                        });

                                    });
                                </script>

                                <p>
                                    School Name-<a href="#" id="trigger17817"> ANSONIA HIGH SCHOOL</a>
                                </p>

                                <!-- HIDDEN / POP-UP DIV -->
                                <div id="pop-up17817">
                                    <h5> ANSONIA HIGH SCHOOL</h5>
                                    <br>
                                    Address - 20 PULASKI HWY					   	 <br>
                                    City -  2519						<br>
                                    County-  NEW HAVEN COUNTY						<br>
                                    State -  7						<br>
                                    Zip -  3058						<br>
                                    Contact No. - 2037365060						<br>
                                    NCES ID - 						<br>
                                    State ID -

                                </div>
                                <!-- HIDDEN / POP-UP DIV -->

                                <style>
                                    div#pop-up17819 {
                                        display: none;
                                        position: absolute;
                                        width: 280px;
                                        padding: 10px;
                                        background: #eeeeee;
                                        color: #000000;
                                        border: 1px solid #1a1a1a;
                                        font-size: 12px;
                                    }
                                </style>
                                <script type="text/javascript">
                                    $(function () {
                                        var moveLeft = 20;
                                        var moveDown = 10;

                                        $('a#trigger17819').hover(function (e) {
                                            $('div#pop-up17819').show();
                                            //.css('top', e.pageY + moveDown)
                                            //.css('left', e.pageX + moveLeft)
                                            //.appendTo('body');
                                        }, function () {
                                            $('div#pop-up17819').hide();
                                        });

                                        $('a#trigger17819').mousemove(function (e) {
                                            $("div#pop-up17819").css('top', e.pageY + moveDown).css('left', e.pageX + moveLeft);
                                        });

                                    });

                                </script>

                                <p>
                                    School Name-<a href="#" id="trigger17819"> ANSONIA MIDDLE SCHOOL</a>
                                </p>

                                <!-- HIDDEN / POP-UP DIV -->
                                <div id="pop-up17819">
                                    <h5> ANSONIA MIDDLE SCHOOL</h5>
                                    <br>
                                    Address - 115 HOWARD AVE				<br>
                                    City -  2519					<br>
                                    County-  NEW HAVEN COUNTY				<br>
                                    State -  7						<br>
                                    Zip -  3058						<br>
                                    Contact No. - 2037365070				<br>
                                    NCES ID - 						<br>
                                    State ID -


                                </div>
                            </div>
                            <p></p>
                        </div>

                        <div class="tab-pane fade active in" id="profile-pills">
                            <h4>Photo Gallery</h4>
                            <hr>
                            <div class="col-xs-6 col-md-4">
                                <a class="thumbnail"> <img src="http://www.freezylist.com/uploads/845909_1524483753.jpeg" alt=""> </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('after-scripts')
{{ Html::script("https://cdn.datatables.net/v/bs/dt-1.10.15/datatables.min.js") }}
{{ Html::script("js/backend/plugin/datatables/dataTables-extend.js") }}

<script>
</script>
@endsection
