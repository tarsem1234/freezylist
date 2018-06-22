@extends('frontend.layouts.app')

@section ('title', ('Rent'))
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

                        {{ Form::open(['route' => 'frontend.rentStore', 'class' => 'form-horizontal','enctype'=>"multipart/form-data"]) }}

                        {{ Form::hidden('property_type', config('constant.property_type.1')) }}

                        <div class="">
                            <div class="col-md-3 col-lg-3 col-sm-12 col-xs-12">
                                <div class="formField form-group">
                                    <label>Property ID </label>
                                    <input type="text" class="form-control" data-rule-required="true" data-rule-minlength="1" data-msg-required="Please enter property name or ID" id="property_id" name="property_id" readonly="readonly" value="127238" aria-required="true">

                                </div>
                            </div>

                            <div class="col-md-3 col-lg-3 col-sm-12 col-xs-12">
                                <div class="formField form-group">
                                    <label>Zip Code <span style="color: Red;"> * </span></label>
                                    <input type="text" class="form-control" title="country code" name="zip" id="zip" onchange="initMap()" aria-required="true">
                                </div>                  
                            </div>

                            <div class="col-md-3 col-lg-3 col-sm-12 col-xs-12">
                                <div class="formField form-group">
                                    <label>City <span style="color: Red;"> * </span></label>
                                    <input type="text" class="form-control" name="city" id="city" aria-required="true">
                                </div>
                            </div>
                            <div class="col-md-3 col-lg-3 col-sm-12 col-xs-12">
                                <div class="formField form-group">
                                    <label>State <span style="color: Red;"> * </span> </label>
                                    <input type="text" class="form-control" name="state" id="state" aria-required="true">
                                </div>
                            </div>

                            <div class="col-md-3 col-lg-3 col-sm-12 col-xs-12">
                                <div class="formField form-group">
                                    <label>County </label>
                                    <input type="text" class="form-control" name="county" id="county">
                                </div>
                            </div>

                            <div class="col-md-3 col-lg-3 col-sm-12 col-xs-12">
                                <div class="formField form-group">
                                    <label>Townhouse/Apt #  </label>
                                    <input type="text" class="form-control" id="townhouse" name="townhouse" value="" onkeyup="initMap()">
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
                                <div class="formField form-group">
                                    <label>Street Address <span style="color:red"> * (without city/state/zip)</span> :  </label>
                                    <input type="text" class="form-control" data-rule-required="true" data-rule-minlength="1" data-msg-required="Please enter the address" id="street_address" name="street_address" value="" onkeyup="initMap()" aria-required="true">

                                </div>
                            </div>
                        </div>

                        <!----------------------------------------->
             


                            <div class="form-group">                       
                                <div class="col-md-12">
                                    <h4>Are Pets Welcome?</h4>                           
                                    <input type="radio" value="{{ config('constant.pets_welcome.0') }}" id="test1" name="radio-group" name="pets_welcome">
                                    <label for="test1">yes</label>                                                     
                                    <input type="radio" value="{{ config('constant.pets_welcome.0') }}" id="test2" name="radio-group" name="pets_welcome">
                                    <label for="test2">no</label>                          
                                </div><!--col-md-12-->


                                <!----------------------------------------->
                                <!-- <!lease term available>
                                 <div class="col-lg-12 col-md-12">
                                     <h4>Lease Terms Available</h4> 
                                     <div class="col-md-3 col-lg-3 col-sm-6 col-xs-6">
                                         @foreach(config('constant.lease_terms_available') as $lease)
                                         <div class="formField form-group">
                                             <label class="radio-inline">
                                                 <input type="radio" value="{{ $lease }}" name="lease_term"> {{ $lease }}
                                             </label>
                                         </div>
                                         @endforeach
                                     </div>
                                 </div>-->



                                <div class="form-group">                       
                                    <div class="col-md-12">
                                        <h4>LEASE TERMS AVAILABLE</h4>                           
                                        <input type="radio" id="test4" name="radio-group" checked>
                                        <label for="test4">MONTH-TO-MONTH</label>                                                     
                                        <input type="radio" id="test5" name="radio-group">
                                        <label for="test5">< 6 MONTHS</label>
                                        <input type="radio" id="test6" name="radio-group">
                                        <label for="test6">6 - 12 MONTHS</label>
                                        <input type="radio" id="test7" name="radio-group">
                                        <label for="test7">> 1 YEAR</label>
                                    </div><!--col-md-12-->
                                </div>





                                <!----------------------------------------->

                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <h4>Price</h4> 
                                    <div class="">
                                        <div class="formField form-group">
                                            <label>Rent Price $/Month <span style="color: Red;"> * </span> </label>
                                            <input type="text" class="form-control" data-rule-required="true" data-rule-number="true" data-msg-required="Please enter price" data-msg-number="Please enter number only." id="price" name="price" value="" aria-required="true">
                                        </div>
                                    </div>
                                </div>
                                <!------------------------->

                                <div class="">

                                    <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
                                        <div class="formField form-group">
                                            <h4>Photos &amp; Media :</h4> 
                                            <h6>Upload Photo :It's always a good idea to upload photos </h6>

                                            <div class="choose-button">                                         
                                                <input class="files" name="images[]" type="file" data-rule-required="true" data-msg-required="Please select the file for upload" aria-required="true">
                                            </div>

                                            <!--<div class="choose-button">
                                            <label><span style="color: Red;"></span></label>                                           
                                            <input class="files" name="images[]" type="file" data-rule-required="true" data-msg-required="Please select the file for upload" aria-required="true">
                                             </div>-->

                                            <div class="more-button"><label><a href="javascript:void(0);" class="add">Add More</a></label></div>
                                            <div class="contents"></div>
                                            <div class="height10"></div>
                                        </div>
                                    </div>
                                </div>

                                <!--------------------------->
                                <div class="">
                                    <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
                                        <div class="formField form-group">
                                            <label>Virtual Tour URL :  </label>
                                            <input type="text" class="form-control" id="vturl" name="vturl" value="">
                                        </div>
                                    </div>
                                </div>
                                <!--------------------------------->

                                <div class="">
                                    <h4 style="margin-left: 15px;">Home Type</h4> 
                                    <div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
                                        <div class="formField form-group">                                      
                                            <label>Home Type <span style="color: Red;"> * </span>  </label>
                                            <select class="form-control" name="home_type" data-rule-required="true" data-msg-required="Please select home type" id="home_type" aria-required="true">
                                                <option value="">Select</option>
                                                @foreach(config('constant.home_type') as $home)
                                                <option value="{{ $home }}">{{ $home }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
                                        <div class="formField form-group">
                                            <label>Beds <span style="color: Red;"> * </span>  </label>
                                            <select class="form-control" name="beds" data-rule-required="true" data-msg-required="Please select beds" id="beds" aria-required="true">
                                                <option value="">Select</option>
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

                                <!--------------------------------->

                                <div class="">
                                    <div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
                                        <div class="formField form-group">
                                            <label>Baths <span style="color: Red;"> * </span>  </label>
                                            <select class="form-control" name="baths" data-rule-required="true" data-msg-required="Please select baths" id="baths" aria-required="true">
                                                <option value="">Select</option>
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
                                    <div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
                                        <div class="formField form-group">
                                            <label>Plot Size (SqFt) <span style="color: Red;"> * </span>  </label>
                                            <select class="form-control" name="plotsize" data-rule-required="true" data-msg-required="Please select lot size" id="lotsize" aria-required="true">
                                                <option value="">Select</option>
                                                <option value="250">250-500</option>
                                                <option value="500">500-750</option>
                                                <option value="750">750-1000</option>
                                                <option value="1000">1000-1250</option>
                                                <option value="1250">1250-1500</option>
                                                <option value="1500">1500-1750</option>
                                                <option value="1750">1750-2000</option>
                                                <option value="2000">2000-2250</option>
                                                <option value="2250">2250-2500</option>
                                                <option value="2500">2500-2750</option>
                                                <option value="2750">2750-3000</option>
                                                <option value="3000">3000-3250</option>
                                                <option value="3250">3250-3500</option>
                                                <option value="3500">3500-3750</option>
                                                <option value="3750">3750-4000</option>
                                                <option value="4000">4000-4250</option>
                                                <option value="4250">4250-4500</option>
                                                <option value="4500">4500-4750</option>
                                                <option value="4750">4750-5000</option>
                                                <option value="5000">5000+</option>
                                            </select>

                                        </div>
                                    </div>
                                </div>
                                <!--------------------------------->

                                <div class="">

                                    <div class="formField form-group col-lg-12 col-md-12">
                                        <label>Describe your home <span style="color: Red;"> * </span>  </label>
                                        <textarea rows="4" type="text" class="form-control" id="description" data-rule-required="true" data-msg-required="Please enter description" name="description" aria-required="true"></textarea>
                                    </div>

                                </div>

                                <!--------------------------------->

                                <div class="">
                                    <div class="col-md-4 col-lg-4 col-sm-12 col-xs-12">
                                        <div class="formField form-group">
                                            <label>Year Built <span style="color: Red;"> * </span>  </label>
                                            <input type="text" class="form-control" id="builtyear" data-rule-required="true" data-rule-number="true" data-rule-maxlength="4" data-rule-minlength="4" data-msg-required="Please enter built year" data-msg-number="Please enter appropriate year" data-msg-maxlength="Not enter more than 4 digit" data-msg-minlength="Year required 4 digit." value="" name="builtyear" aria-required="true">
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-lg-4 col-sm-12 col-xs-12">
                                        <div class="formField form-group">
                                            <label>Year Updated (If Any) :  </label>
                                            <input type="text" class="form-control" id="updatedyear" data-rule-number="true" data-rule-maxlength="4" data-rule-minlength="4" data-msg-number="Please enter appropriate year" data-msg-maxlength="Not enter more than 4 digit" data-msg-minlength="Year required 4 digit." value="" name="updatedyear">
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-lg-4 col-sm-12 col-xs-12">
                                        <div class="formField form-group">
                                            <label>HOA dues/mo ($) :  </label>
                                            <input type="text" class="form-control" id="hoadues" data-rule-number="true" data-msg-number="Please enter appropriate price." value="" name="hoadues">
                                        </div>
                                    </div>
                                </div>
                                <!--------------------------------->
                     
                        <!-- additional information -->
                        <div class="">
                            <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
                                <h4 style="font-size: 18px">Additional Information</h4>
                                <!--<div class="formField form-group">
                                    @foreach(config('constant.basement') as $base)
                                    <label>{{ $base }}</label>
                                    <input type="radio" name="basement" value="{{ $base }}">
                                    @endforeach
                                </div>-->

                                <div class="form-group">                       
                                    <h4>Basement</h4>                           
                                    <input type="radio" id="test8" name="radio-group">
                                    <label for="test8">FINISHED</label>                                                     
                                    <input type="radio" id="test9" name="radio-group">
                                    <label for="test9">PARTIALLY FINISHED</label>
                                    <input type="radio" id="test10" name="radio-group">
                                    <label for="test10">UNFINISHED</label>
                                    <input type="radio" id="test11" name="radio-group">
                                    <label for="test11">none</label>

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
                                        <input class="styled-checkbox" id="styled{{$cat->name}}{{$key+1}}" type="checkbox" name="additional_information[]" value="{{ $cat->id }}">
                                        <label for="styled{{$cat->name}}{{$key+1}}">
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
                                <input type="text" value="" name="total_rooms" id="total_rooms" class="form-control">
                            </div>
                        </div>

                        <!--------------------------------->


                        <div class="">
                            <div class="col-lg-12">
                                <div class="formField form-group">
                                    <h4>Number of Stories (Basement, 1st Floor, 2nd Floor, 3rd Floor, etc.)? </h4>
                                    <input type="text" id="text-form-input" value="" name="no_of_stories" class="form-control">
                                </div>
                            </div>
                        </div>
                        <!--------------------------------->


                        <div class="">
                            <div class="col-lg-12">
                                <div class="formField form-group">
                                    <h4>Capacity of Garage (1 Car, 2 Car, etc.)? </h4>
                                    <input type="text" id="capacity_of_garage" value="" name="capacity_of_garage" class="form-control">
                                </div>
                            </div>
                        </div>

                        <!--------------------------------->


                        <div class="">
                            <div class="col-lg-12">
                                <div class="formField form-group">
                                    <h4>Additional Features : </h4>
                                    <textarea id="inputEmail3" name="additional_features" class="form-control" type="text" rows="4"></textarea>
                                </div>

                            </div>
                        </div>
                        <!--------------------------------->

                        <div class="">
                            <div class="col-lg-12">
                                <div class="formField form-group">
                                    <h4>School District <span style="color: Red;"> * </span> </h4>
                                    <select class="form-control" name="school_district" data-rule-required="true" id="school_district" aria-required="true">
                                        <option value="">Select School District</option>
                                        <option value="LEEDS CITY">LEEDS CITY</option>
                                    </select>

                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="formField form-group">
                                    <h4>School </h4>
                                    <div class="multiselect">
                                        <div class="selectBox">
                                            <select class="form-control" name="school" data-rule-required="true" id="school" aria-required="true" style="padding:8px">
                                                <option>Select School</option>
                                                <option value="ALA AVENUE MIDDLE SCH">ALA AVENUE MIDDLE SCH</option>
                                            </select>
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
                            <!--<div class="">
                                <div class="formField form-group" id="afererror">
                                    <label class="checkbox-inline">
                                        <input type="checkbox" value="Yes" id="display_phone" name="display_phone">
                                        Please display the phone number in <span class="blue-text">My Account"</span> on my listing. </label>
                                </div>
                            </div>
                            <div class="">
                                <div class="formField form-group" id="afererroragree">
                                    <label class="checkbox-inline">
                                        <input type="checkbox" value="Yes" id="agree" data-rule-required="true" data-msg-required="You must select option" name="agree" aria-required="true">
                                        I agree to the following: (i) <span class="blue-text">I am (or I have authority to act on behalf of) the owner of this home;</span> 
                                        (ii)<span class="blue-text"> I will provide correct information, to the best of my knowledge; </span> 
                                        (iii)<span class="blue-text"> I will not post illegal discriminatory preferences on my listing; and </span> 
                                        (iv) <span class="blue-text">I will comply with the FreezylistTerms of Use. </span> </label>
                                </div>
                            </div>-->

                            <div class="checkbox">
                                <input class="styled-checkbox" id="styled-checkbox-1" type="checkbox" value="value4">
                                <label for="styled-checkbox-1">Please display the phone number in <span class="blue-text">My Account"</span> on my listing. </label></label>
                                <input class="styled-checkbox" id="styled-checkbox-2" type="checkbox" value="value4">
                                <label for="styled-checkbox-2">I agree to the following: (i) <span class="blue-text">I am (or I have authority to act on behalf of) the owner of this home;</span> 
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
    </div><!-- col-md-12 -->
</div><!-- row -->
</div><!-- container-->
</div><!-- register-page-->
@endsection
<script type="javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
@section('after-scripts')
<script>
                                    //var getIndustryService = "{{ route('frontend.businessCreate') }}";
                                    $(document).ready(function () {


                                    });
</script>
<!--<script src="https://maps.googleapis.com/maps/api/js?region=usa&key=AIzaSyC11rgDxrNC5An9e2ez7Exq1v93PMjRSH0&libraries=places" type="text/javascript"></script>
<script>
$(document).on("change", "#fname, #mname, #lname", function () {
var fname = $("#fname").val();
var mname = $("#mname").val();
var lname = $("#lname").val();
$('#signature').val(fname + ' ' + mname + ' ' + lname);
});

google.maps.event.addDomListener(window, 'load', function () {
var places = new google.maps.places.Autocomplete(document.getElementById('postal_code'));
google.maps.event.addListener(places, 'place_changed', function () {
    $('#county').val('');
    $('#postal_code').val('');
    $('#state').val('');
    $('#city').val('');
    var place = places.getPlace();
    var address = place.formatted_address;
    var mesg = "Address: " + address;
    $('#formatted_address').val(address);
    var address_components = place.address_components;
//        console.log(address_components);
    $.each(address_components, function (index, component, e) {
        var types = component.types;
        $.each(types, function (index, type) {

            if (type == 'locality' || type == 'sublocality_level_1') {
                $('#city').val(component.long_name);
            }
            if (type == 'administrative_area_level_1') {
                $('#state').val(component.long_name);
            }
            if (type == 'postal_code') {
                $('#postal_code').val(component.long_name);
            }
            if (type == 'administrative_area_level_2') {
                $('#county').val(component.long_name);
            }
        });
    });
});
});
</script>-->
@if (config('access.captcha.registration'))
{!! Captcha::script() !!}
@endif
@endsection