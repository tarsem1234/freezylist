@extends('frontend.layouts.app')
@section ('title', ('User-Profile'))
@section('after-styles')
{{ Html::style(mix('css/dashboard.css')) }} 
<style>#editprofile{ font-weight: bold;color: #000;}</style>
@endsection 
@section('content')
<div class="dashboard-page profile-view edit-rofile-page">    
    <div class="container">
        <div class="content">
            @include('frontend.includes.sidebar')
            <div class="col-md-9 col-sm-8">
                <div class="right-dashboard-div">
                    <div class="profile right-dashboard-div-text register-page">
                        <h4>Edit Profile</h4>
                        <div class="col-lg-12">
                            <div id="profile-pic-box">              <!-- Open Display Profile Image -->
                                <div class="row">    
                                    <div id="preview" class="change-pic"> 
                                        @if($user->image)
                                        <img src="{{ asset('storage/profile_images/'. Auth::id() . '/' . $user->image )}}" class='img-responsive'alt="profile photo" class="preview">
                                        @else
                                        <img src="http://www.freezylist.com/img/nophoto.jpg" class='img-responsive' alt="profile photo" class="preview">
                                        @endif
                                        <div class="change-pic-button">
                                            @if($user->image)
                                            <button id="previewButton"  class="pic-button" type="submit" class="text-center"> <span><i class="fa fas fa-pencil" aria-hidden="true"></i></span></button><br>
                                            @else
                                            <button id="previewButton" class="pic-button"  type="submit" class="text-center" ><span><i class="fa fas fa-pencil" aria-hidden="true"></i></span></button><br>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div id="target" style="display:none;" class="row mr-top">
                                    <form id="imageform" method="post" files="true" enctype="multipart/form-data" action="{{ route('frontend.profile.image') }}">
                                        <div class="form-group  file-upload">
                                            <div class="image-holder-col">
                                                <div class="new-img-area file-upload">
                                                    <input class="form-control more-option files" id="profile_image" type="file" name="profile_image" aria-required="true" />
                                                    <div class="file-upload__input">Browse</div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div> 
                                <div class="hidden" id="image-response"></div>
                            </div>                                  <!-- Close Display Profile Image -->
                            {{ Form::open(['route' => ['frontend.profileUpdateSave'], 'class' => 'form-horizontal update-form', 'role' => 'form', 'method' => 'post']) }}
                            @if($user->user_profile)
                            {{ Form::hidden('user_type', config('constant.user_type.3')) }}
                            @endif
                            @if($user->business_profile)
                            {{ Form::hidden('user_type', config('constant.user_type.2')) }} 
                            @endif
                            @if($user->user_profile)
                            <div class="form-group">
                                <h4 class="control-label">Name</h4>
                                <div class="">
                                    <input type="text" class="form-control" data-rule-required="true" data-msg-required="Please enter the name" minlength="1" maxlength="50" id="name" name="name" value="{{ $user->user_profile->full_name }}" aria-required="true">
                                </div>
                            </div>
                            @endif
                            @if($user->business_profile)
                            <div class="form-group">
                                <h4 class="control-label">Company Name</h4>
                                <div class="">
                                    <input type="text" class="form-control" data-rule-required="true" id="bcompany" name="company_name" value="{{ $user->business_profile->company_name }}" aria-required="true">
                                </div>

                            </div>
                            @endif
                            <div class="form-group">
                                <h4 class="control-label">Email</h4>
                                <div class="">
                                    <input type="text" class="form-control" id="email" data-rule-required="true" data-rule-email="true" data-msg-required="Please enter email" name="email" value="{{ $user->email }}" readonly="readonly" aria-required="true">
                                </div>
                            </div>
                            <div class="form-group">
                                <h4 class="control-label">New Password (optional)</h4>
                                <div class="">
                                    <input type="password" class="form-control" id="npassword" data-rule-minlength="5" data-rule-maxlength="20" data-msg-required="Please enter password" name="password" value="">
                                </div>
                            </div>
                            <div class="form-group">
                                <h4 class="control-label">Confirm Password</h4>
                                <div class="">
                                    <input type="password" class="form-control" id="ncpassword" data-rule-minlength="5" data-rule-maxlength="20" data-rule-equalto="#npassword" data-msg-equalto="Please enter the same password as above" data-msg-required="Please confirm password" name="password_confirmation" value="">
                                </div>
                            </div>
                            <div class="form-group">
                                <h4 class="control-label">Zip Code</h4>
                                <div class="">
                                    {{ Form::number('zip_code', $user->zip_code??"", ['id' => 'postal_code', 'class' => 'form-control', 'placeholder' => 'Zip Code', 'required'=>'true' ]) }}
                                </div>
                            </div>
                            <div class="form-group">
                                <h4 class="control-label">State</h4>
                                <div class="">
                                    {{ Form::text('state', $state->state??"", ['id' => 'state', 'class' => 'form-control','readonly'=>"readonly", 'aria-invalid'=>"false" ]) }}
                                </div>
                            </div>
                            <div class="form-group">
                                <h4 class="control-label">County</h4>
                                <div class="">
                                    {{-- Form::text('county', $user->county??"", ['id' => 'county', 'class' => 'form-control','readonly'=>"readonly", 'aria-invalid'=>"false" ]) --}}
                                    <select id="county" class="form-control not-allow"name="county" aria-required="true" data-get_counties="{{route('frontend.getCounties')}}">
                                        <option value="" >Select County</option>
                                        <?php if(isset($counties) && count($counties) > 0){
                                            foreach($counties as $count){ ?>
                                            <option value="{{$count->county}}" <?=(isset($user->county) and $user->county == $count->county) ? "selected='selected'" :"" ?>>{{$count->county}}</option>
                                        <?php } } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <h4 class="control-label">City</h4>
                                <div class="">
                                    {{ Form::text('city', $user->city??"", ['id' => 'city', 'class' => 'form-control','readonly'=>"readonly", 'aria-invalid'=>"false" ]) }}
                                </div>
                            </div>
                            @if(isset($user->user_profile->address))
                            <div class="form-group">
                                <h4 class=" control-label">Address</h4>
                                <div class="">
                                    {{ Form::textarea('address', $user->user_profile->address??"", ['id'=>'formatted_address','cols'=>'10','style'=>'width: 100%','class' => 'form-control text-height', 'aria-invalid'=>"false"]) }}
                                </div>
                            </div>
                            @endif
                            @if(isset($user->business_profile))
                            <div class="form-group">
                                <h4 class="control-label">Company Address</h4>
                                <div class="">
                                    <input type="text" class="form-control" data-rule-required="true" data-msg-required="Please enter address" id="company_address" name="company_address" value="{{ $user->business_profile->company_address }}" aria-required="true">
                                </div>
                            </div>
                            @endif
                            @if(isset($user->business_profile))
                            <div class="form-group">
                                <h4  class="control-label">Company Website</h4>
                                <div class="">
                                    <input type="text" class="form-control" id="burl" name="company_website" value="{{ $user->business_profile->company_website }}">
                                </div>
                            </div>
                            @endif
                            <div class="form-group">
                                <h4 class="control-label">Phone</h4>
                                <div class="">
                                    <input type="number" class="form-control" id="phone" data-rule-required="true" data-rule-number="true" data-rule-minlength="10" data-rule-maxlength="10" data-msg-minlength="Keep typing, minimum 10 digits required" data-msg-required="Please enter phone number" name="phone_no" value="{{ $user->phone_no }}" aria-required="true">
                                </div>
                            </div>
                            @if(isset($user->business_profile))
                            <div class="form-group">
                                <h4 class="control-label">Industry:</h4>
                                <div class="">
                                    <select class="form-control valid" name="industry" id="industry">
                                        <option value="{{ $industry->id }}">{{ $industry->industry }}</option>
                                        @foreach($allIndustries as $inds)
                                        <option id="" value="{{ $inds->id }}">{{ $inds->industry }}</option>;
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <h4 class="control-label">Services:</h4>
                                <div class="" id="businesssignup-checkbox">
                                    <div id="afererror">
                                        <div class="selectBox">
                                            <select class="form-control">
                                                <option disabled="disabled" selected="" hidden="">Select Service</option>
                                            </select>
                                            <div class="overSelect"></div>
                                        </div>
                                        <div id="services-checkboxes" class="">
                                            @foreach($industry->services as $service)
                                            <div class="service-checkbox" style="display: block;">
                                                <input class="styled-checkbox" type="checkbox" name="services[]" value="{{ $service->id }}"> {{ $service->service }}
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class=" col-xs-12 control-label">Area of service:</label>
                                <div class="">
                                    <select class="form-control" id="barea" name="area_of_service" class="form-control valid">
                                        <option value="{{ $user->business_profile->area_of_service }}" selected="selected">{{ config('constant.area_of_service.'.$user->business_profile->area_of_service) }}</option>
                                        @foreach(config('constant.area_of_service') as $area)
                                        <option value="{{ $area }}">{{ $area }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            @endif

                            @if(isset($user->user_profile))
                            <div class="form-group">
                                <div class="">
                                    <div class="checkbox">
                                        <h4>Interests</h4>
                                        @foreach(config('constant.interests') as $key=>$interest)
                                        <input class="styled-checkbox" name="interest[]" id="styled-checkbox{{$key+1}}" type="checkbox"
                                        <?php
                                        foreach ($user->user_profile->user_interests as $savedInterest) {
                                            if ($key == $savedInterest->interest_type) {
                                                ?> checked="checked" <?php
                                                   }
                                               }
                                               ?>value="{{$interest}}">
                                        <label for="styled-checkbox{{$key+1}}">{{$interest}}</label>
                                        @endforeach
                                    </div>
                                </div><!--col-md-12-->
                            </div><!--form-group-->
                            <div class="form-group">
                                <div class="">
                                    <h4>Share Profile </h4>
                                    @foreach(config('constant.share_profile') as $key=>$share)
                                    <input type="radio" id="share{{$key+1}}" name="share_profile" <?php
                                    if ($key == $user->user_profile->share_profile) {
                                        ?> checked="checked" <?php } ?> value="{{$share}}">
                                    <label for="share{{$key+1}}">{{$share}}</label>
                                    @endforeach
                                </div><!--col-md-12-->
                            </div>

                            <div class="form-group">
                                <div class="">
                                    <h4>Loan Status </h4>
                                    @foreach(config('constant.loan_status') as $key=>$status)
                                    <input type="radio" id="status{{$key+1}}" name="loan_status" <?php
                                    if ($key == $user->user_profile->loan_status) {
                                        ?> checked="checked" <?php } ?>   value="{{$status}}">
                                    <label for="status{{$key+1}}">Not approved</label>
                                    @endforeach
                                </div><!--col-md-12-->
                            </div>

                            <div class="form-group">
                                <div class="">
                                    <p class="no-padding">(Please enter your full name as it appears on your drivers license - will be used in Official Contracts)</p                                                                                                                                      >
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="col-sm-12 col-xs-12">  
                                    <div class="row"> 
                                        <h4 for="inputEmail3" class="control-label"><span class="left-text">Full (Legal) Name:</span></h4>
                                    </div>
                                </div>
                                <div class="row"> 
                                    <div class="col-sm-4 col-xs-12">
                                        <input type="text" class="form-control" id="fname" maxlength="50" minlength="1" data-rule-required="true" data-msg-required="Enter first name" name="first_name" value="{{ $user->user_profile->first_name }}"  aria-required="true">
                                    </div>
                                    <div class="col-sm-4 col-xs-12">
                                        <input type="text" class="form-control" id="mname"  maxlength="50" minlength="1" name="middle_name" data-rule-required="true" data-msg-required="Enter middle name" value="{{ $user->user_profile->middle_name }}" aria-required="true">
                                    </div>
                                    <div class="col-sm-4 col-xs-12">
                                        <input type="text" class="form-control" id="lname" name="last_name" data-rule-required="true"  maxlength="50" minlength="1" data-msg-required="Enter last name" value="{{ $user->user_profile->last_name }}" aria-required="true">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <h4 for="inputEmail3" class="control-label">Signature:</h4>
                                <div class="">
                                    <input type="text" class="form-control valid" name="electronic_signature" id="signature" readonly="readonly" value="{{ $user->user_profile->electronic_signature}}" aria-invalid="false">
                                </div>
                            </div>
                            @endif
                            <div class="form-group btns-green-blue">
                                <div class="text-center">
                                    <input type="submit" class="button btn btn-green" name="submit" id="inputbutton" value="Update">
                                    <a href="{{ route('frontend.user.dashboard') }}" class="btn btn-blue">Cancel</a>
                                </div>
                            </div>
                            {{ Form::close() }}                            
                        </div> 
                    </div>
                </div>
            </div<!--right-dashboard-div-->
        </div><!--col-9-->
    </div><!--row-->
</div><!--container-->
</div><!--dashboard-->

<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyC11rgDxrNC5An9e2ez7Exq1v93PMjRSH0&libraries=places" type="text/javascript"></script>
@endsection
@section('after-scripts')
<script>
$('select').select2();
$(document).ready(function () {
    $('.update-form').validate();
    $('#previewButton').on('click', function () {
        $('#target').show();
    });
    $('#profile_image').on('change', function (e) {
//        var image = $('#profile_image').val();
        if(!$('#profile_image').val()){
            
        } else {
            e.preventDefault();
//            $("#preview").html('<i class="fa fa-spin fa-spinner fa-4x"></i>');
            var url = $("#imageform").attr('action');
            $("#image-response").removeClass().addClass('hidden');
            $.ajax({
                type: "POST",
                url: url,
                data: new FormData($('#imageform')[0]),
                processData: false,
                contentType: false,
                success: function (response) {
                    $('.alert-success').fadeIn('fast');
                    $("#preview").html("<img class='img-responsive' src='{{ asset('storage/profile_images')}}/"+ "{{Auth::id()}}/" + response.imageName + "'/>"
                    + "<div class='change-pic-button'>\n\
                    <button id='previewButton' class='pic-button' type='submit'> \n\
                    <span><i class='fa fas fa-pencil' aria-hidden='true'></i></span></button><br></div>");
                    $("#profile_image",".file-upload__input").css('display', 'none');
                    $("#image-response").text("Image updated successfully!!").addClass('alert alert-success').removeClass('hidden');
                    setTimeout(function () {
                        $('.alert-success').fadeOut('fast');
                    }, 4000);
                },
                error: function (error) {
                    $('.alert-danger').fadeIn('fast');
                    $("#image-response").text(error.responseJSON.profile_image.join("<br>")).addClass('alert alert-danger').removeClass('hidden');
                    setTimeout(function () {
                        $('.alert-danger').fadeOut('fast');
                    }, 4000);
                }
            });
        }
    });
    $('#signature').val($("#fname").val() + ' ' + $("#mname").val() + ' ' + $("#lname").val());

    $(document).on("change", "#fname, #mname, #lname", function () {
        var fname = $("#fname").val();
        var mname = $("#mname").val();
        var lname = $("#lname").val();
        $('#signature').val(fname + ' ' + mname + ' ' + lname);
    });

    $("#industry").change(function (e) {
        e.preventDefault();
        var $this = $(this);
        $.ajax({
            type: "get",
            url: "{{ route('frontend.businessServices') }}",
            data: {
                industry_id: parseInt($this.val()),
            },
            success: function (response) {
                $('#services-checkboxes .service-checkbox').remove();
                $('#services-checkboxes').append(response.services);
            },
            error: function (error) {
            }
        });
    });
    $("#postal_code").change(function () {
        $("#formatted_address").val('');
    });
});
google.maps.event.addDomListener(window, 'load', function () {
    var place_loc = document.getElementById('postal_code');
    var options = {
        componentRestrictions: {'country': 'us'},
        types: ['(regions)'] // (cities)
    };
    var places = new google.maps.places.Autocomplete(place_loc, options);
    google.maps.event.addListener(places, 'place_changed', function () {
        $('#county').val('');
        $('#postal_code').val('');
        $('#state').val('');
        $('#city').val('');
        var place = places.getPlace();
        var address = place.formatted_address;
        var latitude = place.geometry.location.lat();
        var longitude = place.geometry.location.lng();
        var mesg = "Address: " + address;
        mesg += "\nLatitude: " + latitude;
        mesg += "\nLongitude: " + longitude;
        $('#latitude').val(latitude);
        $('#longitude').val(longitude);
        var address_components = place.address_components;
        //            console.log(place);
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
            });
        });

        // if county empty then remove class disable code
        if ($("#county").val() === "") {
            console.log("empty");
            $("#county").removeAttr("readonly");
        } else if ($("#county").val() !== "") {
            console.log("ne");
            $("#county").attr("readonly", "readonly");
        }
        ;
    });
});
$(document).on('click', '.file-upload__input', function () {
    $(this).prev('.files').trigger('click');
});
</script>
@endsection