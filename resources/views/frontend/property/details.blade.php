{{ dump($additional_information->toArray()) }}
@extends ('frontend.layouts.app')
@section ('title', ('Details')))

@section('after-styles')
{{ Html::style("https://cdn.datatables.net/v/bs/dt-1.10.15/datatables.min.css") }}
{{ Html::style(mix('css/sale-rent-search.css')) }}
@endsection

@section('content')

<!--<style>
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
   #overview h3{
      padding: 0 0 0 15px;
   }
   #schools p{
      padding: 0 0 0 15px;
   }
   .bld {
      font-size: 22px;
   }
   hr {
      border: #999 1px solid !important;
   }
   #settings-pills,#photos hr {
      margin-left: 20px;
      margin-right: 20px;
   }

</style>-->

<div class="row">
   <div class="panel panel-default" class="table_main" style="padding:10px 50px 0 50px;overflow: hidden;">
      <?php $notAvailable = "NA" ?>


      <span>@if($property->street_address){{ $property->street_address }} @else {{ $notAvailable }} @endif</span>
      <hr>
      <!--if property field is not available-->
      <div class="row">
         <div class="col-md-6">
            <table class="table">
               <tbody>
                  <tr>
                     <th class="table-heading">Baths</th>
                     <td>@if($property->architechture->baths){{ $property->architechture->baths }} @else {{ $notAvailable }} @endif</td>
                  </tr>
                  <tr>
                     <th class="table-heading">Year Built</th>
                     <td>@if($property->architechture->year_built){{ $property->architechture->year_built }} @else {{ $notAvailable }} @endif</td>
                  </tr>
                  <tr>
                     <th class="table-heading">City</th>
                     <td>@if($city){{ $city->city }} @else {{ $notAvailable }} @endif</td>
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
                     <th class="table-heading">Beds</th>
                     <td>@if($property->architechture->beds){{ $property->architechture->beds }} @else {{ $notAvailable }} @endif</td>
                  </tr>
                  <tr>
                     <th class="table-heading">Plot Size(Sq Ft)</th>
                     <td>@if($property->architechture->plot_size){{ $property->architechture->plot_size }} @else {{ $notAvailable }} @endif</td>
                  </tr>
                  <tr>
                     <th class="table-heading">State</th>
                     <td>@if($state->state){{ $state->state }} @else {{ $notAvailable }} @endif</td>
                  </tr>
                  <tr>
                     <th class="table-heading">Zip Code</th>
                     <td>@if($zipCode){{ $zipCode->zipcode }} @else {{ $notAvailable }} @endif</td>
                  </tr>
                  <tr>
                     <th class="table-heading">Townhouse/APT#</th>
                     <td>@if($property->townhouse_apt){{ $property->townhouse_apt }} @else {{ $notAvailable }} @endif</td>
                  </tr>
               </tbody>
            </table>
         </div>
      </div>
   </div>
</div>



