@extends ('frontend.layouts.app')

@section ('title', ('Vacation'))

@section('content')
<div class="container-fluid">
    <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
        <h4 style="padding-top: 50px;">Property Search</h4>
        {{ Form::open(['route' => 'frontend.vacaionSearching', 'class' => 'form-horizontal']) }}
        <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6 formItem">
            <div class="formField">
                <label>Catgeory</label>
                <select class="form-control" name="category" id="cate">
                    <option value="All" selected="selected">All </option>
                    <option value="Timeshare">Timeshare</option>
                    <option value="Owner Property">Owner Property</option>
                </select>
            </div>
        </div>
        <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6 formItem">
            <div class="formField">
                <label>Region</label>
                <select class="form-control" name="region" id="region">
                    <option value="">Region</option>
                    <option id="Africa" value="1">Africa</option>;
                    <option id="Antarctica" value="2">Antarctica</option>;
                    <option id="Asia " value="3">Asia </option>;
                    <option id="Europe" value="4">Europe</option>;
                    <option id="North America" value="5">North America</option>;
                    <option id="Oceania" value="6">Oceania</option>;
                    <option id="South America" value="7">South America</option>;
                </select>
            </div>
        </div>
    </div>

    <div class="" id="adv" style="">
        <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6 formItem">
            <div class="formField">
                <label>Subregion : </label>
                <select  class="form-control" name="subregion" id="subregion">
                    <option value="">Select Subregion</option>
                </select>
                <input type="hidden" id="subregion_selected" value="">
            </div>
        </div>

        <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6 formItem">
            <div class="formField">
                <label>Country</label>
                <select class="form-control" name="country" id="country" >
                    <option value="">Country</option>
                    <option id="Afghanistan" value="4">Afghanistan</option>;
                    <option id="Albania" value="7">Albania</option>;
                    <option id="Algeria" value="5">Algeria</option>;
                </select>
                <input type="hidden" id="country_selected" value="">
            </div>
        </div>


        <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6 formItem">
            <div class="formField">
                <label> US State : </label>
                <select class="form-control" name="state" id="state">
                    <option value="">Select State</option>
                    <option id="Alabama" value="1">Alabama</option>;
                    <option id="Alaska" value="2">Alaska</option>;
                    <option id="Arizona" value="3">Arizona</option>;
                    <option id="Arkansas" value="4">Arkansas</option>;
                    <option id="California" value="5">California</option>;
                </select>
            </div>
        </div>

        <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6 formItem">
            <div class="formField" id="ctydtxt">
                <label>City :</label>
                <select  class="form-control" name="city" id="city">
                    <option value="">Select City</option>
                </select>
                <input type="hidden" id="city_selected" value="">
            </div>
        </div>

        <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6 formItem">

            <div class="formField" id="ctydrop" style="">
                <label>US Cities :</label>
                <select  class="form-control" name="city" id="city1">
                    <option value="">Select City</option>
                </select>
                <input type="hidden" id="city1_selected" value="">

            </div>
            <div class="col-lg-4 col-md-4 col-sm-12col-xs-12">
                <div class="form-group sksk akak" id="zipdrpp" style="">
                    <label>Zip :</label>
                    <input type="text" class="form-control" id="zip" name="zip" >
                </div>
            </div>
        </div>

        <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6 formItem">
            <div class="formField">
                <label>Beds :</label>
                <select class="form-control" name="beds" id="beds">
                    <option value="" selected="selected">Beds</option>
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
        <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6 formItem">
            <div class="formField">
                <label>Baths :</label>
                <select class="form-control" name="baths" id="baths">
                    <option value="" selected="selected">Baths</option>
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

        <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6 formItem">
            <div class="formField">
                <label>Price :</label>
                <select name="pricefrom" class="form-control">
                    <option value="" selected="selected">Min Price</option>
                    <option value="10">$10</option>
                    <option value="100">$100</option>
                    <option value="500">$500</option>
                    <option value="1000">$1000</option>
                    <option value="1500">$1500</option>
                </select>
            </div>
        </div>

        <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6 formItem">
            <div class="formField">
                <label>Price :</label>
                <select name="priceto" class="form-control">
                    <option value="" selected="selected">Max Price</option>
                    <option value="10">$10</option>
                    <option value="100">$100</option>
                    <option value="500">$500</option>
                    <option value="1000">$1000</option>
                    <option value="1500">$1500</option>
                    <option value="2000">$2000</option>
                    <option value="2500">$2500</option>
                    <option value="3000">$3000</option>
                </select>
            </div>
        </div>
        <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6 formItem">
            <div class="form-content">
                <label>Booking :</label>
                <input type="text" class="form-control hasDatepicker" name="booking_date" id="datepicker" value="" placeholder="Booking Date" style="border-radius: 5px;">
            </div>
        </div>

        <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6 formItem">
            <div class="formField">
                <label>Lock-Out :</label>
                <select class="form-control" name="locks" id="locks">
                    <option selected="selected" value="">Lock-Out Units ?</option>
                    <option value="Yes">Yes</option>
                    <option value="No">No</option>

                </select>
            </div>
        </div>
        <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6 formItem">
            <div class="formField">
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
        <div id="rentadv" style="">
            <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6 formItem">
                <div class="formField">
                    <label>Willing to Exchange ? </label>
                    <select class="form-control" name="exchange_timeshare" id="exchang">
                        <option selected="selected" value="">Willing to Exchange ?</option>
                        <option value="Yes">Yes</option>
                        <option value="No">No</option>
                    </select>
                </div>
            </div>
            <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6 formItem">
                <div class="formField">
                    <label>For Sale: </label>
                    <select class="form-control" name="is_available_for_sale" id="sale">
                        <option selected="selected" value="">For Sale ?</option>
                        <option value="Yes">Yes</option>
                        <option value="No">No</option>
                    </select>
                </div>
            </div>
        </div>

    </div>

    <div class="col-xs-12 col-sm-12 col-md-12  col-lg-12 btn-group">
        <button type="submit" class="btn btn-primary" style="margin-bottom: 10px;">Search</button>
        <!--<button type="button" class="btn btn-warning" style="margin-bottom: 10px;" id="advshow">More Filters <i class="fa fa-plus-square"></i></button>-->
        <!--<button type="button" class="btn btn-info" style="margin-bottom: 10px;display: none;" id="advhide">Less Filters <i class="fa fa-minus-square"></i></button>-->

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
