@extends('frontend.layouts.app')

@section('title', app_name() . ' | Contact Us')

@section('content')
<div class="row">

    <div class="col-md-offset-1 col-md-10">

        <div id="">
            <div class="filter">
                <h1 class="osLight col-md-12" style="font-size:24px;">Add Property for Timeshare</h1>
                {{ Form::open(['route' => 'frontend.vacationStore', 'class' => 'form-horizontal','enctype'=>"multipart/form-data"]) }}
                {{ Form::hidden('property_type', config('constant.property_type.3')) }}
                    <div class="row">
                        <div class="col-lg-12 col-md-12">
                            <div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
                                <div class="formField form-group">
                                    <label>Property Name : </label>
                                    <input type="text" class="form-control" id="resort_name" data-msg-required="Please enter the property name" data-rule-required="true" data-rule-minlength="1" name="resort_name" aria-required="true">
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">

                                <h3 style="margin-left:15px; font-weight:normal; font-size:16px;">Property Type:</h3>
                            </div>

                        </div>


                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ">
                            <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                                <div class="formField form-group">
                                    <label>Region</label>
                                    <select class="form-control" data-msg-required="Please select the option" data-rule-required="true" name="region" id="region" aria-required="true">
                                        <option value="">Select Region</option>
                                        <option id="Asia " value="3">Asia </option>;
                                    </select>

                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                                <div class="formField form-group">
                                    <label>Subregion : </label>
                                    <select data-rule-required="true" class="form-control" name="subregion" id="subregion" aria-required="true">
                                        <option value="">Select Subregion</option>
                                        <option value="13">East Asia</option>
                                        <option value="14">Oceania</option>
                                        <option value="9">South &amp; South East Asia</option>
                                        <option value="2">West &amp; Central Asia</option>
                                    </select>

                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                                <div class="formField form-group">
                                    <label>Country : </label>
                                    <select data-rule-required="true" class="form-control" name="country" id="country" aria-required="true">
                                        <option value="">Select Country</option>
                                        <option value="43">China</option>
                                        <option value="94">Hong Kong</option>
                                        <option value="109">Japan</option>
                                        <option value="134">Macau</option>
                                        <option value="137">Mongolia</option>
                                        <option value="116">North Korea</option>
                                        <option value="118">South Korea</option>
                                        <option value="220">Taiwan</option></select>
                                    </select>

                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ">
                            <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                                <div class="formField form-group">
                                    <label> USA State : </label>
                                    <select class="form-control" data-rule-required="true" data-msg-required="Please select state" name="state" id="state" aria-required="true">
                                        <option value="">Select State</option>
                                        <option id="Alabama" value="1">Alabama</option>;
                                        <option id="Alaska" value="2">Alaska</option>;
                                        <option id="Arizona" value="3">Arizona</option>;
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-12col-xs-12">
                                <div class="form-group" id="ctytxt">
                                    <label>City :</label>
                                    <!--<input type="text" class="form-control" id="city" name="city" disabled="disabled">-->
                                    <select data-rule-required="true" class="form-control" name="city" id="city" aria-required="true">
                                        <option value="">Select City</option>
                                        <option value="Abangaritos">Abangaritos</option>
                                        <option value="Aguas">Aguas</option>
                                    </select>
                                </div>
                                <div class="form-group" id="ctydrop" style="display: none">
                                    <label>City :</label>
                                    <select data-rule-required="true" class="form-control" name="city" id="city1" aria-required="true">
                                        <option value="">Select City</option>
                                    </select>

                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-12col-xs-12">
                                <div class="form-group sksk akak" style="display:none;">
                                    <label>Zip :</label>
                                    <input type="text" data-rule-required="true" data-msg-required="Please enter zipcode" class="form-control" id="zip" name="zip" disabled="disabled" aria-required="true">
                                </div>
                            </div>
                        </div>


                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="col-lg-12 col-md-12">
                                <div class="form-group sksk akak" style="display:none;">
                                    <label>Address :</label>
                                    <textarea type="text" rows="4" class="form-control" id="address" data-msg-required="Please enter address" data-rule-required="true" name="address" disabled="disabled" aria-required="true"></textarea>

                                </div>
                            </div>

                        </div>

                        <div class="col-lg-12 col-md-12">
                            <div class="col-md-4 col-lg-4 col-sm-12 col-xs-12">
                                <div class="formField form-group">
                                    <input type="hidden" placeholder="latitude" data-msg-required="Please drag map marker to your home." data-rule-required="true" class="form-control" id="latitude" name="latitude" value="" aria-required="true">

                                </div>
                            </div>
                            <div class="col-md-4 col-lg-4 col-sm-12 col-xs-12">
                                <div class="formField form-group">
                                    <input type="hidden" placeholder="longitude" data-msg-required="Please drag map marker to your home." data-rule-required="true" class="form-control" id="longitude" name="longitude" value="" aria-required="true">

                                </div>
                            </div>
                        </div>

                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <h4 style="margin-left:2%;"><b> For Timeshare Information</b></h4>
                            <div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">

                                <label>Points Based Vacation Rentals?</label>
                                <div class="formField form-group">
                                    <div id="afererror">
                                        <label class="radio-inline">
                                            <input type="radio" name="point_based_timeshare" data-msg-required="Please select the option" data-rule-required="true" id="point_based_timeshare" value="Yes" aria-required="true">
                                            Yes </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="point_based_timeshare" data-msg-required="Please select the option" data-rule-required="true" id="point_based_timeshare" value="No" aria-required="true">
                                            No </label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                                <h4 style="margin-left:15px;font-size:16px;">Is this a lock-out unit?</h4>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="formField form-group">
                                        <div id="afererrorlock">
                                            <label class="radio-inline">
                                                <input type="radio" data-msg-required="Please select the option" name="lock_out_unit" data-rule-required="true" id="lock_out_unit" value="Yes" aria-required="true">
                                                Yes</label>
                                            <label class="checkbox-inline">
                                                <input type="radio" data-msg-required="Please select the option" name="lock_out_unit" data-rule-required="true" id="lock_out_unit" value="No" aria-required="true">
                                                No</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
                                <div class="formField form-group pnts stnp" style="display:none;">
                                    <label>If Yes, enter # of Points:(ex: 1025)</label>
                                    <input type="text" data-msg-required="Please enter the points" data-msg-number="Please enter the valid number" data-rule-required="true" data-rule-number="true" class="form-control" id="points" name="points" aria-required="true">
                                </div>
                            </div>
                        </div>

                        <h1 style="margin-left:10px;font-size:16px;">(Lockout units are two separate condos, which share a common exterior security door)</h1>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <label>Variable Weeks?(Please be as specific as possible with availability.)</label>
                                <div class="formField form-group">
                                    <div id="afererrorvariable">
                                        <label class="radio-inline">
                                            <input type="radio" name="variable" data-msg-required="Please select the option" data-rule-required="true" id="variable" value="Yes" aria-required="true">
                                            Yes </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="variable" data-msg-required="Please select the option" data-rule-required="true" id="variable" value="No" aria-required="true">
                                            No </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
                                <div class="formField form-group">
                                    <label>Available Timeshare Week(s) :  </label>
                                    <a href="Timeshare_Calendar.pdf" target="_blank">Refer to Timeshare Calendar</a>
                                    <textarea rows="1" input="" type="text" class="form-control" data-msg-required="Please enter available weeks" data-rule-required="true" id="available_weeks" name="available_weeks" placeholder="Format Ex: {1,3,5,7,12}     [Enter Week Number(s) Only - See Calendar Above]" aria-required="true"></textarea>

                                    <div class="col-sm-12">



                                    </div>
                                </div>
                            </div>


                            <div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
                                <div class="formField form-group">
                                    <label>Check-In Day : </label>
                                    <select class="form-control" id="checkin_day" data-msg-required="Please select checkin day" data-rule-required="true" name="checkin_day" aria-required="true">
                                        <option value="">Choose an item</option>
                                        <option value="Sunday">Sunday</option>
                                        <option value="Monday">Monday</option>
                                        <option value="Tuesday">Tuesday</option>
                                        <option value="Wednesday">Wednesday</option>
                                        <option value="Thursday">Thursday</option>
                                        <option value="Friday">Friday</option>
                                        <option value="Saturday">Saturday</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <label>Willing to exchange this vacation rentals with other owners:</label>
                                <div class="formField form-group">
                                    <label class="radio-inline">
                                        <input type="radio" name="exchange_timeshare" id="exchange_timeshare" value="Yes">
                                        Yes </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="exchange_timeshare" id="exchange_timeshare" value="No">
                                        No </label>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
                                <div class="formField form-group">
                                    <label>If Yes, what locations would you want to go to?  </label>
                                    <textarea type="text" rows="4" class="form-control" id="locations" name="locations"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-12 col-md-12">
                            <h1 style="font-size:20px;">Photos &amp; Media :</h1>
                            <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
                                <div class="form-group" style="margin-left: 0px;">
                                    <label for="exampleInputFile">Upload photos (You can add not more than 15 files)</label>
                                    <label><span style="color: Red;"></span></label>

                                    <div class="height20"></div>
                                    <div style="margin: 0 auto;">
                                        <input class="files" name="user_files[]" type="file"><span><a href="javascript:void(0);" class="add">Add More</a></span>
                                        <div class="contents"></div>
                                        <div class="height10"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12">
                            <div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
                                <div class="formField form-group">
                                    <label>Bathrooms: </label>
                                    <select class="form-control" name="bathrooms" data-msg-required="Please select the Bathrooms" data-rule-required="true" id="bathrooms" aria-required="true">
                                        <option value="">Choose an item</option>
                                        <option value="0.5">.5</option>
                                        <option value="1">1</option>
                                        <option value="1.5">1.5</option>
                                        <option value="2">2</option>
                                        <option value="2.5">2.5</option>
                                        <option value="3">3</option>
                                        <option value="3.5">3.5</option>
                                        <option value="4">4+</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
                                <div class="formField form-group">
                                    <label>Bedrooms: </label>
                                    <select class="form-control" name="bedrooms" data-msg-required="Please select the Bedrooms" data-rule-required="true" id="bedrooms" aria-required="true">
                                        <option value="">Choose an item</option>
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
                        </div>

                        <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
                            <div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
                                <div class="formField form-group">
                                    <label>Sleeps :  </label>
                                    <select class="form-control" id="sleeps" data-msg-required="Please select the Sleeps" data-rule-required="true" name="sleeps" aria-required="true">
                                        <option value="">Choose an item</option>
                                        <option value="0-2">0-2</option>
                                        <option value="2-4">2-4</option>
                                        <option value="4-6">4-6</option>
                                        <option value="6-8">6-8</option>
                                        <option value="8-10">8-10</option>
                                        <option value="10-12">10-12</option>
                                        <option value="12-14">12-14</option>
                                        <option value="14-16">14-16</option>
                                        <option value="16-18">16-18</option>
                                        <option value="18-20">18-20</option>
                                        <option value="20+">20+</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
                                <div class="formField form-group">
                                    <label>Rental Price: $  </label>
                                    <input type="text" class="form-control" id="price" name="price">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <label>Rental Price Negotiable?</label>
                                <div class="formField form-group">
                                    <label class="radio-inline">
                                        <input type="radio" name="rental_price_negotiable" id="rental_price_negotiable" value="Yes">
                                        Yes </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="rental_price_negotiable" id="rental_price_negotiable" value="No">
                                        No </label>
                                </div>
                            </div>

                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
                                <div class="formField form-group">
                                    <label>Property Description :  </label>
                                    <textarea type="text" rows="4" class="form-control" id="property_description" name="property_description"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <label>Available for sale?</label>
                                <div class="formField form-group">
                                    <label class="radio-inline">
                                        <input type="radio" name="is_available_for_sale" id="is_available_for_sale" value="Yes">
                                        Yes </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="is_available_for_sale" id="is_available_for_sale" value="No">
                                        No </label>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12  col-sm-12 col-xs-12">
                            <div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
                                <div class="formField form-group">
                                    <label>Ownership Type:  </label>
                                    <select class="form-control" id="ownership_type" name="ownership_type">
                                        <option value="">Choose an item</option>
                                        <option value="Deed">Deed</option>
                                        <option value="Lease">Lease</option>
                                        <option value="Points">Points</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
                                <div class="formField form-group">
                                    <label>For Sale Price: $ </label>
                                    <input type="text" class="form-control" id="sale_price" name="sale_price">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12  col-sm-12 col-xs-12">
                            <div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
                                <div class="formField form-group">
                                    <label>If Leased, enter the year lease will expire (ex: 2018) </label>
                                    <input type="text" class="form-control" id="lease_expire_year" name="lease_expire_year">
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
                                <div class="formField form-group">
                                    <label>If Points, How many points  (ex: 1025) : </label>
                                    <input type="text" class="form-control" id="how_many_points" name="how_many_points">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12  col-sm-12 col-xs-12">
                            <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
                                <div class="formField form-group">
                                    <label>Annual Maintenance Fees: $ </label>
                                    <input type="text" class="form-control" id="annual_maintenance_fees" name="annual_maintenance_fees">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12" style="margin:3% 0;">
                                <div class="formField form-group">
                                    <div class="col-sm-offset-0 col-sm-12">
                                        <input type="submit" value="Submit Listing" id="inputbutton" name="submit" class="btn btn-default">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                {{ Form::close() }}
            </div>
        </div>
    </div>

</div><!-- row -->
@endsection
<script type="javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
@section('after-scripts')
<script>
    //var getIndustryService = "{{ route('frontend.businessCreate') }}";
    $(document).ready(function () {});
</script>
@if (config('access.captcha.registration'))
{!! Captcha::script() !!}
@endif
@endsection