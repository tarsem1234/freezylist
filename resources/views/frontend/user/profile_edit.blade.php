@extends('frontend.layouts.app')
@section ('title', ('User-Profile'))
@section('after-styles')
{{ Html::style(mix('css/profile-edit.css')) }}
{{ Html::style(mix('css/dashboard.css')) }}
<style>
    .panel {
        margin: 10px 0px 0px ! important;
        border:0px ! important;
    }
    #editprofile{ font-weight: bold;color: #000;}
</style>
@endsection 
@section('content')
{{-- dd($user->toArray()) --}}


<div class="col-md-12 col-xs-12 col-lg-12 col-sm-12" id="myprofile-text">
    @if(isset($user->user_profile))
    <h4></h4>
    @endif
    @if(isset($user->business_profile))
    <h4>Edit Business Profile</h4>
    @endif
</div>



<div class="dashboard-page profile-view">    
    <div class="container">
        <div class="row content">
            @include('frontend.includes.sidebar')
            <div class="row col-md-9 col-sm-8">
                <div class="register-page">
                    <div class="right-dashboard-div">
                        <div class="profile right-dashboard-div-text">
                            <div class="panel panel-default">
                                <div class="panel-heading"><span class="black-text">Edit</span>Profile</div>
                                <div class="panel-body">
                                    <div id="profile-pic-box">              <!-- Open Display Profile Image -->
                                        <div class="row" id="preview">
                                            @if($user->image)
                                            <img src="{{ asset('storage'.'/'. $user->image )}}" class='img-responsive'alt="profile photo" class="preview">
                                            @else
                                            <img src="http://www.freezylist.com/img/nophoto.jpg" class='img-responsive' alt="profile photo" class="preview">
                                            @endif
                                        </div>

                                        @if($user->image)
                                        <button id="previewButton" type="submit" class="btn btn-default" >Change</button><br>
                                        @else
                                        <button id="previewButton" type="submit" class="btn btn-default" >Upload</button><br>
                                        @endif

                                        <div id="target" style="display:none;" class="row">
                                            <form id="imageform" method="post" files="true" enctype="multipart/form-data" action="{{ route('frontend.profile.image') }}">
                                                <div class="form-group">
                                                    <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
                                                        <input type="file" name="profile_image" id="profile_image" class="form-button">
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>                                  <!-- Close Display Profile Image -->

                                    {{ Form::open(['route' => ['frontend.profileUpdateSave'], 'class' => 'form-horizontal', 'role' => 'form', 'method' => 'post']) }}
                                    @if($user->user_profile)
                                    {{ Form::hidden('user_type', config('constant.user_type.3')) }}
                                    @endif
                                    @if($user->business_profile)
                                    {{ Form::hidden('user_type', config('constant.user_type.2')) }}
                                    @endif
                                    @if($user->user_profile)
                                    <div class="form-group">
                                        <label for="inputEmail3" class="control-label">Name</label>
                                        <div class="">
                                            <input type="text" class="form-control" data-rule-required="true" data-msg-required="Please enter the name" data-rule-minlength="1" id="name" name="name" value="{{ $user->user_profile->full_name }}" aria-required="true">
                                        </div>
                                    </div>
                                    @endif
                                    @if($user->business_profile)
                                    <div class="form-group">
                                        <label for="inputEmail3" class=" control-label">Company Name</label>
                                        <div class="">
                                            <input type="text" class="form-control" data-rule-required="true" id="bcompany" name="company_name" value="{{ $user->business_profile->company_name }}" aria-required="true">
                                        </div>

                                    </div>
                                    @endif
                                    <div class="form-group">
                                        <label for="inputEmail3" class=" control-label">Email</label>
                                        <div class="">
                                            <input type="text" class="form-control" id="email" data-rule-required="true" data-rule-email="true" data-msg-required="Please enter email" name="email" value="{{ $user->email }}" readonly="readonly" aria-required="true">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="inputEmail3" class=" control-label">New Password (optional)</label>
                                        <div class="">
                                            <input type="password" class="form-control" id="npassword" data-rule-minlength="5" data-rule-maxlength="20" data-msg-required="Please enter password" name="password" value="">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="inputEmail3" class=" control-label">Confirm Password (optional)</label>
                                        <div class="">
                                            <input type="password" class="form-control" id="ncpassword" data-rule-minlength="5" data-rule-maxlength="20" data-rule-equalto="#npassword" data-msg-equalto="Password and confirm password fields do not match" data-msg-required="Please confirm password" name="password_confirmation" value="">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="inputEmail3" class=" control-label">Zip Code</label>
                                        <div class="">
                                            {{ Form::number('zip_code', $user->zip_code, ['id' => 'postal_code', 'class' => 'form-control', 'placeholder' => 'Zip Code']) }}
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="inputEmail3" class=" control-label">State</label>
                                        <div class="">
                                            {{ Form::text('state', $state->state, ['id' => 'state', 'class' => 'form-control','readonly'=>"readonly", 'aria-invalid'=>"false" ]) }}
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="inputEmail3" class=" control-label">County</label>
                                        <div class="">
                                            {{ Form::text('county', $user->county, ['id' => 'county', 'class' => 'form-control','readonly'=>"readonly", 'aria-invalid'=>"false" ]) }}
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="inputEmail3" class=" control-label">City</label>
                                        <div class="">
                                            {{ Form::text('city', $user->city, ['id' => 'city', 'class' => 'form-control','readonly'=>"readonly", 'aria-invalid'=>"false" ]) }}
                                        </div>
                                    </div>
                                    @if(isset($user->user_profile->address))
                                    <div class="form-group">
                                        <label for="inputEmail3" class=" control-label">Address</label>
                                        <div class="">
                                            {{ Form::textarea('address', $user->user_profile->address, ['id'=>'formatted_address','cols'=>'10','style'=>'width: 100%','class' => 'form-control','readonly'=>"readonly", 'aria-invalid'=>"false"]) }}
                                        </div>
                                    </div>
                                    @endif
                                    @if(isset($user->business_profile))
                                    <div class="form-group">
                                        <label for="inputEmail3" class=" control-label">Company Address</label>
                                        <div class="">
                                            <input type="text" class="form-control" data-rule-required="true" data-msg-required="Please enter address" id="company_address" name="company_address" value="{{ $user->business_profile->company_address }}" aria-required="true">
                                        </div>
                                    </div>
                                    @endif
                                    @if(isset($user->business_profile))
                                    <div class="form-group">
                                        <label for="inputEmail3" class=" control-label">Company Website</label>
                                        <div class="">
                                            <input type="text" class="form-control" id="burl" name="company_website" value="{{ $user->business_profile->company_website }}">
                                        </div>
                                    </div>
                                    @endif
                                    <div class="form-group">
                                        <label for="inputEmail3" class=" control-label">Phone</label>
                                        <div class="">
                                            <input type="text" class="form-control" id="phone" data-rule-required="true" data-rule-number="true" data-rule-minlength="10" data-rule-maxlength="10" data-msg-minlength="Keep typing, minimum 10 digits required" data-msg-required="Please enter phone number" name="phone_no" value="{{ $user->phone_no }}" aria-required="true">
                                        </div>
                                    </div>

                                    @if(isset($user->business_profile))
                                    <div class="form-group">
                                        <label for="inputEmail3" class=" control-label">Industry:</label>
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
                                        <label for="inputEmail3" class=" control-label">Services:</label>
                                        <div class="" id="businesssignup-checkbox">
                                            <div id="afererror">
                                                <div class="selectBox">
                                                    <select style="padding:8px">
                                                        <option disabled="disabled" selected="" hidden="">Select Service</option>
                                                    </select>
                                                    <div class="overSelect"></div>
                                                </div>
                                                <div id="services-checkboxes" style="padding: 2px 0 0 15px; display: block; border: 1px #999 solid;">
                                                    @foreach($industry->services as $service)
                                                    <div class="service-checkbox"style="padding: 8px; display: block;">
                                                        <input type="checkbox" name="services[]" value="{{ $service->id }}"> {{ $service->service }}
                                                    </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="inputEmail3" class=" col-xs-12 control-label">Area of service:</label>
                                        <div class="">
                                            <select id="barea" name="area_of_service" class="form-control valid">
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
                                            <p style="padding-top: 0px;">(Pleaseenter your full name as it appears on your drivers license - will be used in Official Contracts)</p                                                                                                                                      >
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="col-sm-12 col-xs-12">  
                                            <div class="row"> 
                                                <label for="inputEmail3" class="control-label"><span class="left-text">Full (Legal) Name:</span></label>
                                            </div>
                                        </div>
                                        <div class="row"> 
                                            <div class="col-sm-4 col-xs-12">
                                                <input type="text" class="form-control" id="fname" data-rule-required="true" data-msg-required="Enter first name" name="first_name" value="{{ $user->user_profile->first_name }}"  aria-required="true">
                                            </div>
                                            <div class="col-sm-4 col-xs-12">
                                                <input type="text" class="form-control" id="mname" name="middle_name" data-rule-required="true" data-msg-required="Enter middle name" value="{{ $user->user_profile->middle_name }}" aria-required="true">
                                            </div>
                                            <div class="col-sm-4 col-xs-12">
                                                <input type="text" class="form-control" id="lname" name="last_name" data-rule-required="true" data-msg-required="Enter last name" value="{{ $user->user_profile->last_name }}" aria-required="true">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="inputEmail3" class="control-label">Signature:</label>
                                        <div class="">
                                            <input type="text" class="form-control valid" name="electronic_signature" id="signature" style="color: #ff0000; font-size: 18px; font-family: Segoe Script;" readonly="readonly" value="{{ $user->user_profile->electronic_signature}}" aria-invalid="false">
                                        </div>
                                    </div>
                                    @endif

                                    <div class="form-group">
                                        <div class="text-center">
                                            <input type="submit" class="btn btn-default" name="submit" id="inputbutton" value="Update">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <div class="text-center">
                                            <a href="{{ route('frontend.user.dashboard') }}" class="buttonfie">Cancel</a>
                                        </div>
                                    </div>
                                    {{ Form::close() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div><!--col-9-->
        </div><!--row-->
    </div><!--container-->
</div><!--dashboard-->




<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyC11rgDxrNC5An9e2ez7Exq1v93PMjRSH0&libraries=places" type="text/javascript"></script>
@endsection
@section('after-scripts')
<script>

$(document).ready(function () {
    $('#previewButton').on('click', function () {
        $('#target').show();
    });
    $('#profile_image').on('change', function (e) {
        e.preventDefault();
        $("#preview").html('');
        $("#preview").html('<img src="loader.gif" alt="Uploading...."/>');
        var url = $("#imageform").attr('action');
        console.log(url);
        $.ajax({
            type: "POST",
            url: url,
            data: new FormData($('#imageform')[0]),
            processData: false,
            contentType: false,
            success: function (response) {
                $("#preview").html("<img class='img-responsive' src='{{ asset('storage')}}/" + response.imageName + "'/>");
                $("#profile_image").css('display', 'none');
            },
            error: function (error) {
            }
        });
    });
    $('#signature').val($("#fname").val() + ' ' + $("#mname").val() + ' ' + $("#lname").val());

    $(document).on("change", "#fname, #mname, #lname", function () {
        var fname = $("#fname").val();
        var mname = $("#mname").val();
        var lname = $("#lname").val();
        $('#signature').val(fname + ' ' + mname + ' ' + lname);
    });
});
$(document).ready(function () {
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
        var latitude = place.geometry.location.lat();
        var longitude = place.geometry.location.lng();
        var mesg = "Address: " + address;
        mesg += "\nLatitude: " + latitude;
        mesg += "\nLongitude: " + longitude;
        $('#latitude').val(latitude);
        $('#longitude').val(longitude);
        $('#formatted_address').val(address);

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
    });
});
</script>
</div>
@endsection