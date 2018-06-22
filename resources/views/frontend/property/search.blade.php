@extends ('frontend.layouts.app')

@section ('title', ('Sale Rent Search'))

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
               <a href="#" class="btn btn-list-view">List View</a>
               <a href="#" class="btn btn-Map-view">Map View</a>
            </div>
         </div> 
         {{ Form::open(['route' => 'frontend.searchedProperty', 'class' => 'form-horizontal']) }}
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
               <div class="col-sm-2 formItem">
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
               <div class="col-sm-2 formItem">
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
               <div class="col-sm-2 formItem">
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
               <div class="col-sm-2 formItem">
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
               <div class="col-sm-2 formItem">
                  <div class="form-content">
                     <input type="text" class="form-control" name="schoolDistrict" placeholder="School District" onkeyup="autocomplet_school()" id="school_id">
                     <ul id="school_list_id">
                     </ul>
                  </div>
               </div>
               <div class="col-sm-2 formItem">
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
               <div class="col-sm-2 formItem">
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
               <div class="col-sm-2 formItem">
                  <div class="form-content formField">
                     <input type="text" class="form-control" name="builtYear" value="" placeholder="Built Year from">
                  </div>
               </div>
               <div class="col-sm-2 formItem">
                  <div class="form-content formField">
                     <input type="text" class="form-control" name="builtmax" value="" placeholder="Built Year to">
                  </div>
               </div>
               <div class="col-sm-2 formItem">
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
               <div class="col-sm-2 formItem">
                  <div class="formField">
                     <select class="form-control" name="pets" id="pets">
                        <option selected="selected" value="">Pets Welcome</option>
                        <option value="Yes">Yes</option>
                        <option value="No">No</option>
                     </select>
                  </div>   
               </div>
               <div class="col-sm-2 formItem">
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
               <div class="col-sm-2 formItem">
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
               <button type="submit" class="btn">Search</button>
            </div>
         </div>
         {{ Form::close() }}
      </div>
      <div class="btn-clear-less-more-filetrs">
         <a href="#" class="btn btn-clear-filters">Clear Filters</a>
         <a href="#" class="btn btn-less-filters">Less Filters</a>
         <a href="#" class="btn btn-more-filters">More Filters</a>
      </div>
   </div> 
