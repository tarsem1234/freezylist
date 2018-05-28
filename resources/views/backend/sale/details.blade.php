@extends ('backend.layouts.app')
@section ('title', ('Sale Details'))

@section('after-styles')
{{ Html::style("https://cdn.datatables.net/v/bs/dt-1.10.15/datatables.min.css") }}
@endsection
<?php // dd($saleDetails->architechture->home_type); ?>
@section('page-header')

<h1>View Sale Listing</h1>

@endsection
@section('content')

<style>
    .table-heading{
        width: 125px;
        border-left: 1px solid #ccc;
    }
    td, th{
        border-right: 1px solid #ccc;
        border-bottom: 1px solid #ccc;
        text-align: left;
        border-top: 1px solid #ddd !important;
    }
    th{
    }
    #profile-pills h3{
        padding: 0 0 0 15px;
    }
    #home-pills p{
        padding: 0 0 0 15px;
    }
    .bld {
        font-size: 22px;
    }
    hr {
        border: #999 1px solid !important;
    }
    #settings-pills,#profile-pills hr {
        margin-left: 20px;
        margin-right: 20px;
    }

</style>

<div class="row">
    <div class="panel panel-default" class="table_main" style="padding:10px 50px 0 50px;overflow: hidden;">

        <span class="bld"><b>78451 : </b></span><span>jg hweqdu io qaho dw</span>
        <hr>
        <!--if property field is not available-->
        <?php $notAvailable = "NA" ?>
        <div class="row">
            <div class="col-md-6">
                <table class="table">
                    <tbody>
                        <tr>
                            <th class="table-heading">Beds</th>
                            <td>@if($saleDetails->architechture->beds){{ $saleDetails->architechture->beds }} @else {{ $notAvailable }} @endif</td>
                        </tr>
                        <tr>
                            <th class="table-heading">Baths</th>
                            <td>@if($saleDetails->architechture->baths){{ $saleDetails->architechture->baths }} @else {{ $notAvailable }} @endif</td>
                        </tr>
                        <tr>
                            <th class="table-heading">House Size</th>
                            <td>@if($saleDetails->architechture->plot_size){{ $saleDetails->architechture->plot_size }} @else {{ $notAvailable }} @endif</td>
                        </tr>
                        <tr>
                            <th class="table-heading">County</th>
                            <td>@if($county){{ $county->county }} @else {{ $notAvailable }} @endif</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table">
                    <tbody>
                        <tr>
                            <th class="table-heading">Year Built</th>
                            <td>@if($saleDetails->architechture->year_built){{ $saleDetails->architechture->year_built }} @else {{ $notAvailable }} @endif</td>
                        </tr>
                        <tr>
                            <th class="table-heading">@if($state){{ $state->state }} @else {{ $notAvailable }} @endif</th>
                            <td>Connecticut</td>
                        </tr>
                        <tr>
                            <th class="table-heading">City</th>
                            <td>@if($city){{ $city->city }} @else {{ $notAvailable }} @endif</td>
                        </tr>
                        <tr>
                            <th class="table-heading">Zip Code</th>
                            <td>@if($zipCode){{ $zipCode->zipcode }} @else {{ $notAvailable }} @endif</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h4 class="bld"><b>Price : </b><span>@if($saleDetails->price){{ $saleDetails->price }} @else {{ $notAvailable }} @endif </span></h4>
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

                    <div class="tab-pane fade active in" style="padding-bottom: 10px;" id="settings-pills">
                        <h3>Property Details</h3>
                        <p>@if($saleDetails->architechture->describe_your_home){{ $saleDetails->architechture->describe_your_home }} @else {{ $notAvailable }}  @endif</p>
                        <hr>
                        <h3>General Information</h3>
                        <p></p>
                        <div class="row">
                            <div class="col-md-6 col-sm-6">
                                <div class="table-responsive99">
                                    <table class="table" id="detail-inner-table" style="width:100%; float:left;">
                                        <tbody>
                                            <tr>
                                                <th class="table-heading">Beds</th>
                                                <td>@if($saleDetails->architechture->beds){{ $saleDetails->architechture->beds }} @else {{ $notAvailable }}  @endif</td>
                                            </tr>
                                            <tr>
                                                <th class="table-heading">Baths</th>
                                                <td>@if($saleDetails->architechture->baths){{ $saleDetails->architechture->baths }} @else {{ $notAvailable }}  @endif</td>
                                            </tr>
                                            <tr>
                                                <th class="table-heading">House Size</th>
                                                <td>@if($saleDetails->architechture->plot_size){{ $saleDetails->architechture->plot_size }} @else {{ $notAvailable }}  @endif</td>
                                            </tr>
                                            <tr>
                                                <th class="table-heading">Cooling Type</th>
                                                    @if($saleDetails->additional_information)
                                                    @foreach($saleDetails->additional_information as $information)
                                                    @if($information->parent->name == 'Cooling Type')
                                                <td>{{ $information->name }}</td>
                                                @endif
                                                @endforeach
                                                @endif
                                            </tr>
                                            <tr>
                                                <th class="table-heading">Heating Type</th>
                                                    @if($saleDetails->additional_information)
                                                    @foreach($saleDetails->additional_information as $information)
                                                    @if($information->parent->name == 'Heating Type')
                                                <td>{{ $information->name }}</td>
                                                @endif
                                                @endforeach
                                                @endif
                                            </tr>
                                            <tr>
                                                <th class="table-heading">Rooms</th>
                                                    @if($saleDetails->additional_information)
                                                    @foreach($saleDetails->additional_information as $information)
                                                    @if($information->parent->name == 'Rooms')
                                                <td>{{ $information->name }}</td>
                                                @endif
                                                @endforeach
                                                @endif
                                            </tr>
                                            <tr>
                                                <th class="table-heading">Total Rooms</th>
                                                <td>@if($saleDetails->architechture->total_rooms){{ $saleDetails->architechture->total_rooms }} @else {{ $notAvailable }}  @endif</td>
                                            </tr>
                                            <tr>
                                                <th class="table-heading">Outdoor Amenities</th>
                                                    @if($saleDetails->additional_information)
                                                    @foreach($saleDetails->additional_information as $information)
                                                    @if($information->parent->name == 'Outdoor Amenities')
                                                <td>{{ $information->name }}</td>
                                                @endif
                                                @endforeach
                                                @endif
                                            </tr>
                                            <tr>
                                                <th class="table-heading">Capacity of Garage</th>
                                                <td>@if($saleDetails->architechture->garage_capacity){{ $saleDetails->architechture->garage_capacity }} @else {{ $notAvailable }}  @endif</td>
                                            </tr>
                                            <tr>
                                                <th class="table-heading">View</th>
                                                    @if($saleDetails->additional_information)
                                                    @foreach($saleDetails->additional_information as $information)
                                                    @if($information->parent->name == 'View')
                                                <td>{{ $information->name }}</td>
                                                @endif
                                                @endforeach
                                                @endif
                                            </tr>
                                            <tr>
                                                <th class="table-heading">Virtual Tour</th>
                                                    @if($saleDetails->virtual_tour_url)
                                                <td>{{ $saleDetails->virtual_tour_url }}</td>
                                                @else
                                                <td>{{ $notAvailable }}</td>
                                                @endif
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-6">
                                <div class="table-responsive99">
                                    <table class="table">
                                        <tbody class="right-td">
                                            <tr>
                                                <th class="table-heading">Home Type</th>
                                                <td>@if($saleDetails->architechture->home_type){{ config('constant.home_type.' . $saleDetails->architechture->home_type) }} @endif</td>
                                            </tr>
                                            <tr>
                                                <th class="table-heading">Updated Year</th>
                                                <td>@if($saleDetails->architechture->year_updated){{ $saleDetails->architechture->year_updated }} @else {{ $notAvailable }} @endif</td>
                                            </tr>
                                            <tr>
                                                <th class="table-heading">HOA dues/mo ($)</th>
                                                <td>@if($saleDetails->architechture->HOA_dues){{ $saleDetails->architechture->HOA_dues }} @else {{ $notAvailable }} @endif</td>
                                            </tr>
                                            <tr>
                                                <th class="table-heading">Floor Covering</th>
                                                    @if($saleDetails->additional_information)
                                                    @foreach($saleDetails->additional_information as $information)
                                                    @if($information->parent->name == 'Floor Covering')
                                                <td>{{ $information->name }}</td>
                                                @endif
                                                @endforeach
                                                @endif
                                            </tr>
                                            <tr>
                                                <th class="table-heading">Heating Fuel</th>
                                                    @if($saleDetails->additional_information)
                                                    @foreach($saleDetails->additional_information as $information)
                                                    @if($information->parent->name == 'Heating Fuel')
                                                <td>{{ $information->name }}</td>
                                                @endif
                                                @endforeach
                                                @endif
                                            </tr>
                                            <tr>
                                                <th class="table-heading">Building/Development Amenities</th>
                                                    @if($saleDetails->additional_information)
                                                    @foreach($saleDetails->additional_information as $information)
                                                    @if($information->parent->name == 'Building/Development Amenities')
                                                <td>{{ $information->name }}</td>
                                                @endif
                                                @endforeach
                                                @endif
                                            </tr>
                                            <tr>
                                                <th class="table-heading">Architectural style</th>
                                                    @if($saleDetails->additional_information)
                                                    @foreach($saleDetails->additional_information as $information)
                                                    @if($information->parent->name == 'Architectural style')
                                                <td>{{ $information->name }}</td>
                                                @endif
                                                @endforeach
                                                @endif
                                            </tr>
                                            <tr>
                                                <th class="table-heading">Number of Stories</th>
                                                <td>@if($saleDetails->architechture->stories){{ $saleDetails->architechture->stories }} @endif</td>
                                            </tr>
                                            <tr>
                                                <th class="table-heading">Basement</th>
                                                <td>@if($saleDetails->architechture->basement){{ $saleDetails->architechture->basement }} @else {{ $notAvailable }} @endif</td>
                                            </tr>
                                            <tr>
                                                <th class="table-heading">Roof Type</th>
                                                    @if($saleDetails->additional_information)
                                                    @foreach($saleDetails->additional_information as $information)
                                                    @if($information->parent->name == 'Roof Type')
                                                <td>{{ $information->name }}</td>
                                                @endif
                                                @endforeach
                                                @endif
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <h3>Interior Features</h3>
                        @if($saleDetails->additional_information)
                        @foreach($saleDetails->additional_information as $information)
                        @if($information->parent->name == 'Indoor Features')
                        <p>{{ $information->name }}</p>
                        @endif
                        @endforeach
                        @endif
                        <hr>
                        <h3>Exterior</h3>
                        @if($saleDetails->additional_information)
                        @foreach($saleDetails->additional_information as $information)
                        @if($information->parent->name == 'Exterior')
                        <p>{{ $information->name }}</p>
                        @endif
                        @endforeach
                        @endif
                        <hr>
                        <h3>Appliances</h3>
                        @if($saleDetails->additional_information)
                        @foreach($saleDetails->additional_information as $information)
                        @if($information->parent->name == 'Appliances')
                        <p>{{ $information->name }}</p>
                        @endif
                        @endforeach
                        @endif
                        <hr>
                        <h3>Parkings</h3>
                        @if($saleDetails->additional_information)
                        @foreach($saleDetails->additional_information as $information)
                        @if($information->parent->name == 'Parking')
                        <p>{{ $information->name }}</p>
                        @endif
                        @endforeach
                        @endif
                        <hr>
                        <h3>Additional Features</h3>
                        <p>@if($saleDetails->architechture->additional_features){{ $saleDetails->architechture->additional_features }} @endif</p>
                        <br>
                        <a href="#" target="_blank">
                            <button style="text-align: left; margin:10px; margin-bottom:0" type="submit" class="btn btn-info">View Disclosure</button>
                        </a>
                    </div>

                    <div class="tab-pane fade" id="home-pills">
                        <div class="table-responsive99">
                            <p>
                                School Name:-<a href="#"> @if($school){{ $school->name }} @else {{ $notAvailable }} @endif</a>
                            </p>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="profile-pills" style="overflow: hidden;">
                        <h3>Photo Gallery</h3>
                        <hr>
                        <div class="col-xs-6 col-md-4">
                            <a class="thumbnail">
                                @if($saleDetails->image)
                                <img src="{{ asset('storage' . '/' . $saleDetails->image->image) }}" alt="">
                                @else
                                <p>NA</p>
                                @endif
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <a href="{{ route('admin.saleIndex') }}"><button type="button" class="btn btn-primary">Back</button></a><br><br>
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
