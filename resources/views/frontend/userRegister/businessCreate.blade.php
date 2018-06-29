@extends('frontend.layouts.app')

@section('title', app_name() . ' | Contact Us')
{{ Html::style(mix('css/profile-edit.css')) }}
@section('content')
<div class="row register-page">

    <div class="col-md-8 col-md-offset-2">
        <div class="panel panel-default">
            <div class="panel-heading">Business User</div>
            <div class="panel-body">

                {{ Form::open(['route' => 'frontend.userStore', 'class' => 'form-horizontal']) }}

                {{ Form::hidden('user_type', config('constant.user_type.2')) }}

                <div class="form-group">
                    {{ Form::label('company_name', 'company name', ['class' => 'col-md-12 control-label']) }}
                    <div class="col-md-12">
                        {{ Form::text('company_name', null, ['class' => 'form-control',  'autofocus' => 'autofocus', 'placeholder' => 'Company Name']) }}
                    </div><!--col-md-6-->
                </div><!--form-group-->

                <div class="form-group">
                    {{ Form::label('email', trans('validation.attributes.frontend.email'), ['class' => 'col-md-12 control-label']) }}
                    <div class="col-md-12">
                        {{ Form::email('email', null, ['class' => 'form-control', 'placeholder' => trans('validation.attributes.frontend.email')]) }}
                    </div><!--col-md-6-->
                </div><!--form-group-->

                <div class="form-group">
                    {{ Form::label('password', 'Password', ['class' => 'col-md-12 control-label']) }}
                    <div class="col-md-12">
                        {{ Form::text('password', null, ['class' => 'form-control', 'placeholder' => 'Password']) }}
                    </div><!--col-md-6-->
                </div><!--form-group-->
                <div class="form-group">
                    {{ Form::label('password_confirmation', 'Password Confirmation', ['class' => 'col-md-12 control-label']) }}
                    <div class="col-md-12">
                        {{ Form::text('password_confirmation', null, ['class' => 'form-control', 'placeholder' => 'Verify Password']) }}
                    </div><!--col-md-6-->
                </div><!--form-group-->
                <div class="form-group">
                    {{ Form::label('Zip Code', 'Zip Code', ['class' => 'col-md-12 control-label']) }}
                    <div class="col-md-12">
                        {{ Form::number('zip_code', null, ['id'=>'postal_code','class' => 'form-control', 'placeholder' => 'Zip Code']) }}
                    </div><!--col-md-6-->
                </div><!--form-group-->
                <div class="form-group">
                    {{ Form::label('state', 'State', ['class' => 'col-md-12 control-label']) }}
                    <div class="col-md-12">
                        {{ Form::text('state', null, ['id' => 'state', 'class' => 'form-control', 'placeholder' => 'State']) }}
                    </div><!--col-md-6-->
                </div><!--form-group-->
                <div class="form-group">
                    {{ Form::label('county', 'county', ['class' => 'col-md-12 control-label']) }}
                    <div class="col-md-12">
                        {{ Form::text('county', null, ['id'=>'county','class' => 'form-control', 'placeholder' => 'County']) }}
                    </div><!--col-md-6-->
                </div><!--form-group-->
                <div class="form-group">
                    {{ Form::label('city', 'City', ['class' => 'col-md-12 control-label']) }}
                    <div class="col-md-12">
                        {{ Form::text('city', null, ['id' => 'city', 'class' => 'form-control', 'placeholder' => 'City']) }}
                    </div><!--col-md-6-->
                </div><!--form-group-->
                <div class="form-group">
                    {{ Form::label('Company Address', 'Company Address', ['class' => 'col-md-12 control-label']) }}
                    <div class="col-md-12">
                        {{ Form::textarea('company_address', null, ['id'=>'address','class' => 'form-control', 'placeholder' => 'Company Address']) }}
                    </div><!--col-md-6-->
                </div><!--form-group-->
                <div class="form-group">
                    {{ Form::label('Phone No', 'Phone No', ['class' => 'col-md-12 control-label']) }}
                    <div class="col-md-12">
                        {{ Form::number('phone_no', null, ['class' => 'form-control', 'placeholder' => 'Phone No']) }}
                    </div><!--col-md-6-->
                </div><!--form-group-->
                <div class="form-group">
                    {{ Form::label('Company Website', 'Company Website', ['class' => 'col-md-12 control-label']) }}
                    <div class="col-md-12">
                        {{ Form::text('company_website', null, ['class' => 'form-control', 'placeholder' => 'Company Website']) }}
                    </div><!--col-md-6-->
                </div><!--form-group-->
                <div class="form-group">
                    {{ Form::label('Industry', 'Industry', ['class' => 'col-md-12 control-label']) }}
                    <div class="col-md-12">
                        <select class="form-control" data-rule-required="true" name="industry" id="industry" aria-required="true">
                            <option value="">Select Industry</option>
                            @foreach($industries as $key => $ind)
                            <option value="{{ $key +1 }}">{{ $ind->industry }}</option>
                            @endforeach
                        </select>
                    </div><!--col-md-6-->
                </div><!--form-group-->
                <div class="form-group">
                    {{ Form::label('Services', 'Services', ['class' => 'col-md-12 control-label']) }}
                    <div class="col-md-12">
                        <select class="form-control" data-rule-required="true" data-msg-required="Please enter industry" name="services[]" id="services" aria-required="true">
                            <option value="" disabled selected hidden>Select Services</option>
                            <div class="overSelect"></div>
                        </select>
