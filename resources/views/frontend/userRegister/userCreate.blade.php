@extends('frontend.layouts.app')
@section('title', app_name() . ' | User')
@section('after-styles')
{{ Html::style(mix('css/profile-edit.css')) }}
{{ Html::style(mix('css/dashboard.css')) }}
@endsection 
@section('content')

<style>
    .user-captcha {
        margin-bottom: 20px;
        float: left;
        width: 100%;
    }
</style>

<div class="login-page register-page contact-page">    
    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12">
                <div class="row">
                    <div class="contact-banner">
                        <div class="text">User</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-md-offset-3">
        <div class="panel panel-default">
            <!--<div class="panel-heading">User</div>-->
            <div class="panel-body">
                {{ Form::open(['route' => 'frontend.userStore', 'class' => 'form-horizontal', 'id'=>'userSignUp']) }}
                {{ Form::hidden('user_type', config('constant.user_type.3')) }}
                <div class="form-group">
                    <div class="col-md-12">
                        {{ Form::text('name', null, ['class' => 'form-control',  'autofocus' => 'autofocus', 'required'=>true, 'placeholder' => trans('validation.attributes.frontend.name')]) }}
                    </div><!--col-md-6-->
                </div><!--form-group-->
                <div class="form-group">
                    <div class="col-md-12">
                        <?php if (isset($user)) { ?>
                            <input type="hidden" name="savedTime" value="{{ $user->created_at }}">
                            <input type="hidden" name="code" value="{{ $user->confirmation_code }}">
                            {{ Form::email('email', $user->email, ['class' => 'form-control','readonly', 'placeholder' => trans('validation.attributes.frontend.email'), 'required'=>true ]) }}
                        <?php } else { ?>
                            {{ Form::email('email', null, ['class' => 'form-control', 'placeholder' => trans('validation.attributes.frontend.email'), 'required'=>true ]) }}
                        <?php } ?>
                    </div><!--col-md-6-->
                </div><!--form-group-->               
                <div class="form-group">
                    <div class="col-md-12">
                        {{ Form::password('password', ['class' => 'form-control', 'id' => 'user_password' , 'autofocus' => 'autofocus', 'placeholder' => 'Password', 'required'=>true ]) }}
                    </div><!--col-md-6-->
                </div><!--form-group-->               
                <div class="form-group">
                    <div class="col-md-12">
                        {{ Form::password('password_confirmation', ['class' => 'form-control',  'autofocus' => 'autofocus', 'placeholder' => 'Verify Password', 'required'=>true]) }}
                    </div><!--col-md-6-->
                </div><!--form-group-->                                             
                <div class="form-group">
                    <div class="col-md-12">
                        {{ Form::number('zip_code', '', ['id' => 'postal_code', 'class' => 'form-control', 'min="0"', 'placeholder' => 'Zip Code', 'required'=>true ]) }}
                    </div><!--col-md-6-->
                </div><!--form-group-->
                <div class="form-group">
                    <div class="col-md-12">
                        {{ Form::text('state', null, ['id' => 'state', 'class' => 'form-control not-allow', 'placeholder' => 'State' ]) }}
                    </div><!--col-md-6-->
                </div><!--form-group-->
                <div class="form-group">
                    <div class="col-md-12">
                        {{ Form::text('county', null, ['id'=>'county','class' => 'form-control not-allow', 'placeholder' => 'County' ]) }}
                    </div><!--col-md-6-->
                </div><!--form-group-->
                <div class="form-group">
                    <div class="col-md-12">
                        {{ Form::text('city', null, ['id' => 'city', 'class' => 'form-control not-allow', 'placeholder' => 'City' ]) }}
                    </div><!--col-md-6-->
                </div><!--form-group-->
                <div class="form-group">
                    <div class="col-md-12">
                        {{ Form::textarea('address', null, ['id'=>'formatted_address', 'class' => 'form-control', 'placeholder' => 'Address' ]) }}
                    </div><!--col-md-6-->
                </div><!--form-group-->
                <div class="form-group">
                    <div class="col-md-12">
                        {{ Form::number('phone_no',  '',['class' => 'form-control', 'min="0"', 'placeholder' => 'Phone No', 'required'=>true]) }}
                    </div><!--col-md-6-->
                </div><!--form-group-->
                <!--                <div class="form-group">
                                    {{ Form::label('Share Profile', 'Share Profile', ['class' => 'col-md-12 control-label']) }}
                                    <div class="col-md-12">
                                        {{ Form::radio('share_profile', config('constant.share_profile.1'), true, ['class' => 'field']) }}
                                        {{ Form::radio('share_profile', config('constant.share_profile.0'), null, ['class' => 'field']) }}
                                    </div>col-md-6
                                </div>form-group
                                <div class="form-group">
                                    {{ Form::label('Loan Status', 'Loan Status', ['class' => 'col-md-12 control-label']) }}
                                    <div class="col-md-12">
                                        {{ Form::radio('loan_status', config('constant.loan_status.0'), true, ['class' => 'field']) }}
                                        {{ Form::radio('loan_status', config('constant.loan_status.1'), null, ['class' => 'field']) }}
                                        {{ Form::radio('loan_status', config('constant.loan_status.2'), null, ['class' => 'field']) }}
                                    </div>col-md-6
                                </div>form-group
                                <div class="form-group">
                                    {{ Form::label('Interests', 'Interests', ['class' => 'col-md-12 control-label']) }}
                                    <div class="col-md-12">
                                        {{ Form::checkbox('interest[]', config('constant.interests.0'), null, ['class' => 'field']) }}
                                        {{ Form::checkbox('interest[]', config('constant.interests.1'), null, ['class' => 'field']) }}
                                        {{ Form::checkbox('interest[]', config('constant.interests.2'), null, ['class' => 'field']) }}
                                        {{ Form::checkbox('interest[]', config('constant.interests.3'), null, ['class' => 'field']) }}
                                        {{ Form::checkbox('interest[]', config('constant.interests.4'), null, ['class' => 'field']) }}
                                    </div>col-md-6
                                </div>form-group
                                <div class="form-group">
                                    {{ Form::label('Full (Legal) Name', 'Full (Legal) Name', ['class' => 'col-md-12 control-label']) }}
                                    <div class="col-md-12">
                                        {{ Form::text('first_name', null, ['id'=>'fname', 'class' => 'form-control', 'placeholder' => 'First Name']) }}
                                        {{ Form::text('middle_name', null, ['id'=>'mname', 'class' => 'form-control', 'placeholder' => 'Middle Name']) }}
                                        {{ Form::text('last_name', null, ['id'=>'lname', 'class' => 'form-control', 'placeholder' => 'Last Name']) }}
                                    </div>col-md-6
                                </div>form-group
                                <div class="form-group">
                                    <label for="inputEmail3" class="col-md-12 control-label">Signature:</label>
                                    <div class="col-md-12">
                                        <input type="text" class="form-control" name="electronic_signature" id="signature" style="color: #ff0000; font-size: 18px; font-family: Segoe Script;" readonly="readonly" value="">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="col-md-12">
                                        {{ Form::submit(trans('labels.frontend.contact.button'), ['class' => 'btn btn-primary pull-right']) }}
                                    </div>col-md-6
                                </div>form-group-->
                <div class="form-group">
                    <div class="col-md-12">
                        <div class="checkbox">
                            <h4>Interests</h4>
                            @foreach(config('constant.interests') as $key=>$interest)
                            <input class="styled-checkbox" name="interest[]" id="styled-checkbox{{$key+1}}" type="checkbox" value="{{$interest}}">
                            <label for="styled-checkbox{{$key+1}}">{{$interest}}</label>
                            @endforeach
                        </div>
                    </div><!--col-md-12-->
                </div><!--form-group-->
                <div class="form-group">
                    <div class="col-md-12">
                        <h4>Share Profile </h4>
                        @foreach(config('constant.share_profile') as $key=>$share)
                        <input type="radio" id="share{{$key+1}}" name="share_profile" value="{{$share}}">
                        <label for="share{{$key+1}}">{{$share}}</label>
                        @endforeach
                    </div><!--col-md-12-->
                </div>
                <div class="form-group">
                    <div class="col-md-12">
                        <h4>Loan Status </h4>
                        @foreach(config('constant.loan_status') as $key=>$status)
                        <input type="radio" id="status{{$key+1}}" name="loan_status" value="{{$status}}">
                        <label for="status{{$key+1}}">{{$status}}</label>
                        @endforeach
                    </div><!--col-md-12-->
                </div>
                <div class="form-group">
                    <div class="col-md-12">
                        <p style="padding-top: 0px;">(Pleaseenter your full name as it appears on your drivers license - will be used in Official Contracts)</p                                                                                                                                      >
                    </div>
                </div>
                <div class="form-group">
                    <div class="row col-md-12 "> 
                        <div class="col-sm-12 col-xs-12">
                            <label for="inputEmail3" class="control-label"><span class="left-text">Full (Legal) Name:</span></label>
                        </div>
                        <div class="col-sm-4 col-xs-12">
                            <input type="text" class="form-control" id="fname" data-rule-required="true" data-msg-required="Enter first name" name="first_name" value=""  aria-required="true" required="true">
                        </div>
                        <div class="col-sm-4 col-xs-12">
                            <input type="text" class="form-control" id="mname" name="middle_name" data-rule-required="true" data-msg-required="Enter middle name" value="" aria-required="true" required="true">
                        </div>
                        <div class="col-sm-4 col-xs-12">
                            <input type="text" class="form-control" id="lname" name="last_name" data-rule-required="true" data-msg-required="Enter last name" value="" aria-required="true" required="true">
                        </div>
                    </div>
                </div>
                <div class="form-group col-md-12">
                    <label for="inputEmail3" class="control-label">Signature:</label>
                    <div class="">
                        <input type="text" class="form-control valid" name="electronic_signature" id="signature" style="color: #ff0000; font-size: 18px; font-family: Segoe Script;" readonly="readonly" value="" aria-invalid="false">
                    </div>
                </div>
                @if (config('access.captcha.registration'))
                <div class="form-group user-captcha">
                    <div class="col-md-4 col-md-offset-0">
                        {!! Form::captcha('captcha', ['data-callback'=>'recaptcha_callback']) !!}
                        {{ Form::hidden('captcha_status', 'true') }}
                    </div><!--col-md-6-->
                    <div id="captchaError"></div>
                </div><!--form-group-->
                @endif
                <div class="form-group btns-green-blue">
                    <div class="text-center">
                        <input type="submit" class="btn btn-default button btn-blue" name="submit" id="inputbutton" value="Create">
                    </div>
                </div>
                {{ Form::close() }}
            </div><!-- panel body -->

        </div><!-- panel -->

    </div><!-- col-md-8 -->

