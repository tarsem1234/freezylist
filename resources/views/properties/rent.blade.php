@extends('frontend.layouts.app')

@section ('title', ('Rent'))
@section('after-styles')
{{ Html::style(mix('css/dashboard.css')) }}
{{ Html::style(mix('css/register.css')) }}
{{ Html::style(mix('css/property.css')) }}
@section('content')

<div class="register-page rent-page">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12">
                <div class="row">
                    <div class="register-banner">
                        <div class="text">Add Property for Rent</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="row">
            <div class="">
                <div class="panel panel-default">
                    <div class="panel-heading"></div>
                    <div class="panel-body">
                        @if(isset($property))
                        {{ Form::open(['route' => 'frontend.propertyUpdate', 'class' => 'form-horizontal','enctype'=>"multipart/form-data"]) }}
                        {{ Form::hidden('property_submit', 'update') }}
                        {{ Form::hidden('property_table_id', $property->id) }}
                        {{ Form::hidden('property_architecture_table_id', $property->architechture->id) }}
                        @else
                        {{ Form::open(['route' => 'frontend.rentStore', 'class' => 'form-horizontal','enctype'=>"multipart/form-data"]) }}
                        @endif
                        {{ Form::hidden('property_type', config('constant.property_type.1')) }}
                        <div class="">
                            <div class="col-md-3 col-lg-3 col-sm-12 col-xs-12">
                                <div class="formField form-group">
                                    <label>Property ID </label>
                                    <input type="text" class="form-control" data-rule-required="true" data-rule-minlength="1" data-msg-required="Please enter property name or ID" id="property_id" name="property_id" readonly="readonly" value="{{$property->property_name??'127238'}}" aria-required="true">

                                </div>
                            </div>

                            <div class="col-md-3 col-lg-3 col-sm-12 col-xs-12">
                                <div class="formField form-group">
                                    <label>State <span style="color: Red;"> * </span> </label>
                                    <select class="form-control" id="state" data-msg-required="Please select state" data-rule-required="true" name="state" aria-required="true">
                                        <option value="">Choose a state</option>
                                        <?php foreach ($states as $key => $state) { ?>
                                            <option  <?php
                                            if (isset($property)) {
                                                if ($state->id == $property->state_id) {
                                                    ?> selected="selected" <?php
                                                    }
                                                }
                                                ?>value="{{ $state->id }}">{{ $state->state }}</option>
                                            <?php }
                                            ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3 col-lg-3 col-sm-12 col-xs-12">
                                <div class="formField form-group">
                                    <label>City <span style="color: Red;"> * </span></label>
                                    <select class="form-control" id="city" data-city_id="{{$property->city_id??""}}" data-msg-required="Please select city" data-rule-required="true" name="city" aria-required="true">
                                        <option value="">Choose a City</option>
                                        <?php foreach ($cities as $city) { ?>
                                            <option  <?php
                                            if (isset($property)) {
                                                if ($city->city == $property->city) {
                                                    ?> selected="selected" <?php
                                                    }
                                                }
                                                ?>value="{{ $city->id }}">{{ $city->city }}</option>
                                            <?php }
                                            ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3 col-lg-3 col-sm-12 col-xs-12">
                                <div class="formField form-group">
                                    <label>County </label>
                                    <select class="form-control" id="county" data-county_id="{{$property->county_id??""}}" data-msg-required="Please select county" data-rule-required="true" name="county" aria-required="true">
                                        <option value="">Choose a County</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3 col-lg-3 col-sm-12 col-xs-12">
                                <div class="formField form-group">
                                    <label>Zip Code <span style="color: Red;"> * </span></label>
                                    <select class="form-control" id="postal_code" data-zip_id="{{$property->zip_code_id??""}}" data-msg-required="Please select Zip Code" data-rule-required="true" name="zip" aria-required="true">
                                        <option value="">Choose a Zip Code</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3 col-lg-3 col-sm-12 col-xs-12">
                                <div class="formField form-group">
                                    <label>Townhouse/Apt #  </label>
                                    <input type="text" value="{{$property->townhouse_apt??''}}" class="form-control" id="townhouse" name="townhouse" value="">
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
                                <div class="formField form-group">
                                    <label>Street Address <span style="color:red"> * (without city/state/zip)</span> :  </label>
                                    <input type="text" value="{{$property->street_address??''}}" class="form-control" data-rule-required="true" data-rule-minlength="1" data-msg-required="Please enter the address" id="street_address" name="street_address" value="" aria-required="true">

                                </div>
                            </div>
                            <input type="hidden" name="latitude" id="latitude" value="">
                            <input type="hidden" name="longitude" id="longitude" value="">
                        </div>

                        <!----------------------------------------->

                        <div class="form-group">
                            <div class="col-md-12">
                                <h4>Are Pets Welcome?</h4>
                                <input type="radio" value="{{ config('constant.pets_welcome.1') }}" <?php if (isset($property)) { ?> checked="{{ $property->pets == 1 ??true }}" id="pets-{{ config('constant.pets_welcome.1') }}" <?php } ?> name="pets_welcome">
                                <label for="pets-{{ config('constant.pets_welcome.1') }}">yes</label>
                                <input type="radio" value="{{ config('constant.pets_welcome.0') }}" <?php if (isset($property)) { ?>  checked="{{ $property->pets == 0 ??true }}" id="pets-{{ config('constant.pets_welcome.0') }}" <?php } ?>  name="pets_welcome">
                                <label for="pets-{{ config('constant.pets_welcome.0') }}">no</label>
                            </div><!--col-md-12-->

                            <div class="form-group">
                                <div class="col-md-12">
                                    <h4>LEASE TERMS AVAILABLE</h4>
                                    @foreach(config('constant.lease_terms_available') as $key=>$lease)
                                    <input type="radio" id="lease-{{$lease}}" name="lease_term" <?php
                                    if (isset($property)) {
                                        if ($key == $property->lease_term) {
                                            ?> checked="checked" <?php
                                               }
                                           }
                                           ?>  value="{{ $lease }}">
                                    <label for="lease-{{$lease}}">{{ $lease }}</label>
                                    @endforeach
                                </div><!--col-md-12-->
                            </div>
                            <!----------------------------------------->

                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <h4>Price</h4>
                                <div class="">
                                    <div class="formField form-group">
                                        <label>Rent Price $/Month <span style="color: Red;"> * </span> </label>
                                        <input type="text" class="form-control" value="{{ $property->price ??'' }}" data-rule-required="true" data-rule-number="true" data-msg-required="Please enter price" data-msg-number="Please enter number only." id="price" name="price" value="" aria-required="true">
                                    </div>
                                </div>
                            </div>
                            <!------------------------->

                            <div class="">

                                <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
                                    <div class="formField form-group">
                                        <!--                                        <h4>Photos &amp; Media :</h4>
                                                                                <h6>Upload Photo :It's always a good idea to upload photos </h6>

                                                                                <div class="choose-button">
                                                                                    <input class="files" name="images[]" type="file" data-rule-required="true" data-msg-required="Please select the file for upload" aria-required="true">
                                                                                </div>-->

                                        <div class="row">
                                            <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
                                                <div class="formField form-group">
                                                    <h6>Upload Photo :It's always a good idea to upload photos </h6>
                                                    <input class="files form-control"  name="images[]" type="file" data-rule-required="true" data-msg-required="Please select the file for upload" aria-required="true">
                                                </div>
                                            </div>
                                        </div>

                                        <!--<div class="choose-button">
                                        <label><span                style="color: Red;"></span></label>
                                        <input class="files" name="images[]" type="file" data-rule-required="true" data-msg-required="Please select the file for upload" ari                a-required="true">
                                         </div>-->

                                        <div class="more-button"><label><a href="javascript:void(0);" class="add">Add More</a></label></div>
                                        <div class="contents"></div>
                                        <div class="height10"></div>
                                    </div>
                                </div>
                            </div>

                            <!---------------    ------------>
                            <div class="">
                                <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
                                    <div class="formField form-group">
                                        <label>Virtual Tour URL :  </label>
                                        <input type="text" class="form-control" id="vturl" name="vturl" value="{{ $property->virtual_tour_url ??'' }}">
                                    </div>
                                </div>
                            </div>
                            <!--------------------------------->

                            <div class="">
                                <h4 style="margin-left: 15px;">Home Type</h4>
                                <div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
                                    <div class="select formField form-group">
                                        <label>Home Type <span style="color: Red;"> * </span>  </label>
                                        <select class="form-control" name="home_type" data-rule-required="true" data-msg-required="Please select home type" id="home_type" aria-required="true">
                                            <option value="">Select</option>
                                            @foreach(config('constant.home_type') as $key=>$home)
                                            <option <?php
                                            if (isset($property)) {
                                                if ($key == $property->architechture->home_type) {
                                                    ?> selected="selected" <?php
                                                    }
                                                }
                                                ?>   value="{{ $home }}">{{ $home }}</option>
                                            @endforeach
                                        </select>
                                        <div class="select__arrow"></div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
                                    <div class="select formField form-group">
                                        <label>Beds <span style="color: Red;"> * </span>  </label>
                                        <select class="form-control" name="beds" data-rule-required="true" data-msg-required="Please select beds" id="beds" aria-required="true">
                                            <option value="">Select</option>
                                            <?php
                                            $i;
                                            for ($i = 1; $i <= 10; $i++) {
                                                ?>
                                                <option <?php
                                                if (isset($property)) {
                                                    if ($i == $property->architechture->beds) {
                                                        ?> selected="selected" <?php
                                                        }
                                                    }
                                                    ?> value="<?php
                                                    if ($i == 10) {
                                                        echo $i."+";
                                                    } else {
                                                        echo $i;
                                                    }
                                                    ?>">@if($i==10){{$i}}+ @else {{$i}} @endif</option>
                                                <?php } ?>
                                        </select>
                                        <div class="select__arrow"></div>
                                    </div>
                                </div>
                            </div>

                            <!--------------------------------->

                            <div class="">
                                <div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
                                    <div class="select formField form-group">
                                        <label>Baths <span style="color: Red;"> * </span>  </label>
                                        <select class="form-control" name="baths" data-rule-required="true" data-msg-required="Please select baths" id="baths" aria-required="true">
                                            <option value="">Select</option>
                                            @foreach(config('constant.baths') as $key=>$bath)
                                            <option <?php
                                            if (isset($property)) {
                                                if ($key == $property->architechture->baths) {
                                                    ?> selected="selected" <?php
                                                    }
                                                }
                                                ?> value="{{$bath}}">{{$bath}}</option>
                                            @endforeach
                                        </select>
                                        <div class="select__arrow"></div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
                                    <div class="select formField form-group">
                                        <label>Plot Size (SqFt) <span style="color: Red;"> * </span>  </label>
                                        <select class="form-control" name="plotsize" data-rule-required="true" data-msg-required="Please select lot size" id="lotsize" aria-required="true">
                                            <option value="">Select</option>
                                            @foreach(config('constant.plot_size') as $key=>$plotSize)
                                            <option <?php
                                            if (isset($property)) {
                                                if ($key == $property->architechture->plot_size) {
                                                    ?> selected="selected" <?php
                                                    }
                                                }
                                                ?> value="{{$key}}">{{$plotSize}}</option>
                                            @endforeach
                                        </select>
                                        <div class="select__arrow"></div>
                                    </div>
                                </div>
                            </div>
                            <!--------------------------------->

                            <div class="">

                                <div class="formField form-group col-lg-12 col-md-12">
                                    <label>Describe your home <span style="color: Red;"> * </span>  </label>
                                    <textarea rows="4" type="text" class="form-control" id="description" data-rule-required="true" data-msg-required="Please enter description" name="description" aria-required="true">{{ $property->architechture->describe_your_home ??'' }}</textarea>
                                </div>
                            </div>

                            <!--------------------------------->

                            <div class="">
                                <div class="col-md-4 col-lg-4 col-sm-12 col-xs-12">
                                    <div class="formField form-group">
                                        <label>Year Built <span style="color: Red;"> * </span>  </label>
                                        <input type="text" value="{{ $property->architechture->year_built ??'' }}" class="form-control" id="builtyear" data-rule-required="true" data-rule-number="true" data-rule-maxlength="4" data-rule-minlength="4" data-msg-required="Please enter built year" data-msg-number="Please enter appropriate year" data-msg-maxlength="Not enter more than 4 digit" data-msg-minlength="Year required 4 digit." value="" name="builtyear" aria-required="true">
                                    </div>
                                </div>
                                <div class="col-md-4 col-lg-4 col-sm-12 col-xs-12">
                                    <div class="formField form-group">
                                        <label>Year Updated (If Any) :  </label>
                                        <input type="text" value="{{ $property->architechture->year_updated ??'' }}" class="form-control" id="updatedyear" data-rule-number="true" data-rule-maxlength="4" data-rule-minlength="4" data-msg-number="Please enter appropriate year" data-msg-maxlength="Not enter more than 4 digit" data-msg-minlength="Year required 4 digit." value="" name="updatedyear">
                                    </div>
                                </div>
                                <div class="col-md-4 col-lg-4 col-sm-12 col-xs-12">
                                    <div class="formField form-group">
                                        <label>HOA dues/mo ($) :  </label>
                                        <input type="text" value="{{ $property->architechture->HOA_dues ??'' }}" class="form-control" id="hoadues" data-rule-number="true" data-msg-number="Please enter appropriate price." value="" name="hoadues">
                                    </div>
                                </div>
                            </div>
                            <!--------------------------------->

                            <!-- additional information -->
                            <div class="">
                                <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
                                    <h4 style="font-size: 18px">Additional Information</h4>

                                    <div class="form-group">
                                        <h4>Basement</h4>
                                        @foreach(config('constant.basement') as $key=>$base)
                                        <input type="radio" <?php
                                        if (isset($property)) {
                                            if ($key == $property->architechture->basement) {
                                                ?> checked="checked" <?php
                                                   }
                                               }
                                               ?>  id="basement-{{$base}}" name="basement">
                                        <label for="basement-{{$base}}">{{$base}}</label>
                                        @endforeach
                                    </div>
                                </div>

                                @if($AdditionalInformation)
                                @foreach($AdditionalInformation as $information)

                                @if($information->name != 'Basement' && $information->name != 'Lease Terms Available')

                                <div><h4 style="padding-left: 15px;">{{ $information->name }}</h4></div>
                                @foreach($information->children as $key=>$cat)
                                <div class="col-md-3 col-lg-3 col-sm-6 col-xs-6">
                                    <div class="">

                                        <div class="checkbox">
                                            <input class="styled-checkbox" <?php
                                            if (isset($property)) {
                                                foreach ($property->additional_information as $savedInterest) {
                                                    if ($savedInterest->name == $cat->name
                                                        && $savedInterest->parent_name
                                                        == $information->name) {
                                                        ?> checked="checked" <?php
                                                           }
                                                       }
                                                   }
                                                   ?> id="styled-{{ $information->name }}-{{$cat->name}}{{$key+1}}" type="checkbox" name="additional_information[]" value="{{ $cat->id }}">
                                            <label for="styled-{{ $information->name }}-{{$cat->name}}{{$key+1}}">
                                                {{ $cat->name }}
                                            </label>
                                        </div>
                                    </div>

                                </div>
                                @endforeach
                                @endif
                                @endforeach
                                @endif

                            </div>

                            <!--------------------------------->
                            <div class="col-lg-12">
                                <div class="formField form-group">
                                    <h4>Total rooms (Kitchen, Bathrooms, Living Areas, and Bedrooms)? </h4>
                                    <input type="text" value="{{ $property->architechture->total_rooms ??'' }}" name="total_rooms" id="total_rooms" class="form-control">
                                </div>
                            </div>

                            <!--------------------------------->
                            <div class="">
                                <div class="col-lg-12">
                                    <div class="formField form-group">
                                        <h4>Number of Stories (Basement, 1st Floor, 2nd Floor, 3rd Floor, etc.)? </h4>
                                        <input type="text" id="text-form-input" value="{{ $property->architechture->stories ??'' }}" name="no_of_stories" class="form-control">
                                    </div>
                                </div>
                            </div>
                            <!--------------------------------->


                            <div class="">
                                <div class="col-lg-12">
                                    <div class="formField form-group">
                                        <h4>Capacity of Garage (1 Car, 2 Car, etc.)? </h4>
                                        <input type="text" id="capacity_of_garage" value="{{ $property->architechture->garage_capacity ??'' }}" name="capacity_of_garage" class="form-control">
                                    </div>
                                </div>
                            </div>

                            <!--------------------------------->


                            <div class="">
                                <div class="col-lg-12">
                                    <div class="formField form-group">
                                        <h4>Additional Features : </h4>
                                        <textarea id="inputEmail3" name="additional_features" class="form-control" type="text" rows="4">{{ $property->architechture->additional_features ??'' }}</textarea>
                                    </div>

                                </div>
                            </div>
                            <!--------------------------------->

                            <div class="">
                                <div class="col-lg-12">
                                    <div class="select formField form-group">
                                        <h4>School District <span style="color: Red;"> * </span> </h4>
                                        <select class="form-control" name="school_district" data-rule-required="true" id="school_district" aria-required="true">
                                            <option value="">Select School District</option>
                                            @foreach($allDistricts as $key=>$district)
                                            <option  <?php
                                            if (isset($property)) {
                                                if ($key == $property->architechture->school_district_id) {
                                                    ?> selected="selected" <?php
                                                    }
                                                }
                                                ?>  value="{{$key}}">{{$district->district}}</option>
                                            @endforeach
                                        </select>
                                        <div class="select__arrow" style="margin-top: 15px;"></div>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="select formField form-group">
                                        <h4>School </h4>
                                        <div class="multiselect">
                                            <div class="selectBox">
                                                <select class="form-control" name="school" data-district_id="{{$property->architechture->school_id??''}}" data-rule-required="true" id="school-select" aria-required="true" style="padding:8px">
                                                    <option>Select School</option>
                                                </select>
                                                <div class="select__arrow" style="margin-top: 15px;"></div>
                                                <div class="overSelect"></div>
                                            </div>

                                            <div id="checkboxes" style="padding: 8px; display: block;">
                                                    <!--<label for="one"><input type="checkbox" id="one" name="service"/> First checkbox</label>
                                                    <label for="two"><input type="checkbox" id="two" name="service"/> Second checkbox </label>
                                                    <label for="three"><input type="checkbox" id="three" name="service"/> Third checkbox</label>-->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--------------------------------->

                            <div  class="col-lg-12 info-box-rent form-group">
                                <label><b>Contact Information</b> Potential Buyers/Lessees will contact you via the "My Messages" portal in your "My Account". However, you may also provide your phone number for potential buyers/lessees as well. By checking the below box, we will display the number you provided in your account on the listing.</label>

                                <div class="checkbox">
                                    <input class="styled-checkbox" name="display_phone" id="display_phone" type="checkbox"
                                    <?php
                                    if (isset($property)) {
                                        if ($property->agree == 1) {
                                            ?>
                                                   checked="checked" <?php
                                               }
                                           }
                                           ?>  value="Yes">
                                    <label for="display_phone">Please display the phone number in <span class="blue-text">My Account"</span> on my listing. </label></label>
                                    <input class="styled-checkbox" id="agree" type="checkbox" <?php if (isset($property)) { ?>  checked="checked" <?php } ?>  value="Yes" name="agree">
                                    <label for="agree">I agree to the following: (i) <span class="blue-text">I am (or I have authority to act on behalf of) the owner of this home;</span>
                                        (ii)<span class="blue-text"> I will provide correct information, to the best of my knowledge; </span>
                                        (iii)<span class="blue-text"> I will not post illegal discriminatory preferences on my listing; and </span>
                                        (iv) <span class="blue-text">I will comply with the FreezylistTerms of Use. </span> </label>
                                </div>

                                <div>
                                    <div class="formField form-group">
                                        <div class="col-sm-offset-0 col-sm-12">
                                            <input class="btn btn-primary" type="submit" value="Submit Listing" id="inputbutton" name="submit" class="btn btn-default">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!--------------------------------->

                            {{ Form::close() }}
                        </div><!-- panel body -->
                    </div><!-- panel -->
                </div><!-- panel-default -->
            </div><!-- row -->
        </div><!-- register-page-->
    </div><!-- register-page-->
