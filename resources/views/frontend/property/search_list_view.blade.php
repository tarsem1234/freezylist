@extends ('frontend.layouts.app')

@section ('title', ('Search List View'))

@section('after-styles')
{{ Html::style(mix('css/sale-rent-search.css')) }}
@endsection

@section('content')
<div class="row">
   <div class="rent-listings-bg-img">
      <img src="/img/frontend/common_banner.jpg" class="img-responsive" />
      <div class="rent-listings-text">
         <a>
            <h1>Rent Listings</h1>
         </a>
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
               <a href="{{ route('frontend.propertySearchListView') }}" class="btn btn-list-view">List View</a>
               <a href="{{ route('frontend.propertySearch') }}" class="btn btn-Map-view">Map View</a>
            </div>
         </div> 
         <div class="col-sm-12 img-filter">
            <img src="../../img/frontend/filter.jpg" class="img-responsive">
         </div>
         {{ Form::open(['route' => 'frontend.searchedProperty', 'class' => 'form-horizontal', 'method'=>'get']) }}
         <div class="col-sm-12 form-search-property">
            <div class="col-sm-12 nested-div">
               <div class="col-sm-2 formItem">
                  <div class="formField">
                     <select class="form-control" name="type" id="type">
                        <option value="Sale">Sale</option>
                        <option value="Rent">Rent</option>
                     </select>
                  </div>
               </div>
               <div class="col-sm-2 formItem">
                  <div class="formField">
                     <select class="form-control" name="radius" id="radius">
                        <option value="">Miles of zip</option>
                        <option value="10">10 Miles</option>
                        <option value="25">25 Miles</option>
                        <option value="50">50 Miles</option>
                        <option value="100">100 Miles</option>
                     </select>
                  </div>
               </div>
               <div class="col-sm-2 formItem less-filter">
                  <div class="formField">
                     <select class="form-control" name="beds" id="beds">
                        <option value="">Beds</option>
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
               </div>
               <div class="col-sm-6 formItem">
                  <div class="formField input_container">
                     <input type="text" class="form-control" name="zip" autocomplete="off" placeholder="Address & Zip Code" value="" onkeyup="autocomplet()" id="country_id">
                     <input type="hidden" class="form-control" name="zipp" id="country_idd">
                     <ul id="country_list_id"></ul>
                  </div>
               </div>
            </div>
            <div class="col-sm-12 nested-div">
               <div class="col-sm-2 formItem less-filter">
                  <div class="formField">
                     <select class="form-control" name="baths" id="baths">
                        <option value="">Baths</option>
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
               </div>
               <div class="col-sm-2 formItem less-filter">
                  <div class="form-content">
                     <select name="proptype" class="form-control">
                        <option value="">Property Type</option>
                        <option value="Single Family Home">Single Family Home</option>
                        <option value="Condominium">Condominium</option>
                        <option value="Modular">Modular</option>
                        <option value="Townhouse">Townhouse</option>
                        <option value="Multi-Family">Multi-Family</option>
                        <option value="Coop Unit">Coop Unit</option>
                        <option value="Vacant Land">Vacant Land</option>
                        <option value="Other">Other</option>
                     </select>
                  </div>
               </div>
               <div class="col-sm-2 formItem less-filter">
                  <div class="form-content">
                     <select id="plotsize" name="plotsize" class="form-control">
                        <option value="">Plot Size &gt;</option>
                        <option value="250">250-500</option>
                        <option value="500">500-750</option>
                        <option value="750">750-1000</option>
                        <option value="1000">1000-1250</option>
                        <option value="1250">1250-1500</option>
                        <option value="1500">1500-1750</option>
                        <option value="1750">1750-2000</option>
                     </select>

                  </div>
               </div>
               <div class="col-sm-2 formItem less-filter">
                  <div class="form-content">
                     <input type="text" class="form-control" name="schoolDistrict" placeholder="School District" onkeyup="autocomplet_school()" id="school_id">
                     <ul id="school_list_id">
                     </ul>
                  </div>
               </div>
               <div class="col-sm-2 formItem less-filter">
                  <div class="formField">
                     <select name="pricefrom" class="form-control" id="pricefrom" onchange="mylength(pricefrom)">
                        <option value="">Min Price</option>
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
               </div>
               <div class="col-sm-2 formItem less-filter">
                  <div class="formField">
                     <select name="priceto" class="form-control">
                        <option value="">Max Price</option>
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
               </div>
            </div>
            <div class="col-sm-12 nested-div">
               <div class="col-sm-2 formItem less-filter">
                  <div class="form-content formField">
                     <input type="text" class="form-control" name="builtYear" value="" placeholder="Built Year from">
                  </div>
               </div>
               <div class="col-sm-2 formItem less-filter">
                  <div class="form-content formField">
                     <input type="text" class="form-control" name="builtmax" value="" placeholder="Built Year to">
                  </div>
               </div>
               <div class="col-sm-2 formItem less-filter">
                  <div class="formField">
                     <select class="form-control" name="limit" id="limit">
                        <option value="">Results per page</option>
                        <option value="10">10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                     </select>
                  </div>
               </div>
               <!--<div id="rentadv">-->
               <div class="col-sm-2 formItem less-filter">
                  <div class="formField">
                     <select class="form-control" name="pets" id="pets">
                        <option selected="selected" value="">Pets Welcome</option>
                        <option value="Yes">Yes</option>
                        <option value="No">No</option>
                     </select>
                  </div>   
               </div>
               <div class="col-sm-2 formItem less-filter">
                  <div class="formField">
                     <select class="form-control" name="lease" id="lease">
                        <option selected="selected" value="">Lease Terms</option>
                        <option value="Month To Month">Month-To-Month</option>
                        <option value="Less than 6 Months"> &lt; 6 Months  </option>
                        <option value="6 to 12 Months"> 6-12 Month</option>
                        <option value="More than 1 Year"> &gt; 1 Year  </option>
                     </select>
                  </div>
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
<div class="row properties-for-rent-row">
   <div class="container">
      <div class="row">
         <div class="col-sm-12  properties-for-rent-div">
            <div class="col-sm-12 properties-for-rent-text">
               <img src="../../img/frontend/home_icon.png" class="img-responsive">
               <h2>Properties For Rent</h2>
               <h4>Search your House</h4>
            </div>
            <div class="col-sm-9 left-div">
               <div class="col-sm-12 left-div-row">
                  <div class="col-sm-7 image-div">
                     <img src="../../img/frontend/list-home.jpg" class="img-responsive">
                  </div>
                  <div class="col-sm-5 text-div">
                     <div class="address-townhouse">
                        <h3 class="street-address">914 Leach Avenue, APT # 2D</h3>
                        <h3 class="townhouse">Thomasville, NC 27284</h3>
                     </div>
                     <div class="state-plot-home">
                        <p>State:<span>Alaska</span></p>
                        <p>Plot Size:<span>4 acres</span></p>
                        <p>Home Type:<span>single family home</span></p>
                     </div>
                     <div class="img-bottom-div">
                        <table>
                           <tbody>
                              <tr>
                                 <td class="nested-all-divs bg-green">
                                    <p><i class="fa fa-square color-black" aria-hidden="true"></i>plot size</p>
                                 </td>
                                 <td class="nested-all-divs bg-black beds">
                                    <p><i class="fa fa-bed color-green" aria-hidden="true"></i>beds</p>
                                 </td>
                                 <td class="nested-all-divs bg-green baths">
                                    <p><i class="fa fa-bath color-black" aria-hidden="true"></i>baths</p>
                                 </td>
                                 <td class="nested-all-divs price-div">
                                    <p><i class="fa fa-usd color-green" aria-hidden="true"></i>price</p>
                                 </td>
                              </tr>
                           </tbody>
                        </table>
                     </div>
                  </div>
               </div>
               <div class="col-sm-12 left-div-row">
                  <div class="col-sm-7 image-div">
                     <img src="../../img/frontend/list-home.jpg" class="img-responsive">
                  </div>
                  <div class="col-sm-5 text-div">
                     <img src="../../img/frontend/list-home.jpg" class="img-responsive">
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



@endsection
@section('after-scripts')

<script>
   $(document).ready(function () {
      $(".btn-less-filters").click(function () {
         $(".less-filter").hide();
      });
      $(".btn-more-filters").click(function () {
         $(".less-filter").show();
      });

      $('.btn-clear-less-more-filetrs .btns-less-more').on('click', function () {
         var $this = $(this);
         $('.' + $this.attr('data-show')).hide().siblings().show();
      });
<?php if (isset($search)) { ?>
         $(".images-row").show();
         $(".btn-search").click(function (e) {
            e.preventDefault();
            $(".images-row").show();
         });
<?php } ?>


   });

</script>


@endsection 