<div class="all-details-div">
   <!--<div class="panel panel-default">-->
   <div class="price-heading">
      <h4 class="bld">Price:<span>@if($property->price){{ $property->price }} @else {{ $notAvailable }} @endif </span></h4>
      <a href="#" class="btn btn-contact-seller">Contact Seller</a>
   </div>
   <div class="panel-body">
      <ul class="nav nav-pills">
         <li class="active"><a href="#overview" data-toggle="tab" aria-expanded="true">Overview</a>
         </li>
         <li class=""><a href="#schools" data-toggle="tab" aria-expanded="false">Schools</a>
         </li>
         <li class=""><a href="#photos" data-toggle="tab" aria-expanded="false">Photos</a>
         </li>
      </ul>
   </div>
   <div class="tab-content">

      <div class="tab-pane fade active in" style="padding-bottom: 10px;" id="overview">
         <h3>Property Details</h3>
         <p>@if($property->architechture->describe_your_home){{ $property->architechture->describe_your_home }} @else {{ $notAvailable }}  @endif</p>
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
                           <td>@if($property->architechture->beds){{ $property->architechture->beds }} @else {{ $notAvailable }}  @endif</td>
                        </tr>
                        <tr>
                           <th class="table-heading">Baths</th>
                           <td>@if($property->architechture->baths){{ $property->architechture->baths }} @else {{ $notAvailable }}  @endif</td>
                        </tr>
                        <tr>
                           <th class="table-heading">Plot Size</th>
                           <td>@if($property->architechture->plot_size){{ $property->architechture->plot_size }} @else {{ $notAvailable }}  @endif</td>
                        </tr>


                        <tr>
                           <th class="table-heading">Cooling Type</th>
                           <?php
                           if (isset($additional_information['Cooling Type'])) {
                              $rooms = [];
                              foreach ($additional_information['Cooling Type'] as $information) {
                                 $rooms[] = $information->name;
                              }
                              $allRooms = implode(", ", $rooms);
                              ?>
                              <td>{{ $allRooms }}</td>
                           <?php } else { ?>
                              <td>{{ $notAvailable }}</td>
                           <?php } ?>
                        </tr>
                        <tr>
                           <th class="table-heading">Heating Type</th>
                           <?php
                           if (isset($additional_information['Heating Type'])) {
                              $heatingType = [];
                              foreach ($additional_information['Heating Type'] as $information) {
                                 $heatingType[] = $information->name;
                              }
                              $type = implode(", ", $heatingType);
                              ?>
                              <td>{{ $type }}</td>
                           <?php } else { ?>
                              <td>{{ $notAvailable }}</td>
                           <?php } ?>
                        </tr>
                        <tr>
                           <th class="table-heading">Rooms</th>
                           <?php
                           if (isset($additional_information['Rooms'])) {
                              $rooms = [];
                              foreach ($additional_information['Rooms'] as $information) {
                                 $rooms[] = $information->name;
                              }
                              $allRooms = implode(", ", $rooms);
                              ?>
                              <td>{{ $allRooms }}</td>
                           <?php } else { ?>
                              <td>{{ $notAvailable }}</td>
                           <?php } ?>
                        </tr>


                        <tr>
                           <th class="table-heading">Total Rooms</th>
                           <td>@if($property->architechture->total_rooms){{ $property->architechture->total_rooms }} @else {{ $notAvailable }}  @endif</td>
                        </tr>
                        <tr>
                           <th class="table-heading">Outdoor Amenities</th>
                           <?php
                           if (isset($additional_information['Outdoor Amenities'])) {
                              $outdoor = [];
                              foreach ($additional_information['Outdoor Amenities'] as $information) {
                                 $outdoor[] = $information->name;
                              }
                              $outdoorAme = implode(", ", $outdoor);
                              ?>
                              <td>{{ $outdoorAme }}</td>
                           <?php } else { ?>
                              <td>{{ $notAvailable }}</td>
                           <?php } ?>
                        </tr>
                        <tr>
                           <th class="table-heading">Capacity of Garage</th>
                           <td>@if($property->architechture->garage_capacity){{ $property->architechture->garage_capacity }} @else {{ $notAvailable }}  @endif</td>
                        </tr>
                        <tr>
                           <th class="table-heading">View</th>
                           <?php
                           if (isset($additional_information['View'])) {
                              $view = [];
                              foreach ($additional_information['View'] as $information) {
                                 $view[] = $information->name;
                              }
                              $viewAll = implode(", ", $view);
                              ?>
                              <td>{{ $viewAll }}</td>
                           <?php } else { ?>
                              <td>{{ $notAvailable }}</td>
                           <?php } ?>
                        </tr>
                        <tr>
                           <th class="table-heading">Virtual Tour</th>
                           @if($property->virtual_tour_url)
                           <td>{{ $property->virtual_tour_url }}</td>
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
                           <td>@if($property->architechture->home_type){{ config('constant.home_type.' . $property->architechture->home_type) }} @endif</td>
                        </tr>
                        <tr>
                           <th class="table-heading">Updated Year</th>
                           <td>@if($property->architechture->year_updated){{ $property->architechture->year_updated }} @else {{ $notAvailable }} @endif</td>
                        </tr>
                        <tr>
                           <th class="table-heading">HOA dues/mo ($)</th>
                           <td>@if($property->architechture->HOA_dues){{ $property->architechture->HOA_dues }} @else {{ $notAvailable }} @endif</td>
                        </tr>
                        <tr>
                           <th class="table-heading">Floor Covering</th>
                           <?php
                           if (isset($additional_information['Floor Covering'])) {
                              $floor = [];
                              foreach ($additional_information['Floor Covering'] as $information) {
                                 $floor[] = $information->name;
                              }
                              $floorCovering = implode(", ", $floor);
                              ?>
                              <td>{{ $floorCovering }}</td>
                           <?php } else { ?>
                              <td>{{ $notAvailable }}</td>
                           <?php } ?>
                        </tr>
                        <tr>
                           <th class="table-heading">Heating Fuel</th>
                           <?php
                           if (isset($additional_information['Heating Fuel'])) {
                              $heatingF = [];
                              foreach ($additional_information['Heating Fuel'] as $information) {
                                 $heatingF[] = $information->name;
                              }
                              $heatingFuel = implode(", ", $heatingF);
                              ?>
                              <td>{{ $heatingFuel }}</td>
                           <?php } else { ?>
                              <td>{{ $notAvailable }}</td>
                           <?php } ?>
                        </tr>
                        <tr>
                           <th class="table-heading">Building/Development Amenities</th>
                           <?php
                           if (isset($additional_information['Building/Development Amenities'])) {
                              $building = [];
                              foreach ($additional_information['Building/Development Amenities'] as $information) {
                                 $building[] = $information->name;
                              }
                              $buildingAme = implode(", ", $building);
                              ?>
                              <td>{{ $buildingAme }}</td>
                           <?php } else { ?>
                              <td>{{ $notAvailable }}</td>
                           <?php } ?>
                        </tr>
                        <tr>
                           <th class="table-heading">Architectural Style</th>
                           <?php
                           if (isset($additional_information['Architectural Style'])) {
                              $architectural = [];
                              foreach ($additional_information['Architectural Style'] as $information) {
                                 $architectural[] = $information->name;
                              }
                              $architecturalStyle = implode(", ", $architectural);
                              ?>
                              <td>{{ $architecturalStyle }}</td>
                           <?php } else { ?>
                              <td>{{ $notAvailable }}</td>
                           <?php } ?>
                        </tr>



                        <tr>
                           <th class="table-heading">Number of Stories</th>
                           <td>@if($property->architechture->stories){{ $property->architechture->stories }} @endif</td>
                        </tr>
                        <tr>
                           <th class="table-heading">Basement</th>
                           <td>@if($property->architechture->basement){{ config('constant.basement.'.$property->architechture->basement) }} @else {{ $notAvailable }} @endif</td>
                        </tr>
                        <tr>
                           <th class="table-heading">Roof Type</th>
                           <?php
                           if (isset($additional_information['Roof Type'])) {
                              $roof = [];
                              foreach ($additional_information['Roof Type'] as $information) {
                                 $roof[] = $information->name;
                              }
                              $roofType = implode(", ", $roof);
                              ?>
                              <td>{{ $roofType }}</td>
                           <?php } else { ?>
                              <td>{{ $notAvailable }}</td>
                           <?php } ?>
                        </tr>
                     </tbody>
                  </table>
               </div>
            </div>
         </div>
         <hr>
         <h3>Interior Features</h3>
         <?php
         if (isset($additional_information['Interior Features'])) {
            $interior = [];
            foreach ($additional_information['Interior Features'] as $information) {
               $interior[] = $information->name;
            }
            $interiorFeatures = implode(", ", $interior);
            ?>
            <p>{{ $interiorFeatures }}</p>
         <?php } else { ?>
            <p>{{ $notAvailable }}</p>
         <?php } ?>
         <hr>
         <h3>Exterior</h3>
         <?php
         if (isset($additional_information['Exterior'])) {
            $exterior = [];
            foreach ($additional_information['Exterior'] as $information) {
               $exterior[] = $information->name;
            }
            $exteriorFea = implode(", ", $exterior);
            ?>
            <p>{{ $exteriorFea }}</p>
         <?php } else { ?>
            <p>{{ $notAvailable }}</p>
         <?php } ?>
         <hr>
         <h3>Appliances</h3>
         <?php
         if (isset($additional_information['Appliances'])) {
            $appliances = [];
            foreach ($additional_information['Appliances'] as $information) {
               $appliances[] = $information->name;
            }
            $appliancesAll = implode(", ", $appliances);
            ?>
            <p>{{ $appliancesAll }}</p>
         <?php } else { ?>
            <p>{{ $notAvailable }}</p>
         <?php } ?>
         <hr>
         <h3>Parkings</h3>
         <?php
         if (isset($additional_information['Parkings'])) {
            $parkings = [];
            foreach ($additional_information['Parkings'] as $information) {
               $parkings[] = $information->name;
            }
            $parkingsAvail = implode(", ", $parkings);
            ?>
            <p>{{ $parkingsAvail }}</p>
         <?php } else { ?>
            <p>{{ $notAvailable }}</p>
         <?php } ?>
         <hr>
         <h3>Additional Features</h3>
         <p>@if($property->architechture->additional_features){{ $property->architechture->additional_features }} @endif</p>
         <br>
         <a href="#" target="_blank">
            <button style="text-align: left; margin:10px; margin-bottom:0" type="submit" class="btn btn-info">Favorites</button>
         </a>
      </div>

      <div class="tab-pane fade" id="schools">
         <div class="table-responsive99">
            <h3>Nearby Schools</h3>
            <p>School District:-@if($school){{ $school->school_district }} @else {{ $notAvailable }} @endif</p>
            <p>
               School Name:-<a href="#"> @if($school){{ $school->name }} @else {{ $notAvailable }} @endif</a>
            </p>
         </div>
      </div>

      <div class="tab-pane fade" id="photos" style="overflow: hidden;">
         <h3>Photo Gallery</h3>
         <hr>
         <div class="col-xs-6 col-md-4">
            <a class="thumbnail">
               <?php if ($property->images) { ?>
                  @foreach($property->images as $image)
                  <img src="{{ asset('uploads' . '/' . $image->image) }}" alt="">
                  @endforeach
               <?php } else { ?>
                  <p>NA</p>
               <?php } ?>
            </a>
         </div>
      </div>
   </div>
   <!--</div>-->
</div>
<div class="row">
   <div class="col-lg-12">
      <a href="{{ route('frontend.propertySearch') }}"><button type="button" class="btn btn-primary">Back</button></a><br><br>
   </div>
</div>

@endsection

@section('after-scripts')
{{ Html::script("https://cdn.datatables.net/v/bs/dt-1.10.15/datatables.min.js") }}
{{ Html::script("js/backend/plugin/datatables/dataTables-extend.js") }}

<script>
</script>
@endsection