</div><!-- row -->
@endsection

@section('after-scripts')
<script src="https://maps.googleapis.com/maps/api/js?region=usa&key=AIzaSyC11rgDxrNC5An9e2ez7Exq1v93PMjRSH0&libraries=places" type="text/javascript"></script>
<script>

$(document).ready(function () {


    $(document).on('click', '.rc-anchor-center-container', function () {
        console.log('2');
        var attr = $(this).attr('aria-disabled');
        if (attr == false) {
            console.log('diksha');
        } else {

        }
    });
    $('form').validate({
        rules: {
            email: {
                email: true
            },
            password: {
                minlength: 5
            },
            password_confirmation: {
                minlength: 5,
                equalTo: "#user_password"
            },
            share_profile: {
                required: true
            },
            loan_status: {
                required: true
            }
        },
        messages: {
            name: "Please enter your name",
            email: "Please enter valid email address",
            password: {
                required: "Please provide a password",
                minlength: "Your password must be at least 5 characters long"
            },
            password_confirmation: {
                required: "Please provide a password",
                minlength: "Your password must be at least 5 characters long",
                equalTo: "Please enter the same password as above"
            },
            phone_no: "Please enter your phone number",
            zip_code: "Please fill zip code",
            share_profile: {
                required: "Please select profile status"
            },
            loan_status: {
                required: "Please select loan status"
            }
        },
        errorPlacement: function (error, element)
        {
            if (element.is(":radio"))
            {
                error.appendTo(element.parents('.form-group'));
            } else
            { // This is the default behavior 
                error.insertAfter(element);
            }
        }
    });


    $('form').on('submit', function (e) {
        if (grecaptcha.getResponse() == "") {
            e.preventDefault();
            $('#captchaError').html('<label class="error">You have to check this</label>');
        } else {
            $('#captchaError').hide();
        }
    });

    $('.g-recaptcha').on('keyup', function (e) {
        if (grecaptcha.getResponse() == "") {
            e.preventDefault();
            $('#captchaError').html('<label class="error">You have to check this</label>');
        } else {
            $('#captchaError').hide();
        }
    });

});

$(document).on("change", "#fname, #mname, #lname", function () {
    var fname = $("#fname").val();
    var mname = $("#mname").val();
    var lname = $("#lname").val();
    $('#signature').val(fname + ' ' + mname + ' ' + lname);
});

google.maps.event.addDomListener(window, 'load', function () {
    var place_loc = document.getElementById('postal_code');
    var options = {
        componentRestrictions: {'country':'us'},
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
        var mesg = "Address: " + address;
//        $('#formatted_address').val(address);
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
        
        // if county empty then remove class disable code
        if($("#county").val() === "") {
            console.log("empty");
            $("#county").removeClass("not-allow");
        } else if($("#county").val() !== "") {
            console.log("ne");
            $("#county").addClass("not-allow");
        };
    });
});
</script>
@if (config('access.captcha.registration'))
{!! Captcha::script() !!}
<script>
    function recaptcha_callback() {
        $('#captchaError').hide();
    }
</script>
@endif
@endsection
