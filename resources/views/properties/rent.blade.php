@extends('frontend.layouts.app')

@section ('title', ('Rent'))
@section('after-styles')
{{ Html::style(mix('css/property.css')) }}
@section('content')

<div class="register-page rent-page add-property">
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
                    <!--<div class="panel-heading"></div>-->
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
                                    <label for="property_id">Property ID </label>
                                    <input type="text" class="form-control" data-rule-required="true" data-rule-minlength="1" data-msg-required="Please enter property name or ID" id="property_id" name="property_id" readonly="readonly" value="{{$property->property_name??'127238'}}" aria-required="true">
                                </div>
                            </div>

                            <div class="col-md-3 col-lg-3 col-sm-12 col-xs-12">
                                <div class="formField form-group">
                                    <label for="postal_code">Zip Code <span style="color: Red;"> * </span></label>
                                    <input type="number" id="postal_code" class="form-control" data-zip_id="{{$property->zip_code_id??""}}" data-msg-required="Please fill zip code" data-rule-required="true" name="zip" aria-required="true" required="true">
                                </div>
                            </div>

                            <div class="col-md-3 col-lg-3 col-sm-12 col-xs-12">
                                <div class="formField form-group">
                                    <label for="state">State</label>
                                    <input type="text" id="state" class="form-control not-allow" name="state" aria-required="true">
                                </div>
                            </div>
                            <div class="col-md-3 col-lg-3 col-sm-12 col-xs-12">
                                <div class="formField form-group">
                                    <label for="city">City</label>
                                    <input type="text" id="city" class="form-control not-allow" data-city_id="{{$property->city_id??""}}" name="city" aria-required="true">
                                </div>
                            </div>
                            <div class="col-md-3 col-lg-3 col-sm-12 col-xs-12">
                                <div class="formField form-group">
                                    <label for="county">County</label>
                                    <input type="text" id="county" class="form-control not-allow" data-county_id="{{$property->county_id??""}}" name="county" aria-required="true">
                                </div>
                            </div>

                            <div class="col-md-3 col-lg-3 col-sm-12 col-xs-12">
                                <div class="formField form-group">
                                    <label for="townhouse">Townhouse/Apt #  </label>
                                    <input type="text" class="form-control not-allow" id="townhouse" name="townhouse" value="">
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
                                <div class="formField form-group">
                                    <label for="street_address">Street Address <span style="color:red"> * (without city/state/zip)</span></label>
                                    <input type="text" class="form-control not-allow" id="street_address" name="street_address" aria-required="true">
                                </div>
                            </div>
                            <input type="hidden" name="latitude" id="latitude" value="">
                            <input type="hidden" name="longitude" id="longitude" value="">
                        </div>

                        <!----------------------------------------->

                        <div class="form-group">
                            <div class="col-md-12 rent-radio">
                                <h4>Are Pets Welcome?</h4>
                                <input type="radio" value="{{ config('constant.pets_welcome.1') }}" <?php if (isset($property)) { ?> checked="{{ $property->pets == 1 ??true }}" <?php } ?> id="pets-{{ config('constant.pets_welcome.1') }}"  name="pets_welcome">
                                <label for="pets-{{ config('constant.pets_welcome.1') }}">yes</label>
                                <input type="radio" value="{{ config('constant.pets_welcome.0') }}" <?php if (isset($property)) { ?>  checked="{{ $property->pets == 0 ??true }}" <?php } ?> id="pets-{{ config('constant.pets_welcome.0') }}"  name="pets_welcome">
                                <label for="pets-{{ config('constant.pets_welcome.0') }}">no</label>
                            </div><!--col-md-12-->

                            <div class="form-group">
                                <div class="col-md-12 rent-radio">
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
                                        <label for="price">Rent Price $/Month <span style="color: Red;"> * </span> </label>
                                        <input type="text" class="form-control" value="{{ $property->price ??'' }}" data-rule-required="true" data-rule-number="true" data-msg-required="Please enter price" data-msg-number="Please enter number only." id="price" name="price" value="" aria-required="true">
                                    </div>
                                </div>
                            </div>
                            <!------------------------->

                            <div class="">
                                <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
                                    <div class="formField form-group">
                                        <h4>Photos &amp; Media :</h4>
                                        @if(isset($property))
                                        <div class="col-md-12">
                                            Existing property photos, If you want to delete photos of this property then click on X button of specific image
                                        </div>
                                        @foreach($property->images as $key=>$image)
                                        <div class="col-xs-6 col-md-3 photo_holder" id="stored-photos" align="center">
                                            <a class="">
                                                <img src="{{asset("storage/".$image->image)}}" data-image_id="{{$image->id}}" alt="">
                                            </a>
                                            <button type="button" id="stored-photos-btn" class="btn btn-default photo-store-btn" data-image-id="{{$image->id}}">
                                                <i class="fa fa-times" aria-hidden="true"></i>
                                            </button>
                                        </div>

                                        @endforeach
                                        <input type="hidden" name="image_ids" class="property-hidden">
                                        @endif

                                        <div class="row">
                                            <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
                                                <div class="formField form-group upload-img-area">
                                                    <h6>Upload Photo :It's always a good idea to upload photos <span style="color: Red;"> * </span> </h6>
                                                    <input class="files form-control more-option" id="upload_photo" name="images[0]" data-value="0" type="file" data-rule-required="true" data-msg-required="Please select the file for upload" aria-required="true">
                                                </div>
                                            </div>
                                        </div>

                                        <!--<div class="choose-button">
                                        <label><span                style="color: Red;"></span></label>
                                        <input class="files" name="images[]" type="file" data-rule-required="true" data-msg-required="Please select the file for upload" ari                a-required="true">
                                         </div>-->

                                        <div class="more-button"><label><a href="javascript:void(0);" class="add" id="addMore">Add More</a></label></div>
                                        <div class="contents"></div>
                                        <div class="height10"></div>
                                    </div>
                                </div>
                            </div>

                            <!---------------    ------------>
                            <div class="">
                                <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
                                    <div class="formField form-group">
                                        <label for="vturl">Virtual Tour URL :  </label>
                                        <input type="text" class="form-control" id="vturl" name="vturl" value="{{ $property->virtual_tour_url ??'' }}">
                                    </div>
                                </div>  
                            </div>
                            <!--------------------------------->
                            <div class="">
                                <h4 style="margin-left: 15px;">Home Type</h4>
                                <div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
                                    <div class="select formField form-group">
                                        <label for="">Home Type <span style="color: Red;"> * </span>  </label>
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
                                        <label for="beds">Beds <span style="color: Red;"> * </span>  </label>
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
                                                        echo $i . "+";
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
                                        <label for="baths">Baths <span style="color: Red;"> * </span>  </label>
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
                                        <label for="lotsize">Plot Size (SqFt) <span style="color: Red;"> * </span>  </label>
                                        <select class="form-control" name="plotsize" data-rule-required="true" data-msg-required="Please select plot size" id="lotsize" aria-required="true">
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
                                    <label for="description">Describe your home <span style="color: Red;"> * </span>  </label>
                                    <textarea rows="4" type="text" class="form-control text-height" id="description" data-rule-required="true" data-msg-required="Please enter description" name="description" aria-required="true" required="true">{{ $property->architechture->describe_your_home ??'' }}</textarea>
                                </div>
                            </div>
                            <!--------------------------------->
                            <div class="">
                                <div class="col-md-4 col-lg-4 col-sm-12 col-xs-12">
                                    <div class="formField form-group">
                                        <label for="builtyear">Year Built <span style="color: Red;"> * </span>  </label>
                                        <input type="text" value="{{ $property->architechture->year_built ??'' }}" class="form-control" id="builtyear" data-rule-required="true" data-rule-number="true" data-rule-maxlength="4" data-rule-minlength="4" data-msg-required="Please enter built year" data-msg-number="Please enter appropriate year" data-msg-maxlength="Not enter more than 4 digit" data-msg-minlength="Year required 4 digit." value="" name="builtyear" aria-required="true" required="true">
                                    </div>
                                </div>
                                <div class="col-md-4 col-lg-4 col-sm-12 col-xs-12">
                                    <div class="formField form-group">
                                        <label for="updatedyear">Year Updated (If Any) :  </label>
                                        <input type="text" value="{{ $property->architechture->year_updated ??'' }}" class="form-control" id="updatedyear" data-rule-number="true" data-rule-maxlength="4" data-rule-minlength="4" data-msg-number="Please enter appropriate year" data-msg-maxlength="Not enter more than 4 digit" data-msg-minlength="Year required 4 digit." value="" name="updatedyear">
                                    </div>
                                </div>
                                <div class="col-md-4 col-lg-4 col-sm-12 col-xs-12">
                                    <div class="formField form-group">
                                        <label for="hoadues">HOA dues/mo ($) :  </label>
                                        <input type="text" value="{{ $property->architechture->HOA_dues ??'' }}" class="form-control" id="hoadues" data-rule-number="true" data-msg-number="Please enter appropriate price." value="" name="hoadues">
                                    </div>
                                </div>
                            </div>
                            <!--------------------------------->
                            <!-- additional information -->
                            <div class="">
                                <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
                                    <h4 style="font-size: 18px">Additional Information</h4>

                                    <div class="form-group rent-radio">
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
                                                    if ($savedInterest->name == $cat->name && $savedInterest->parent_name == $information->name) {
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
                                    <h4>Total rooms (Kitchen, Bathrooms, Living Areas, and Bedrooms)? <span style="color: Red;"> * </span> </h4>
                                    <input type="text" value="{{ $property->architechture->total_rooms ??'' }}" name="total_rooms" id="total_rooms" class="form-control" required="true">
                                </div>
                            </div>
                            <!--------------------------------->
                            <div class="">
                                <div class="col-lg-12">
                                    <div class="formField form-group">
                                        <h4>Number of Stories (Basement, 1st Floor, 2nd Floor, 3rd Floor, etc.)? <span style="color: Red;"> * </span> </h4>
                                        <input type="text" id="text-form-input" value="{{ $property->architechture->stories ??'' }}" name="no_of_stories" class="form-control" required="true">
                                    </div>
                                </div>
                            </div>
                            <!--------------------------------->
                            <div class="">
                                <div class="col-lg-12">
                                    <div class="formField form-group">
                                        <h4>Capacity of Garage (1 Car, 2 Car, etc.)? <span style="color: Red;"> * </span> </h4>
                                        <input type="text" id="capacity_of_garage" value="{{ $property->architechture->garage_capacity ??'' }}" name="capacity_of_garage" class="form-control" required="true">
                                    </div>
                                </div>
                            </div>
                            <!--------------------------------->
                            <div class="">
                                <div class="col-lg-12">
                                    <div class="formField form-group">
                                        <h4>Additional Features : </h4>
                                        <textarea id="inputEmail3" name="additional_features" class="form-control text-height" type="text" rows="4">{{ $property->architechture->additional_features ??'' }}</textarea>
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
                                                <select class="form-control" name="school" data-district_id="{{$property->architechture->school_id??''}}" data-rule-required="true" id="school-select" aria-required="true" placeholder="Please select any option" style="padding:8px">
                                                    <option value="">Select School</option>
                                                </select>
                                                <div class="select__arrow" style="margin-top: 15px;"></div>
                                                <div class="overSelect"></div>
                                            </div>

                                            <!--<div id="checkboxes" style="padding: 8px; display: block;">-->
                                                <!--<label for="one"><input type="checkbox" id="one" name="service"/> First checkbox</label>
                                                <label for="two"><input type="checkbox" id="two" name="service"/> Second checkbox </label>
                                                <label for="three"><input type="checkbox" id="three" name="service"/> Third checkbox</label>-->
                                            <!--</div>-->
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--------------------------------->

                            <div  class="col-lg-12 info-box-rent form-group">
                                <label><b>Contact Information</b> Potential Buyers/Lessees will contact you via the "My Messages" portal in your "My Account". However, you may also provide your phone number for potential buyers/lessees as well. By checking the below box, we will display the number you provided in your account on the listing.</label>

                                <div class="checkbox">
                                    <input class="styled-checkbox for_phone" required="true" name="display_phone" id="display_phone" type="checkbox"
                                    <?php
                                    if (isset($property)) {
                                        if ($property->agree == 1) {
                                            ?>
                                                   checked="checked" <?php
                                               }
                                           }
                                           ?>  value="Yes">
                                    <label for="display_phone" id="phone_label">Please display the phone number in <span class="blue-text">My Account"</span> on my listing. </label></label>
                                    <span class="error" id="display_phone-error">Please check this to proceed</span>
                                    <input class="styled-checkbox for_agree" required="true" id="agree" type="checkbox" <?php if (isset($property)) { ?>  checked="checked" <?php } ?>  value="Yes" name="agree">
                                    <label for="agree" id="agree_label">I agree to the following: (i) <span class="blue-text">I am (or I have authority to act on behalf of) the owner of this home;</span>
                                        (ii)<span class="blue-text"> I will provide correct information, to the best of my knowledge; </span>
                                        (iii)<span class="blue-text"> I will not post illegal discriminatory preferences on my listing; and </span>
                                        (iv) <span class="blue-text">I will comply with the FreezylistTerms of Use. </span> </label>
                                    <span class="error" id="agree-error">Please check this to proceed</span>
                                </div>

                            </div>
                            <div class="submit-listing">
                                <div class="formField form-group">
                                    <div class="btns-green-blue text-center">
                                        <input class="btn button btn-blue" type="submit" value="Submit Listing" id="inputbutton" name="submit">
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
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCeWkFkWq9GPY7zfmiozWCnNTYMZ0isyWs&libraries=places" type="text/javascript"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/underscore.js/1.9.1/underscore-min.js" type="text/javascript"></script>
<script id="more_image" type="text/html">
    <div class="new-img-area">
        <input class="files form-control more-option"  name="images[<%=copynum%>]" type="file" data-value="<%=copynum%>" data-rule-required="true" data-msg-required="Please select the file for upload" aria-required="true">
        <span class="delete-image">&#10005</span>
    </div>
</script>
<script>
$(document).ready(function () {

    $('select').select2({
        placeholder: "Please select any option"
    });
    $('form').validate({
        rules: {
            school: {
                required: function () {
                    if ($("#school_district").val() !== '') {
                        return true;
                    } else {
                        return false;
                    }
                }
            }
        },
        errorPlacement: function (error, element) {
            if (element.is(":radio"))
            {
                error.appendTo(element.parents('.rent-radio'));
            } else if (element.is("select.form-control"))
            {
                error.appendTo(element.parents('.formField'));
            } else
            {
                error.insertAfter(element);
            }
        }
    });

    $('#home_type').change(function () {
        $('#home_type-error').hide();
    });
    $('#beds').change(function () {
        $('#beds-error').hide();
    });
    $('#baths').change(function () {
        $('#baths-error').hide();
    });
    $('#lotsize').change(function () {
        $('#lotsize-error').hide();
    });
    $('#school_district').change(function () {
        $('#school_district-error').hide();
    });

    $("form").submit(function (e) {
        if ($('.for_agree').is(':checked')) {
            $('#agree-error').hide();
        } else {
            $('#agree-error').css("display", "block");
            e.preventDefault();
        }

        if ($('.for_phone').is(':checked')) {
            $('#display_phone-error').hide();
        } else {
            $('#display_phone-error').css("display", "block");
            e.preventDefault();
        }
    });

    $('#phone_label').mouseup(function () {
        if ($('.for_phone').prop("checked") == true) {
            $('#display_phone-error').css("display", "block");
        } else if ($('.for_phone').prop("checked") == false) {
            $('#display_phone-error').hide();
        }
    });

    $('#agree_label').mouseup(function () {
        if ($('.for_agree').prop("checked") == true) {
            $('#agree-error').css("display", "block");
        } else if ($('.for_agree').prop("checked") == false) {
            $('#agree-error').hide();
        }
    });
    
    var myarray = [];
    $('.photo-store-btn').click(function(){
        myarray.push($(this).attr("data-image-id"));
        $(".property-hidden").val(myarray);
        $(this).parent('.photo_holder').remove();
    });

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

    //    append upload image div
    $('#addMore').on('click', function (event) {
        var value = parseInt($(".more-option:last").attr('data-value'));
        var copynumber = value + 1;
        var duplic_div = $('#more_image').html();
        html1 = _.template(duplic_div);
        $('.upload-img-area').append(html1({copynum: copynumber}));
        copynumber++;

        $('.delete-image').on('click', function (event) {
            console.log('hi');
            $(this).parent('.new-img-area').remove();
        });
    });

});


google.maps.event.addDomListener(window, 'load', function () {
    var places = new google.maps.places.Autocomplete(document.getElementById('postal_code'));

    places.setComponentRestrictions({'country': ['us']});

    google.maps.event.addListener(places, 'place_changed', function () {

        $('#county').val('');
        $('#postal_code').val('');
        $('#state').val('');
        $('#city').val('');
        $('#townhouse').val('');
        var place = places.getPlace();
        var address = place.formatted_address;
        var latitude = place.geometry.location.lat();
        var longitude = place.geometry.location.lng();
        var mesg = "Address: " + address;
        mesg += "\nLatitude: " + latitude;
        mesg += "\nLongitude: " + longitude;
        $('#latitude').val(latitude);
        $('#longitude').val(longitude);
        $('body').append("<div id='tmpDiv'>" + place.adr_address + "</div>");
        $('#street_address').val($('#tmpDiv').find('span.street-address').text());
        $('#tmpDiv').remove();

        var address_components = place.address_components;
        $.each(address_components, function (index, component, e) {
            var types = component.types;
            $.each(types, function (index, type) {

                if (type == 'locality' || type == 'sublocality_level_1') {
                    $('#city').val(component.long_name);
                }
                if (type == "administrative_area_level_1") {
                    $('#state').val(component.long_name);
                }
                if (type == 'postal_code') {
                    $('#postal_code').val(component.long_name);
                }
                if (type == 'administrative_area_level_2') {
                    $('#county').val(component.long_name);
                }
                if (type == 'street_number') {
                    $('#townhouse').val(component.long_name);
                }
            });
        });
    });
});


</script>
@if (config('access.captcha.registration'))
{!! Captcha::script() !!}
@endif
@endsection