</div>
<div class="row images-row">
   <!--<div class="col-sm-12">-->
   <div class="col-sm-5 img-map">
      <img src="../../img/frontend/map.jpg" class="img-responsive">
      <!--      <div id="mview">
               <div id="mapView" style="height: 639px; position: relative; overflow: hidden;"><div style="height: 100%; width: 100%; position: absolute; top: 0px; left: 0px; background-color: rgb(229, 227, 223);"><div class="gm-style" style="position: absolute; z-index: 0; left: 0px; top: 0px; height: 100%; width: 100%; padding: 0px; border-width: 0px; margin: 0px;"><div tabindex="0" style="position: absolute; z-index: 0; left: 0px; top: 0px; height: 100%; width: 100%; padding: 0px; border-width: 0px; margin: 0px; cursor: url(&quot;http://maps.gstatic.com/mapfiles/openhand_8_8.cur&quot;), default; touch-action: pan-x pan-y;"><div style="z-index: 1; position: absolute; left: 50%; top: 50%; transform: translate(0px, 0px);"><div style="position: absolute; left: 0px; top: 0px; z-index: 100; width: 100%;"><div style="position: absolute; left: 0px; top: 0px; z-index: 0;"><div style="position: absolute; z-index: 1; transform: matrix(1, 0, 0, 1, -6, -203);"><div style="position: absolute; left: 0px; top: 256px; width: 256px; height: 256px;"><div style="width: 256px; height: 256px;"></div></div><div style="position: absolute; left: -256px; top: 256px; width: 256px; height: 256px;"><div style="width: 256px; height: 256px;"></div></div><div style="position: absolute; left: -256px; top: 0px; width: 256px; height: 256px;"><div style="width: 256px; height: 256px;"></div></div><div style="position: absolute; left: 0px; top: 0px; width: 256px; height: 256px;"><div style="width: 256px; height: 256px;"></div></div><div style="position: absolute; left: 256px; top: 0px; width: 256px; height: 256px;"><div style="width: 256px; height: 256px;"></div></div><div style="position: absolute; left: 256px; top: 256px; width: 256px; height: 256px;"><div style="width: 256px; height: 256px;"></div></div><div style="position: absolute; left: 256px; top: 512px; width: 256px; height: 256px;"><div style="width: 256px; height: 256px;"></div></div><div style="position: absolute; left: 0px; top: 512px; width: 256px; height: 256px;"><div style="width: 256px; height: 256px;"></div></div><div style="position: absolute; left: -256px; top: 512px; width: 256px; height: 256px;"><div style="width: 256px; height: 256px;"></div></div><div style="position: absolute; left: -256px; top: -256px; width: 256px; height: 256px;"><div style="width: 256px; height: 256px;"></div></div><div style="position: absolute; left: 0px; top: -256px; width: 256px; height: 256px;"><div style="width: 256px; height: 256px;"></div></div><div style="position: absolute; left: 256px; top: -256px; width: 256px; height: 256px;"><div style="width: 256px; height: 256px;"></div></div></div></div></div><div style="position: absolute; left: 0px; top: 0px; z-index: 101; width: 100%;"></div><div style="position: absolute; left: 0px; top: 0px; z-index: 102; width: 100%;"></div><div style="position: absolute; left: 0px; top: 0px; z-index: 103; width: 100%;"><div style="position: absolute; left: 0px; top: 0px; z-index: -1;"><div style="position: absolute; z-index: 1; transform: matrix(1, 0, 0, 1, -6, -203);"><div style="width: 256px; height: 256px; overflow: hidden; position: absolute; left: 0px; top: 0px;"></div><div style="width: 256px; height: 256px; overflow: hidden; position: absolute; left: -256px; top: 0px;"></div><div style="width: 256px; height: 256px; overflow: hidden; position: absolute; left: -256px; top: -256px;"></div><div style="width: 256px; height: 256px; overflow: hidden; position: absolute; left: 0px; top: -256px;"></div><div style="width: 256px; height: 256px; overflow: hidden; position: absolute; left: 0px; top: 256px;"></div><div style="width: 256px; height: 256px; overflow: hidden; position: absolute; left: -256px; top: 256px;"></div><div style="width: 256px; height: 256px; overflow: hidden; position: absolute; left: 0px; top: 512px;"></div><div style="width: 256px; height: 256px; overflow: hidden; position: absolute; left: -256px; top: 512px;"></div><div style="width: 256px; height: 256px; overflow: hidden; position: absolute; left: 256px; top: 0px;"></div><div style="width: 256px; height: 256px; overflow: hidden; position: absolute; left: 256px; top: 256px;"></div><div style="width: 256px; height: 256px; overflow: hidden; position: absolute; left: 256px; top: 512px;"></div><div style="width: 256px; height: 256px; overflow: hidden; position: absolute; left: 256px; top: -256px;"></div></div></div><div style="width: 36px; height: 36px; overflow: hidden; position: absolute; left: 260px; top: -428px; z-index: -392; animation-duration: 500ms; animation-iteration-count: 1; animation-name: _gm4968;"><img alt="" src="images/marker-green.png" draggable="false" style="position: absolute; left: 0px; top: 0px; width: 36px; height: 36px; user-select: none; border: 0px; padding: 0px; margin: 0px; max-width: none; opacity: 1;"></div><div style="width: 36px; height: 36px; overflow: hidden; position: absolute; left: 744px; top: -239px; z-index: -203; animation-duration: 500ms; animation-iteration-count: 1; animation-name: _gm4968;"><img alt="" src="images/marker-green.png" draggable="false" style="position: absolute; left: 0px; top: 0px; width: 36px; height: 36px; user-select: none; border: 0px; padding: 0px; margin: 0px; max-width: none; opacity: 1;"></div><div style="width: 36px; height: 36px; overflow: hidden; position: absolute; left: 190px; top: -455px; z-index: -419; animation-duration: 500ms; animation-iteration-count: 1; animation-name: _gm4968;"><img alt="" src="images/marker-green.png" draggable="false" style="position: absolute; left: 0px; top: 0px; width: 36px; height: 36px; user-select: none; border: 0px; padding: 0px; margin: 0px; max-width: none; opacity: 1;"></div></div><div style="position: absolute; left: 0px; top: 0px; z-index: 0;"><div style="position: absolute; z-index: 1; transform: matrix(1, 0, 0, 1, -6, -203);"><div style="position: absolute; left: 0px; top: 256px; width: 256px; height: 256px;"><div style="position: absolute; left: 0px; top: 0px; z-index: 0;"><img draggable="false" alt="" src="http://khm1.googleapis.com/kh?v=802&amp;hl=en-GB&amp;x=1&amp;y=5&amp;z=3" style="width: 256px; height: 256px; user-select: none; border: 0px; padding: 0px; margin: 0px; max-width: none;"></div><div style="position: absolute; left: 0px; top: 0px; z-index: 1;"><img draggable="false" alt="" src="http://maps.googleapis.com/maps/vt?pb=!1m5!1m4!1i3!2i1!3i5!4i256!2m3!1e0!2sm!3i426127042!3m12!2sen-GB!3sUS!5e18!12m4!1e68!2m2!1sset!2sRoadmapSatellite!12m3!1e37!2m1!1ssmartmaps!4e0!23i1301875&amp;token=69428" style="width: 256px; height: 256px; user-select: none; border: 0px; padding: 0px; margin: 0px; max-width: none;"></div></div><div style="position: absolute; left: -256px; top: 256px; width: 256px; height: 256px;"><div style="position: absolute; left: 0px; top: 0px; z-index: 0;"><img draggable="false" alt="" src="http://khm0.googleapis.com/kh?v=802&amp;hl=en-GB&amp;x=0&amp;y=5&amp;z=3" style="width: 256px; height: 256px; user-select: none; border: 0px; padding: 0px; margin: 0px; max-width: none;"></div><div style="position: absolute; left: 0px; top: 0px; z-index: 1;"><img draggable="false" alt="" src="http://maps.googleapis.com/maps/vt?pb=!1m5!1m4!1i3!2i0!3i5!4i256!2m3!1e0!2sm!3i426128060!3m12!2sen-GB!3sUS!5e18!12m4!1e68!2m2!1sset!2sRoadmapSatellite!12m3!1e37!2m1!1ssmartmaps!4e0!23i1301875&amp;token=12326" style="width: 256px; height: 256px; user-select: none; border: 0px; padding: 0px; margin: 0px; max-width: none;"></div></div><div style="position: absolute; left: -256px; top: 0px; width: 256px; height: 256px;"><div style="position: absolute; left: 0px; top: 0px; z-index: 0;"><img draggable="false" alt="" src="http://khm0.googleapis.com/kh?v=802&amp;hl=en-GB&amp;x=0&amp;y=4&amp;z=3" style="width: 256px; height: 256px; user-select: none; border: 0px; padding: 0px; margin: 0px; max-width: none;"></div><div style="position: absolute; left: 0px; top: 0px; z-index: 1;"><img draggable="false" alt="" src="http://maps.googleapis.com/maps/vt?pb=!1m5!1m4!1i3!2i0!3i4!4i256!2m3!1e0!2sm!3i426128060!3m12!2sen-GB!3sUS!5e18!12m4!1e68!2m2!1sset!2sRoadmapSatellite!12m3!1e37!2m1!1ssmartmaps!4e0!23i1301875&amp;token=94792" style="width: 256px; height: 256px; user-select: none; border: 0px; padding: 0px; margin: 0px; max-width: none;"></div></div><div style="position: absolute; left: 0px; top: 0px; width: 256px; height: 256px;"><div style="position: absolute; left: 0px; top: 0px; z-index: 0;"><img draggable="false" alt="" src="http://khm1.googleapis.com/kh?v=802&amp;hl=en-GB&amp;x=1&amp;y=4&amp;z=3" style="width: 256px; height: 256px; user-select: none; border: 0px; padding: 0px; margin: 0px; max-width: none;"></div><div style="position: absolute; left: 0px; top: 0px; z-index: 1;"><img draggable="false" alt="" src="http://maps.googleapis.com/maps/vt?pb=!1m5!1m4!1i3!2i1!3i4!4i256!2m3!1e0!2sm!3i426127880!3m12!2sen-GB!3sUS!5e18!12m4!1e68!2m2!1sset!2sRoadmapSatellite!12m3!1e37!2m1!1ssmartmaps!4e0!23i1301875&amp;token=85450" style="width: 256px; height: 256px; user-select: none; border: 0px; padding: 0px; margin: 0px; max-width: none;"></div></div><div style="position: absolute; left: 256px; top: 0px; width: 256px; height: 256px;"><div style="position: absolute; left: 0px; top: 0px; z-index: 0;"><img draggable="false" alt="" src="http://khm0.googleapis.com/kh?v=802&amp;hl=en-GB&amp;x=2&amp;y=4&amp;z=3" style="width: 256px; height: 256px; user-select: none; border: 0px; padding: 0px; margin: 0px; max-width: none;"></div><div style="position: absolute; left: 0px; top: 0px; z-index: 1;"><img draggable="false" alt="" src="http://maps.googleapis.com/maps/vt?pb=!1m5!1m4!1i3!2i2!3i4!4i256!2m3!1e0!2sm!3i426128060!3m12!2sen-GB!3sUS!5e18!12m4!1e68!2m2!1sset!2sRoadmapSatellite!12m3!1e37!2m1!1ssmartmaps!4e0!23i1301875&amp;token=79606" style="width: 256px; height: 256px; user-select: none; border: 0px; padding: 0px; margin: 0px; max-width: none;"></div></div><div style="position: absolute; left: 256px; top: 256px; width: 256px; height: 256px;"><div style="position: absolute; left: 0px; top: 0px; z-index: 0;"><img draggable="false" alt="" src="http://khm0.googleapis.com/kh?v=802&amp;hl=en-GB&amp;x=2&amp;y=5&amp;z=3" style="width: 256px; height: 256px; user-select: none; border: 0px; padding: 0px; margin: 0px; max-width: none;"></div><div style="position: absolute; left: 0px; top: 0px; z-index: 1;"><img draggable="false" alt="" src="http://maps.googleapis.com/maps/vt?pb=!1m5!1m4!1i3!2i2!3i5!4i256!2m3!1e0!2sm!3i426127556!3m12!2sen-GB!3sUS!5e18!12m4!1e68!2m2!1sset!2sRoadmapSatellite!12m3!1e37!2m1!1ssmartmaps!4e0!23i1301875&amp;token=26867" style="width: 256px; height: 256px; user-select: none; border: 0px; padding: 0px; margin: 0px; max-width: none;"></div></div><div style="position: absolute; left: 256px; top: 512px; width: 256px; height: 256px;"><div style="position: absolute; left: 0px; top: 0px; z-index: 0;"><img draggable="false" alt="" src="http://khm0.googleapis.com/kh?v=802&amp;hl=en-GB&amp;x=2&amp;y=6&amp;z=3" style="width: 256px; height: 256px; user-select: none; border: 0px; padding: 0px; margin: 0px; max-width: none;"></div><div style="position: absolute; left: 0px; top: 0px; z-index: 1;"><img draggable="false" alt="" src="http://maps.googleapis.com/maps/vt?pb=!1m5!1m4!1i3!2i2!3i6!4i256!2m3!1e0!2sm!3i426125996!3m12!2sen-GB!3sUS!5e18!12m4!1e68!2m2!1sset!2sRoadmapSatellite!12m3!1e37!2m1!1ssmartmaps!4e0!23i1301875&amp;token=101109" style="width: 256px; height: 256px; user-select: none; border: 0px; padding: 0px; margin: 0px; max-width: none;"></div></div><div style="position: absolute; left: 0px; top: 512px; width: 256px; height: 256px;"><div style="position: absolute; left: 0px; top: 0px; z-index: 0;"><img draggable="false" alt="" src="http://khm1.googleapis.com/kh?v=802&amp;hl=en-GB&amp;x=1&amp;y=6&amp;z=3" style="width: 256px; height: 256px; user-select: none; border: 0px; padding: 0px; margin: 0px; max-width: none;"></div><div style="position: absolute; left: 0px; top: 0px; z-index: 1;"><img draggable="false" alt="" src="http://maps.googleapis.com/maps/vt?pb=!1m5!1m4!1i3!2i1!3i6!4i256!2m3!1e0!2sm!3i426127042!3m12!2sen-GB!3sUS!5e18!12m4!1e68!2m2!1sset!2sRoadmapSatellite!12m3!1e37!2m1!1ssmartmaps!4e0!23i1301875&amp;token=118033" style="width: 256px; height: 256px; user-select: none; border: 0px; padding: 0px; margin: 0px; max-width: none;"></div></div><div style="position: absolute; left: -256px; top: 512px; width: 256px; height: 256px;"><div style="position: absolute; left: 0px; top: 0px; z-index: 0;"><img draggable="false" alt="" src="http://khm0.googleapis.com/kh?v=802&amp;hl=en-GB&amp;x=0&amp;y=6&amp;z=3" style="width: 256px; height: 256px; user-select: none; border: 0px; padding: 0px; margin: 0px; max-width: none;"></div><div style="position: absolute; left: 0px; top: 0px; z-index: 1;"><img draggable="false" alt="" src="http://maps.googleapis.com/maps/vt?pb=!1m5!1m4!1i3!2i0!3i6!4i256!2m3!1e0!2sm!3i426128060!3m12!2sen-GB!3sUS!5e18!12m4!1e68!2m2!1sset!2sRoadmapSatellite!12m3!1e37!2m1!1ssmartmaps!4e0!23i1301875&amp;token=60931" style="width: 256px; height: 256px; user-select: none; border: 0px; padding: 0px; margin: 0px; max-width: none;"></div></div><div style="position: absolute; left: -256px; top: -256px; width: 256px; height: 256px;"><div style="position: absolute; left: 0px; top: 0px; z-index: 0;"><img draggable="false" alt="" src="http://khm0.googleapis.com/kh?v=802&amp;hl=en-GB&amp;x=0&amp;y=3&amp;z=3" style="width: 256px; height: 256px; user-select: none; border: 0px; padding: 0px; margin: 0px; max-width: none;"></div><div style="position: absolute; left: 0px; top: 0px; z-index: 1;"><img draggable="false" alt="" src="http://maps.googleapis.com/maps/vt?pb=!1m5!1m4!1i3!2i0!3i3!4i256!2m3!1e0!2sm!3i426128012!3m12!2sen-GB!3sUS!5e18!12m4!1e68!2m2!1sset!2sRoadmapSatellite!12m3!1e37!2m1!1ssmartmaps!4e0!23i1301875&amp;token=58862" style="width: 256px; height: 256px; user-select: none; border: 0px; padding: 0px; margin: 0px; max-width: none;"></div></div><div style="position: absolute; left: 0px; top: -256px; width: 256px; height: 256px;"><div style="position: absolute; left: 0px; top: 0px; z-index: 0;"><img draggable="false" alt="" src="http://khm1.googleapis.com/kh?v=802&amp;hl=en-GB&amp;x=1&amp;y=3&amp;z=3" style="width: 256px; height: 256px; user-select: none; border: 0px; padding: 0px; margin: 0px; max-width: none;"></div><div style="position: absolute; left: 0px; top: 0px; z-index: 1;"><img draggable="false" alt="" src="http://maps.googleapis.com/maps/vt?pb=!1m5!1m4!1i3!2i1!3i3!4i256!2m3!1e0!2sm!3i426128012!3m12!2sen-GB!3sUS!5e18!12m4!1e68!2m2!1sset!2sRoadmapSatellite!12m3!1e37!2m1!1ssmartmaps!4e0!23i1301875&amp;token=51269" style="width: 256px; height: 256px; user-select: none; border: 0px; padding: 0px; margin: 0px; max-width: none;"></div></div><div style="position: absolute; left: 256px; top: -256px; width: 256px; height: 256px;"><div style="position: absolute; left: 0px; top: 0px; z-index: 0;"><img draggable="false" alt="" src="http://khm0.googleapis.com/kh?v=802&amp;hl=en-GB&amp;x=2&amp;y=3&amp;z=3" style="width: 256px; height: 256px; user-select: none; border: 0px; padding: 0px; margin: 0px; max-width: none;"></div><div style="position: absolute; left: 0px; top: 0px; z-index: 1;"><img draggable="false" alt="" src="http://maps.googleapis.com/maps/vt?pb=!1m5!1m4!1i3!2i2!3i3!4i256!2m3!1e0!2sm!3i426128060!3m12!2sen-GB!3sUS!5e18!12m4!1e68!2m2!1sset!2sRoadmapSatellite!12m3!1e37!2m1!1ssmartmaps!4e0!23i1301875&amp;token=31001" style="width: 256px; height: 256px; user-select: none; border: 0px; padding: 0px; margin: 0px; max-width: none;"></div></div></div></div></div><div class="gm-style-pbc" style="z-index: 2; position: absolute; height: 100%; width: 100%; padding: 0px; border-width: 0px; margin: 0px; left: 0px; top: 0px; opacity: 0; transition-duration: 0.8s;"><p class="gm-style-pbt">Use ctrl + scroll to zoom the map</p></div><div style="z-index: 3; position: absolute; height: 100%; width: 100%; padding: 0px; border-width: 0px; margin: 0px; left: 0px; top: 0px; touch-action: pan-x pan-y;"><div style="z-index: 1; position: absolute; height: 100%; width: 100%; padding: 0px; border-width: 0px; margin: 0px; left: 0px; top: 0px;"></div><div style="z-index: 4; position: absolute; left: 50%; top: 50%; transform: translate(0px, 0px);"><div style="position: absolute; left: 0px; top: 0px; z-index: 104; width: 100%;"></div><div style="position: absolute; left: 0px; top: 0px; z-index: 105; width: 100%;"></div><div style="position: absolute; left: 0px; top: 0px; z-index: 106; width: 100%;"><div class="gmnoprint" title="" style="width: 36px; height: 36px; overflow: hidden; position: absolute; opacity: 0.01; cursor: pointer; touch-action: none; left: 260px; top: -428px; z-index: -392;"><img alt="" src="images/marker-green.png" draggable="false" style="position: absolute; left: 0px; top: 0px; width: 36px; height: 36px; user-select: none; border: 0px; padding: 0px; margin: 0px; max-width: none; opacity: 1;"></div><div class="gmnoprint" title="" style="width: 36px; height: 36px; overflow: hidden; position: absolute; opacity: 0.01; cursor: pointer; touch-action: none; left: 744px; top: -239px; z-index: -203;"><img alt="" src="images/marker-green.png" draggable="false" style="position: absolute; left: 0px; top: 0px; width: 36px; height: 36px; user-select: none; border: 0px; padding: 0px; margin: 0px; max-width: none; opacity: 1;"></div><div class="gmnoprint" title="" style="width: 36px; height: 36px; overflow: hidden; position: absolute; opacity: 0.01; cursor: pointer; touch-action: none; left: 190px; top: -455px; z-index: -419;"><img alt="" src="images/marker-green.png" draggable="false" style="position: absolute; left: 0px; top: 0px; width: 36px; height: 36px; user-select: none; border: 0px; padding: 0px; margin: 0px; max-width: none; opacity: 1;"></div></div><div style="position: absolute; left: 0px; top: 0px; z-index: 107; width: 100%;"></div></div></div></div><iframe frameborder="0" src="about:blank" style="z-index: -1; position: absolute; width: 100%; height: 100%; top: 0px; left: 0px; border: none;"></iframe><div style="margin-left: 5px; margin-right: 5px; z-index: 1000000; position: absolute; left: 0px; bottom: 0px;"><a target="_blank" rel="noopener" href="https://maps.google.com/maps?ll=-33.528638,-134.011304&amp;z=3&amp;t=h&amp;hl=en-GB&amp;gl=US&amp;mapclient=apiv3" title="Click to see this area on Google Maps" style="position: static; overflow: visible; float: none; display: inline;"><div style="width: 66px; height: 26px; cursor: pointer;"><img alt="" src="http://maps.gstatic.com/mapfiles/api-3/images/google_white5.png" draggable="false" style="position: absolute; left: 0px; top: 0px; width: 66px; height: 26px; user-select: none; border: 0px; padding: 0px; margin: 0px;"></div></a></div><div style="background-color: white; padding: 15px 21px; border: 1px solid rgb(171, 171, 171); font-family: Roboto, Arial, sans-serif; color: rgb(34, 34, 34); box-shadow: rgba(0, 0, 0, 0.2) 0px 4px 16px; z-index: 10000002; display: none; width: 256px; height: 148px; position: absolute; left: 101px; top: 230px;"><div style="padding: 0px 0px 10px; font-size: 16px;">Map Data</div><div style="font-size: 13px;">Map data ©2018 INEGI  Imagery ©2018 NASA, TerraMetrics</div><div style="width: 13px; height: 13px; overflow: hidden; position: absolute; opacity: 0.7; right: 12px; top: 12px; z-index: 10000; cursor: pointer;"><img alt="" src="http://maps.gstatic.com/mapfiles/api-3/images/mapcnt6.png" draggable="false" style="position: absolute; left: -2px; top: -336px; width: 59px; height: 492px; user-select: none; border: 0px; padding: 0px; margin: 0px; max-width: none;"></div></div><div class="gmnoprint" style="z-index: 1000001; position: absolute; right: 72px; bottom: 0px; width: 275px;"><div draggable="false" class="gm-style-cc" style="user-select: none; height: 14px; line-height: 14px;"><div style="opacity: 0.7; width: 100%; height: 100%; position: absolute;"><div style="width: 1px;"></div><div style="background-color: rgb(245, 245, 245); width: auto; height: 100%; margin-left: 1px;"></div></div><div style="position: relative; padding-right: 6px; padding-left: 6px; font-family: Roboto, Arial, sans-serif; font-size: 10px; color: rgb(68, 68, 68); white-space: nowrap; direction: ltr; text-align: right; vertical-align: middle; display: inline-block;"><a style="text-decoration: none; cursor: pointer; display: none;">Map Data</a><span>Map data ©2018 INEGI  Imagery ©2018 NASA, TerraMetrics</span></div></div></div><div class="gmnoscreen" style="position: absolute; right: 0px; bottom: 0px;"><div style="font-family: Roboto, Arial, sans-serif; font-size: 11px; color: rgb(68, 68, 68); direction: ltr; text-align: right; background-color: rgb(245, 245, 245);">Map data ©2018 INEGI  Imagery ©2018 NASA, TerraMetrics</div></div><div class="gmnoprint gm-style-cc" draggable="false" style="z-index: 1000001; user-select: none; height: 14px; line-height: 14px; position: absolute; right: 0px; bottom: 0px;"><div style="opacity: 0.7; width: 100%; height: 100%; position: absolute;"><div style="width: 1px;"></div><div style="background-color: rgb(245, 245, 245); width: auto; height: 100%; margin-left: 1px;"></div></div><div style="position: relative; padding-right: 6px; padding-left: 6px; font-family: Roboto, Arial, sans-serif; font-size: 10px; color: rgb(68, 68, 68); white-space: nowrap; direction: ltr; text-align: right; vertical-align: middle; display: inline-block;"><a href="https://www.google.com/intl/en-GB_US/help/terms_maps.html" target="_blank" rel="noopener" style="text-decoration: none; cursor: pointer; color: rgb(68, 68, 68);">Terms of Use</a></div></div><button draggable="false" title="Toggle fullscreen view" aria-label="Toggle fullscreen view" type="button" style="background: none rgb(255, 255, 255); border: 0px; margin: 10px 14px; padding: 0px; position: absolute; cursor: pointer; user-select: none; width: 25px; height: 25px; overflow: hidden; display: none; top: 0px; right: 0px;"><img alt="" src="http://maps.gstatic.com/mapfiles/api-3/images/sv9.png" draggable="false" class="gm-fullscreen-control" style="position: absolute; left: -52px; top: -86px; width: 164px; height: 175px; user-select: none; border: 0px; padding: 0px; margin: 0px;"></button><div draggable="false" class="gm-style-cc" style="user-select: none; height: 14px; line-height: 14px; display: none; position: absolute; right: 0px; bottom: 0px;"><div style="opacity: 0.7; width: 100%; height: 100%; position: absolute;"><div style="width: 1px;"></div><div style="background-color: rgb(245, 245, 245); width: auto; height: 100%; margin-left: 1px;"></div></div><div style="position: relative; padding-right: 6px; padding-left: 6px; font-family: Roboto, Arial, sans-serif; font-size: 10px; color: rgb(68, 68, 68); white-space: nowrap; direction: ltr; text-align: right; vertical-align: middle; display: inline-block;"><a target="_blank" rel="noopener" title="Report errors in the road map or imagery to Google" href="https://www.google.com/maps/@-33.5286385,-134.0113044,3z/data=!3m1!1e3!10m1!1e1!12b1?source=apiv3&amp;rapsrc=apiv3" style="font-family: Roboto, Arial, sans-serif; font-size: 10px; color: rgb(68, 68, 68); text-decoration: none; position: relative;">Report a map error</a></div></div><div class="gmnoprint gm-bundled-control gm-bundled-control-on-bottom" draggable="false" controlwidth="28" controlheight="55" style="margin: 10px; user-select: none; position: absolute; bottom: 69px; right: 28px;"><div class="gmnoprint" controlwidth="28" controlheight="55" style="position: absolute; left: 0px; top: 0px;"><div draggable="false" style="user-select: none; box-shadow: rgba(0, 0, 0, 0.3) 0px 1px 4px -1px; border-radius: 2px; cursor: pointer; background-color: rgb(255, 255, 255); width: 28px; height: 55px;"><button draggable="false" title="Zoom in" aria-label="Zoom in" type="button" style="background: none; display: block; border: 0px; margin: 0px; padding: 0px; position: relative; cursor: pointer; user-select: none; width: 28px; height: 27px; top: 0px; left: 0px;"><div style="overflow: hidden; position: absolute; width: 15px; height: 15px; left: 7px; top: 6px;"><img alt="" src="http://maps.gstatic.com/mapfiles/api-3/images/tmapctrl.png" draggable="false" style="position: absolute; left: 0px; top: 0px; user-select: none; border: 0px; padding: 0px; margin: 0px; max-width: none; width: 120px; height: 54px;"></div></button><div style="position: relative; overflow: hidden; width: 67%; height: 1px; left: 16%; background-color: rgb(230, 230, 230); top: 0px;"></div><button draggable="false" title="Zoom out" aria-label="Zoom out" type="button" style="background: none; display: block; border: 0px; margin: 0px; padding: 0px; position: relative; cursor: pointer; user-select: none; width: 28px; height: 27px; top: 0px; left: 0px;"><div style="overflow: hidden; position: absolute; width: 15px; height: 15px; left: 7px; top: 6px;"><img alt="" src="http://maps.gstatic.com/mapfiles/api-3/images/tmapctrl.png" draggable="false" style="position: absolute; left: 0px; top: -15px; user-select: none; border: 0px; padding: 0px; margin: 0px; max-width: none; width: 120px; height: 54px;"></div></button></div></div></div><div class="gmnoprint" style="margin: 10px; z-index: 0; position: absolute; cursor: pointer; left: 0px; top: 0px;"><div class="gm-style-mtc" style="float: left; position: relative;"><div role="button" tabindex="0" title="Show street map" aria-label="Show street map" aria-pressed="false" draggable="false" style="direction: ltr; overflow: hidden; text-align: center; position: relative; color: rgb(86, 86, 86); font-family: Roboto, Arial, sans-serif; user-select: none; font-size: 11px; background-color: rgb(255, 255, 255); padding: 8px; border-bottom-left-radius: 2px; border-top-left-radius: 2px; -webkit-background-clip: padding-box; background-clip: padding-box; box-shadow: rgba(0, 0, 0, 0.3) 0px 1px 4px -1px; min-width: 21px;">Map</div><div style="background-color: white; z-index: -1; padding: 2px; border-bottom-left-radius: 2px; border-bottom-right-radius: 2px; box-shadow: rgba(0, 0, 0, 0.3) 0px 1px 4px -1px; position: absolute; left: 0px; top: 29px; text-align: left; display: none;"><div draggable="false" title="Show street map with terrain" style="color: rgb(0, 0, 0); font-family: Roboto, Arial, sans-serif; user-select: none; font-size: 11px; background-color: rgb(255, 255, 255); padding: 6px 8px 6px 6px; direction: ltr; text-align: left; white-space: nowrap;"><span role="checkbox" style="box-sizing: border-box; position: relative; line-height: 0; font-size: 0px; margin: 0px 5px 0px 0px; display: inline-block; background-color: rgb(255, 255, 255); border: 1px solid rgb(198, 198, 198); border-radius: 1px; width: 13px; height: 13px; vertical-align: middle;"><div style="position: absolute; left: 1px; top: -2px; width: 13px; height: 11px; overflow: hidden;"><img alt="" src="http://maps.gstatic.com/mapfiles/mv/imgs8.png" draggable="false" style="position: absolute; left: -52px; top: -44px; user-select: none; border: 0px; padding: 0px; margin: 0px; max-width: none; width: 68px; height: 67px;"></div></span><label style="vertical-align: middle; cursor: pointer;">Terrain</label></div></div></div><div class="gm-style-mtc" style="float: left; position: relative; z-index: 0;"><div role="button" tabindex="0" title="Show satellite imagery" aria-label="Show satellite imagery" aria-pressed="true" draggable="false" style="direction: ltr; overflow: hidden; text-align: center; position: relative; color: rgb(0, 0, 0); font-family: Roboto, Arial, sans-serif; user-select: none; font-size: 11px; background-color: rgb(255, 255, 255); padding: 8px; border-bottom-right-radius: 2px; border-top-right-radius: 2px; -webkit-background-clip: padding-box; background-clip: padding-box; box-shadow: rgba(0, 0, 0, 0.3) 0px 1px 4px -1px; min-width: 39px; border-left: 0px; font-weight: 500;">Satellite</div><div style="background-color: white; z-index: -1; padding: 2px; border-bottom-left-radius: 2px; border-bottom-right-radius: 2px; box-shadow: rgba(0, 0, 0, 0.3) 0px 1px 4px -1px; position: absolute; right: 0px; top: 29px; text-align: left; display: none;"><div draggable="false" title="Show imagery with street names" style="color: rgb(0, 0, 0); font-family: Roboto, Arial, sans-serif; user-select: none; font-size: 11px; background-color: rgb(255, 255, 255); padding: 6px 8px 6px 6px; direction: ltr; text-align: left; white-space: nowrap;"><span role="checkbox" style="box-sizing: border-box; position: relative; line-height: 0; font-size: 0px; margin: 0px 5px 0px 0px; display: inline-block; background-color: rgb(255, 255, 255); border: 1px solid rgb(198, 198, 198); border-radius: 1px; width: 13px; height: 13px; vertical-align: middle;"><div style="position: absolute; left: 1px; top: -2px; width: 13px; height: 11px; overflow: hidden;"><img alt="" src="http://maps.gstatic.com/mapfiles/mv/imgs8.png" draggable="false" style="position: absolute; left: -52px; top: -44px; user-select: none; border: 0px; padding: 0px; margin: 0px; max-width: none; width: 68px; height: 67px;"></div></span><label style="vertical-align: middle; cursor: pointer;">Labels</label></div></div></div></div></div></div></div>
            </div>-->
   </div>
   <div class="col-sm-7 house-images-row"> 
      <div class="col-sm-12 properties-for-sale-heading">
         <img src="../../img/frontend/home_icon.png" class="img-responsive">
         <h2>Properties For sale</h2>
         <h4>Search your House</h4>
      </div>
      <div class="col-sm-12 nested-divs">
         <div class="col-sm-6 left-img">
            <img src="../../img/frontend/house-1.jpg" class="img-responsive">
            <div class="col-sm-12 img-bottom-div">
               <div class="col-sm-3 nested-all-divs bg-green">
                  <p><i class="fa fa-square color-black" aria-hidden="true"></i>500 sqft</p>
               </div>
               <div class="col-sm-3 nested-all-divs bg-black">
                  <p><i class="fa fa-bed color-green" aria-hidden="true"></i>2 Bed</p>
               </div>
               <div class="col-sm-3 nested-all-divs bg-green">
                  <p><i class="fa fa-bath color-black" aria-hidden="true"></i>2 Bath</p>
               </div>
               <div class="col-sm-3 nested-all-divs bg-black">
                  <p><i class="fa fa-usd color-green" aria-hidden="true"></i>1,000,000</p>
               </div>
            </div>
         </div>
         <div class="col-sm-6 right-img">
            <img src="../../img/frontend/house-2.jpg" class="img-responsive">
            <div class="col-sm-12 img-bottom-div">
               <div class="col-sm-3 nested-all-divs bg-green">
                  <p><i class="fa fa-square color-black" aria-hidden="true"></i>500 sqft</p>
               </div>
               <div class="col-sm-3 nested-all-divs bg-black">
                  <p><i class="fa fa-bed color-green" aria-hidden="true"></i>2 Bed</p>
               </div>
               <div class="col-sm-3 nested-all-divs bg-green">
                  <p><i class="fa fa-bath color-black" aria-hidden="true"></i>2 Bath</p>
               </div>
               <div class="col-sm-3 nested-all-divs bg-black">
                  <p><i class="fa fa-usd color-green" aria-hidden="true"></i>1,000,000</p>
               </div>
            </div>
         </div>
      </div>
      <div class="col-sm-12 nested-divs">
         <div class="col-sm-6 left-img">
            <img src="../../img/frontend/home.png" class="img-responsive">
            <div class="col-sm-12 img-bottom-div">
               <div class="col-sm-3 nested-all-divs bg-green">
                  <p><i class="fa fa-square color-black" aria-hidden="true"></i>500 sqft</p>
               </div>
               <div class="col-sm-3 nested-all-divs bg-black">
                  <p><i class="fa fa-bed color-green" aria-hidden="true"></i>2 Bed</p>
               </div>
               <div class="col-sm-3 nested-all-divs bg-green">
                  <p><i class="fa fa-bath color-black" aria-hidden="true"></i>2 Bath</p>
               </div>
               <div class="col-sm-3 nested-all-divs bg-black">
                  <p><i class="fa fa-usd color-green" aria-hidden="true"></i>1,000,000</p>
               </div>
            </div>
         </div>
         <div class="col-sm-6 right-img">
            <img src="../../img/frontend/house-4.jpg" class="img-responsive">
            <div class="col-sm-12 img-bottom-div">
               <div class="col-sm-3 nested-all-divs bg-green">
                  <p><i class="fa fa-square color-black" aria-hidden="true"></i>500 sqft</p>
               </div>
               <div class="col-sm-3 nested-all-divs bg-black">
                  <p><i class="fa fa-bed color-green" aria-hidden="true"></i>2 Bed</p>
               </div>
               <div class="col-sm-3 nested-all-divs bg-green">
                  <p><i class="fa fa-bath color-black" aria-hidden="true"></i>2 Bath</p>
               </div>
               <div class="col-sm-3 nested-all-divs bg-black">
                  <p><i class="fa fa-usd color-green" aria-hidden="true"></i>1,000,000</p>
               </div>
            </div>
         </div>
      </div>
      <div class="col-sm-12 nested-divs">
         <div class="col-sm-6 left-img">
            <img src="../../img/frontend/house-5.jpg" class="img-responsive">
            <div class="col-sm-12 img-bottom-div">
               <div class="col-sm-3 nested-all-divs bg-green">
                  <p><i class="fa fa-square color-black" aria-hidden="true"></i>500 sqft</p>
               </div>
               <div class="col-sm-3 nested-all-divs bg-black">
                  <p><i class="fa fa-bed color-green" aria-hidden="true"></i>2 Bed</p>
               </div>
               <div class="col-sm-3 nested-all-divs bg-green">
                  <p><i class="fa fa-bath color-black" aria-hidden="true"></i>2 Bath</p>
               </div>
               <div class="col-sm-3 nested-all-divs bg-black">
                  <p><i class="fa fa-usd color-green" aria-hidden="true"></i>1,000,000</p>
               </div>
            </div>
         </div>
         <div class="col-sm-6 right-img">
            <img src="../../img/frontend/house-6.jpg" class="img-responsive">
            <div class="col-sm-12 img-bottom-div">
               <div class="col-sm-3 nested-all-divs bg-green">
                  <p><i class="fa fa-square color-black" aria-hidden="true"></i>500 sqft</p>
               </div>
               <div class="col-sm-3 nested-all-divs bg-black">
                  <p><i class="fa fa-bed color-green" aria-hidden="true"></i>2 Bed</p>
               </div>
               <div class="col-sm-3 nested-all-divs bg-green">
                  <p><i class="fa fa-bath color-black" aria-hidden="true"></i>2 Bath</p>
               </div>
               <div class="col-sm-3 nested-all-divs bg-black">
                  <p><i class="fa fa-usd color-green" aria-hidden="true"></i>1,000,000</p>
               </div>
            </div>
         </div>
      </div>
   </div>
</div> 




@endsection

@section('after-scripts')

<script>
   $(function () {


   });


</script>
@endsection
