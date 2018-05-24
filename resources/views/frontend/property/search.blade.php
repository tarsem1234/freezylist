@extends ('frontend.layouts.app')

@section ('title', ('Sales'))

@section('content')
<div class="container-fluid">
    <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
        <h4 style="padding-top: 50px;">Property Search</h4>
        {{ Form::open(['route' => 'frontend.searchedProperty', 'class' => 'form-horizontal']) }}
            <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 formItem">
                <div class="formField">
                    <label>Property For</label>
                    <select class="form-control" name="type" id="type">
                        <option value="Sale">Sale</option>
                        <option value="Rent">Rent</option>

                    </select>
                </div>
            </div>
            <div class="col-xs-6 col-sm-4 col-md-3 col-lg-6 formItem">

                <div class="formField input_container">
                    <label>Address/city/zip</label>
                    <input type="text" class="form-control" name="zip" autocomplete="off" placeholder="Address or City or Zip Code" style="border-radius: 5px;" value="" onkeyup="autocomplet()" id="country_id">
                    <input type="hidden" class="form-control" name="zipp" id="country_idd">
                    <ul id="country_list_id"></ul>
                </div>
            </div>
            <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 formItem">
                <div class="formField">
                    <label>Miles of zip</label>
                    <select class="form-control" name="radius" id="radius">
                        <option value="">Select Radius</option>
                        <option value="10">10 Miles</option>
                        <option value="25">25 Miles</option>
                        <option value="50">50 Miles</option>
                        <option value="100">100 Miles</option>

                    </select>
                </div>
            </div>


            <div class="" id="adv" style="">
                <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 formItem">
                    <div class="formField form-group">
                        <label>Bedroom</label>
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
                <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 formItem">
                    <div class="formField form-group">
                        <label>Bathroom</label>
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
                <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 formItem">
                    <div class="form-content">
                        <label>Property Type</label>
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
                <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 formItem">
                    <div class="form-content">
                        <label>Plot Size</label>

                        <select id="plotsize" name="plotsize" class="form-control">
                            <option value="">Select Plot Size &gt;</option>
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
                <div class="col-xs-12 col-sm-6 col-md-12 col-lg-12 formItem">
                    <div class="form-content">
                        <label>School District</label>
                        <input type="text" class="form-control" name="schoolDistrict" value="5" placeholder="School District" onkeyup="autocomplet_school()" id="school_id" style="border-radius: 5px;">
                        <ul id="school_list_id" style="list-style:none;">
                        </ul>
                    </div>
                </div>
                <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 formItem">
                    <div class="formField form-group">
                        <label>Min Price</label>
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

                <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 formItem">
                    <div class="formField form-group">
                        <label>Max Price</label>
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

                <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 formItem">

                    <div class="form-content">
                        <label>Built Year From</label>
                        <input type="text" class="form-control" name="builtYear" value="" placeholder="built year from" style="border-radius: 5px;">
                    </div>
                </div>
                <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 formItem">
                    <div class="formField form-group">
                        <label>Results per page</label>
                        <select class="form-control" name="limit" id="limit">
                            <option value="">Results per page</option>
                            <option value="10">10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                    </div>
                </div>

                <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 formItem">
                    <div class="form-content">
                        <label>Built Year to</label>
                        <input type="text" class="form-control" name="builtmax" value="" placeholder="built year to" style="border-radius: 5px;">
                    </div>
                </div>

                <div class="col-lg-12 col-md-12"></div>
                <div id="rentadv">
                    <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 formItem">
                        <div class="formField">
                            <label>Pets Welcome ? </label>
                            <select class="form-control" name="pets" id="pets">
                                <option selected="selected" value="">Pets Welcome</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 formItem">
                        <div class="formField">
                            <label>Lease Terms</label>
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

            </div>


            <div class="col-xs-12 col-sm-12 col-md-12  col-lg-12 btn-group">
                <button type="submit" class="btn btn-primary" style="margin-bottom: 10px;">Search</button>
            </div>
         {{ Form::close() }}

    </div>
</div>
@endsection

@section('after-scripts')

<script>
    $(function () {


    });


</script>
@endsection
