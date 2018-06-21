@extends('frontend.layouts.app')

@section ('title', ('Vacation'))
@section('after-styles')
{{ Html::style(mix('css/register.css')) }}
{{ Html::style(mix('css/property.css')) }}
@section('content')

<div class="register-page rent-page">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12">
                <div class="row">
                    <div class="register-banner">
                        <div class="text">Add Property for Timeshare</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="row">

            <div class="col-md-12">
                <div class="panel panel-default">
                    <div class="panel-body">
                        <div class="panel-heading"></div>
                        {{ Form::open(['route' => 'frontend.vacationStore', 'class' => 'form-horizontal','enctype'=>"multipart/form-data"]) }}
                        {{ Form::hidden('property_type', config('constant.property_type.3')) }}
                        <div class="row">
                            <div class="">
                                <div class="col-md-4 col-lg-4 col-sm-12 col-xs-12">
                                    <div class="formField form-group">
                                        <label>Property Name : </label>
                                        <input type="text" class="form-control" id="property_name" data-msg-required="Please enter the property name" data-rule-required="true" data-rule-minlength="1" name="resort_name" aria-required="true">
                                    </div>
                                </div>
                                <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12">

                                    <div class="row">
                                        <div class="formField form-group">
                                            <div class="col-md-12">
                                                <label>Property Type : </label>
                                            </div>
                                            <div class="col-md-6 col-lg-6 col-sm-6 col-xs-6">
                                                <label class="radio-inline">
                                                    <input type="radio" name="vacation_property_type" id="vacation_property_type" value="Timeshare" checked="checked">
                                                    Timeshare </label>
                                            </div>
                                            <div class="col-md-6 col-lg-6 col-sm-6 col-xs-6">
                                                <label class="radio-inline">
                                                    <input type="radio" name="vacation_property_type" id="vacation_property_type" value="Owner Property">
                                                    Owner Property </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>


                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ">
                                <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                                    <div class="formField form-group">
                                        <label>Region</label>
                                        <input class="form-control" data-msg-required="Please select the option" data-rule-required="true" name="region" id="region" aria-required="true">                                         

                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                                    <div class="formField form-group">
                                        <label>Subregion : </label>
                                        <input data-rule-required="true" class="form-control" name="subregion" id="subregion" aria-required="true">

                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                                    <div class="formField form-group">
                                        <label>Country : </label>
                                        <input data-rule-required="true" class="form-control" name="country" id="country" aria-required="true">
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ">
                                <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                                    <div class="formField form-group">
                                        <label> USA State : </label>
                                        <input class="form-control" data-rule-required="true" data-msg-required="Please select state" name="state" id="state" aria-required="true">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                                    <div class="form-group" id="ctytxt">
                                        <label>City :</label>
                                        <!--<input type="text" class="form-control" id="city" name="city" disabled="disabled">-->
                                        <input data-rule-required="true" class="form-control" name="city" id="city" aria-required="true">
                                    </div>
                                    <div class="form-group" id="ctydrop" style="display: none">
                                        <label>City :</label>
                                        <input data-rule-required="true" class="form-control" name="city1" id="city1" aria-required="true">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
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

                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">                                  
                                <div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
                                    <h4>For Timeshare Information</h4>
                                    <label>Points Based Vacation Rentals?</label>
                                    <div class="formField form-group">
                                        <div id="afererror">

                                            <input type="radio" value="{{ config('constant.pets_welcome.0') }}" id="test1" name="radio-group" name="pets_welcome">
                                            <label for="test1">yes</label>                                                     
                                            <input type="radio" value="{{ config('constant.pets_welcome.0') }}" id="test2" name="radio-group" name="pets_welcome">
                                            <label for="test2">no</label>

           <!-- <input type="radio" name="point_based_timeshare" data-msg-required="Please select the option" data-rule-required="true" id="point_based_timeshare" value="Yes" aria-required="true">
            Yes </label>
        <label class="radio-inline">
            <input type="radio" name="point_based_timeshare" data-msg-required="Please select the option" data-rule-required="true" id="point_based_timeshare" value="No" aria-required="true">
            No </label>-->
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                                    <h4 style="font-size:16px;">Is this a lock-out unit?</h4>
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                        <div class="formField form-group">
                                            <div id="afererrorlock">
                                                <input type="radio" value="{{ config('constant.pets_welcome.0') }}" id="test3" name="radio-group" name="pets_welcome">
                                                <label for="test3">yes</label>                                                     
                                                <input type="radio" value="{{ config('constant.pets_welcome.0') }}" id="test4" name="radio-group" name="pets_welcome">
                                                <label for="test4">no</label>

                                                <!-- <label class="radio-inline">
                                                     <input type="radio" data-msg-required="Please select the option" name="lock_out_unit" data-rule-required="true" id="lock_out_unit" value="Yes" aria-required="true">
                                                     Yes</label>
                                                 <label class="checkbox-inline">
                                                     <input type="radio" data-msg-required="Please select the option" name="lock_out_unit" data-rule-required="true" id="lock_out_unit" value="No" aria-required="true">
                                                     No</label>-->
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


                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <h4>(Lockout units are two separate condos, which share a common exterior security door)</h4>
                                    <label>Variable Weeks?(Please be as specific as possible with availability.)</label>
                                    <div class="formField form-group">
                                        <div id="afererrorvariable">


                                            <input type="radio" value="{{ config('constant.pets_welcome.0') }}" id="test5" name="radio-group" name="pets_welcome">
                                            <label for="test5">yes</label>                                                     
                                            <input type="radio" value="{{ config('constant.pets_welcome.0') }}" id="test6" name="radio-group" name="pets_welcome">
                                            <label for="test6">no</label>

                                            <!--<label class="radio-inline">
                                                <input type="radio" name="variable" data-msg-required="Please select the option" data-rule-required="true" id="variable" value="Yes" aria-required="true">
                                                Yes </label>
                                            <label class="radio-inline">
                                                <input type="radio" name="variable" data-msg-required="Please select the option" data-rule-required="true" id="variable" value="No" aria-required="true">
                                                No </label>-->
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

                                        <input type="radio" value="{{ config('constant.pets_welcome.0') }}" id="test7" name="radio-group" name="pets_welcome">
                                        <label for="test7">yes</label>                                                     
                                        <input type="radio" value="{{ config('constant.pets_welcome.0') }}" id="test8" name="radio-group" name="pets_welcome">
                                        <label for="test8">no</label>


                                        <!-- <label class="radio-inline">
                                             <input type="radio" name="exchange_timeshare" id="exchange_timeshare" value="Yes">
                                             Yes </label>
                                         <label class="radio-inline">
                                             <input type="radio" name="exchange_timeshare" id="exchange_timeshare" value="No">
                                             No </label>-->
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


                                <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12 m-t-md">
                                    <div class="form-group" style="margin-left: 0px;">
                                        <h4>Photos &amp; Media :</h4>


                                        <h6>Upload photos (You can add not more than 15 files)</h6>

                                        <div class="choose-button">                                         
                                            <input class="files" name="images[]" type="file" data-rule-required="true" data-msg-required="Please select the file for upload" aria-required="true">

                                        </div>
                                        <span style="color: Red;">No files upload</span>

                                        <!--<div class="choose-button">
                                        <label><span style="color: Red;"></span></label>                                           
                                        <input class="files" name="images[]" type="file" data-rule-required="true" data-msg-required="Please select the file for upload" aria-required="true">
                                         </div>
                                    <label><span style="color: Red;"></span></label>

                                        <div class="more-button"><label><a href="javascript:void(0);" class="add">Add More</a></label></div>
                                        
                                        
                                        
                                    <label for="exampleInputFile">Upload photos (You can add not more than 15 files)</label>

                                    <div class="height20"></div>
                                    <div style="margin: 10px auto;">
                                        <input class="files" name="images[]" type="file"><span><a href="javascript:void(0);" class="add m-t">Add More</a></span>
                                        <div class="contents"></div>
                                        <div class="height10"></div>
                                    </div>
                                </div>
                            </div>-->
                                    </div>
                                    <div class="row m-t">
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

                                    <div class="row">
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
                                    <div class="row">
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                            <h4>Rental Price Negotiable?</h4>
                                            <div class="formField form-group">
                                                <input type="radio" value="{{ config('constant.pets_welcome.0') }}" id="test33" name="radio-group" name="pets_welcome">
                                                <label for="test33">yes</label>                                                     
                                                <input type="radio" value="{{ config('constant.pets_welcome.0') }}" id="test44" name="radio-group" name="pets_welcome">
                                                <label for="test44">no</label>

                                                <!--<label class="radio-inline">
                                                    <input type="radio" name="rental_price_negotiable" id="rental_price_negotiable" value="Yes">
                                                    Yes </label>
                                                <label class="radio-inline">
                                                    <input type="radio" name="rental_price_negotiable" id="rental_price_negotiable" value="No">
                                                    No </label>-->
                                            </div>
                                        </div>

                                    </div>
                                    <div class="row">
                                        <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
                                            <div class="formField form-group">
                                                <label>Property Description :  </label>
                                                <textarea type="text" rows="4" class="form-control" id="property_description" name="property_description"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                            <h4>Available for sale?</h4>
                                            <div class="formField form-group">

                                                <input type="radio" value="{{ config('constant.pets_welcome.0') }}" id="test11" name="radio-group" name="pets_welcome">
                                                <label for="test11">yes</label>                                                     
                                                <input type="radio" value="{{ config('constant.pets_welcome.0') }}" id="test22" name="radio-group" name="pets_welcome">
                                                <label for="test22">no</label>


                                                <!--<label class="radio-inline">
                                                    <input type="radio" name="is_available_for_sale" id="is_available_for_sale" value="Yes">
                                                    Yes </label>
                                                <label class="radio-inline">
                                                    <input type="radio" name="is_available_for_sale" id="is_available_for_sale" value="No">
                                                    No </label>-->
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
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
                                    <div class="row">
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
                                    <div class="row">
                                        <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
                                            <div class="formField form-group">
                                                <label>Annual Maintenance Fees: $ </label>
                                                <input type="text" class="form-control" id="annual_maintenance_fees" name="annual_maintenance_fees">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12" style="margin:3% 0;">
                                            <div class="formField form-group">
                                                <div class="col-sm-offset-0 col-sm-12">
                                                    <input class="btn btn-primary" type="submit" value="Submit Listing" id="inputbutton" name="submit" class="btn btn-default">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                {{ Form::close() }}

                            </div><!-- panel -->
                        </div><!-- panel -->
                    </div><!-- col-md-8 -->
                </div><!-- row -->
            </div><!-- container -->
        </div><!-- register-page-->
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