</div><!-- register-page-->
@endsection
<script type="javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
@section('after-scripts')
<script src="https://maps.googleapis.com/maps/api/js?region=usa&key=AIzaSyC11rgDxrNC5An9e2ez7Exq1v93PMjRSH0&libraries=places" type="text/javascript"></script>
<script>
//var getIndustryService = "{{ route('frontend.businessCreate') }}";
$(document).ready(function () {
    var isState = $('#state option').filter(':selected').val(),
            isCity = $('#city').attr('data-city_id'),
            isCounty = $('#county').attr('data-county_id'),
            isZip = $('#postal_code').attr('data-zip_id');
    if (isState) {
        $.ajax({
            type: "get",
            url: "{{ route('frontend.cityCountySearch') }}",
            data: {
                state_id: parseInt(isState),
                city_id: parseInt(isCity),
                county_id: parseInt(isCounty),
            },
            success: function (response) {
                $('#city').prop("disabled", false);
                $('#county').prop("disabled", false);
                $('#city').children('option').remove();
                $('#city').append(response.cities);
                $('#county').children('option').remove();
                $('#county').append(response.counties);
            },
            error: function (error) {
            }
        });
        $.ajax({
            type: "get",
            url: "{{ route('frontend.zipSearch') }}",
            data: {
                city_id: parseInt(isCity),
                zip_id: parseInt(isZip),
            },
            success: function (response) {
                $('#postal_code').prop("disabled", false);
                $('#postal_code').children('option').remove();
                $('#postal_code').append(response.zipCodes);
            },
            error: function (error) {
            }
        });
    } else {
        $('#county').prop("disabled", true);
        $('#city').prop("disabled", true);
        $('#postal_code').prop("disabled", true);
        $('#school-select').prop("disabled", true);
    }
    $('#state').select2();
    $('#city').select2();
    $('#county').select2();
    $('#postal_code').select2();
    $('#school_district').select2();
    $('#school-select').select2();


    var isSelected = $('#school_district option').filter(':selected').val();
    if (isSelected) {
        var school_id = $("#school-select").attr('data-district_id');
        $.ajax({
            type: "get",
            url: "{{ route('frontend.schoolSearch') }}",
            data: {
                district_id: parseInt(isSelected),
                school_id: parseInt(school_id),
            },
            success: function (response) {
                console.log(response);
                $('#school-select').children('option').remove();
                $('#school-select').append(response.schools);
            },
            error: function (error) {
            }
        });
    } else {
        $("#school_district").change(function (e) {
            e.preventDefault();

            var $this = $(this);
            $.ajax({
                type: "get",
                url: "{{ route('frontend.schoolSearch') }}",
                data: {
                    district_id: parseInt($this.val()),
                },
                success: function (response) {
                    $('#school-select').prop("disabled", false);
                    $('#school-select').children('option').remove();
                    $('#school-select').append(response.schools);
                },
                error: function (error) {
                }
            });
        });
    }
    $("#state").change(function (e) {
        e.preventDefault();
        $('#postal_code').children('option').remove();
        $('#postal_code').prop("disabled", true);
        var $this = $(this);
        $.ajax({
            type: "get",
            url: "{{ route('frontend.cityCountySearch') }}",
            data: {
                state_id: parseInt($this.val()),
            },
            success: function (response) {
                $('#city').prop("disabled", false);
                $('#county').prop("disabled", false);
                $('#city').children('option').remove();
                $('#city').append(response.cities);
                $('#county').children('option').remove();
                $('#county').append(response.counties);
            },
            error: function (error) {
            }
        });
    });
    $("#city").change(function (e) {
        e.preventDefault();
        var $this = $('#city option').filter(':selected').val();
        var usStateExists = $('#state option').filter(':selected').val();
        $.ajax({
            type: "get",
            url: "{{ route('frontend.zipSearch') }}",
            data: {
                city_id: parseInt($this),
                state_id: parseInt(usStateExists),
            },
            success: function (response) {
                $('#postal_code').prop("disabled", false);
                $('#postal_code').children('option').remove();
                $('#postal_code').append(response.zipCodes);
            },
            error: function (error) {
            }
        });
    });
});
</script>
@if (config('access.captcha.registration'))
{!! Captcha::script() !!}
@endif
@endsection