<!--                        <div id="services-checkboxes" style="padding: 2px 0 0 15px; display: block; border: 1px #999 solid;">
                            <input type="checkbox" name="services[]" data-rule-required="true" value="28"> Flood Insurance
                        </div>-->
                    </div><!--col-md-6-->
                </div><!--form-group-->
                <div class="form-group">
                    {{ Form::label('Area of service', 'Area of service', ['class' => 'col-md-12 control-label']) }}
                    <div class="col-md-12">
                        <select class="form-control" data-rule-required="true" name="area_of_service" id="area-of-service" aria-required="true">
                            <option value="">Miles of zip</option>
                            @foreach(config('constant.area_of_service') as $area)
                            <option value="{{ $area }}">{{ $area }}</option>
                            @endforeach
                        </select>
                    </div><!--col-md-6-->
                </div><!--form-group-->

<!--                <div class="form-group">
                    <div class="col-md-12">
                        {{ Form::submit(trans('labels.frontend.contact.button'), ['class' => 'btn btn-primary pull-right']) }}
                    </div>col-md-6
                </div>form-group-->
                
                 <div class="form-group">
                        <div class="text-center">
                            <input type="submit" class="btn btn-default" name="submit" id="inputbutton" value="Send Information">
                        </div>
                    </div>

                {{ Form::close() }}
            </div><!-- panel body -->

        </div><!-- panel -->

    </div><!-- col-md-12 -->

</div><!-- row -->
@endsection
<script type="javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyC11rgDxrNC5An9e2ez7Exq1v93PMjRSH0&libraries=places" type="text/javascript"></script>
@section('after-scripts')
<script>
//var getIndustryService = "{{ route('frontend.businessCreate') }}";
$(document).ready(function () {
    $("#industry").change(function (e) {
        e.preventDefault();
        var $this = $(this);
        $.ajax({
            type: "get",
            url:  "{{ route('frontend.businessServices') }}",
            data: {
                industry_id: parseInt($this.val()),
            },
            success: function (response) {
                $('#services-checkboxes').find('input').remove();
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
        $('#address').val(address);

        var address_components = place.address_components;
//        console.log(place);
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
@if (config('access.captcha.registration'))
{!! Captcha::script() !!}
@endif
@endsection