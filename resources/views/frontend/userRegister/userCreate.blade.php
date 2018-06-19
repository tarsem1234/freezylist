@extends('frontend.layouts.app')

@section('title', app_name() . ' | Contact Us')

@section('content')
<div class="row">

    <div class="col-md-8 col-md-offset-2">
        <div class="panel panel-default">
            <div class="panel-heading">User</div>
            <div class="panel-body">

                {{ Form::open(['route' => 'frontend.userStore', 'class' => 'form-horizontal']) }}

                {{ Form::hidden('user_type', config('constant.user_type.3')) }}

                <div class="form-group">
                    {{ Form::label('name', trans('validation.attributes.frontend.name'), ['class' => 'col-md-4 control-label']) }}
                    <div class="col-md-6">
                        {{ Form::text('name', null, ['class' => 'form-control',  'autofocus' => 'autofocus', 'placeholder' => trans('validation.attributes.frontend.name')]) }}
                    </div><!--col-md-6-->
                </div><!--form-group-->

                <div class="form-group">
                    {{ Form::label('email', trans('validation.attributes.frontend.email'), ['class' => 'col-md-4 control-label']) }}
                    <div class="col-md-6">
                        <?php if(isset($user)){ ?>
                        <input type="hidden" name="savedTime" value="{{ $user->created_at }}">
                        <input type="hidden" name="code" value="{{ $user->confirmation_code }}">
                        {{ Form::email('email', $user->email, ['class' => 'form-control','readonly', 'placeholder' => trans('validation.attributes.frontend.email')]) }}
                        <?php } else { ?>
                        {{ Form::email('email', null, ['class' => 'form-control', 'placeholder' => trans('validation.attributes.frontend.email')]) }}
                        <?php } ?>
                    </div><!--col-md-6-->
                </div><!--form-group-->

                <div class="form-group">
                    {{ Form::label('password', 'Password', ['class' => 'col-md-4 control-label']) }}
                    <div class="col-md-6">
                        {{ Form::password('password', null, ['class' => 'form-control', 'placeholder' => 'Password']) }}
                    </div><!--col-md-6-->
                </div><!--form-group-->
                <div class="form-group">
                    {{ Form::label('password_confirmation', 'Password Confirmation', ['class' => 'col-md-4 control-label']) }}
                    <div class="col-md-6">
                        {{ Form::password('password_confirmation', null, ['class' => 'form-control', 'placeholder' => 'Verify Password']) }}
                    </div><!--col-md-6-->
                </div><!--form-group-->
                <div class="form-group">
                    {{ Form::label('Zip Code', 'Zip Code', ['class' => 'col-md-4 control-label']) }}
                    <div class="col-md-6">
                        {{ Form::number('zip_code', null, ['id' => 'postal_code', 'class' => 'form-control', 'placeholder' => 'Zip Code']) }}
                    </div><!--col-md-6-->
                </div><!--form-group-->
                <div class="form-group">
                    {{ Form::label('state', 'State', ['class' => 'col-md-4 control-label']) }}
                    <div class="col-md-6">
                        {{ Form::text('state', null, ['id' => 'state', 'class' => 'form-control', 'placeholder' => 'State']) }}
                    </div><!--col-md-6-->
                </div><!--form-group-->
                <div class="form-group">
                    {{ Form::label('county', 'county', ['class' => 'col-md-4 control-label']) }}
                    <div class="col-md-6">
                        {{ Form::text('county', null, ['id'=>'county','class' => 'form-control', 'placeholder' => 'County']) }}
                    </div><!--col-md-6-->
                </div><!--form-group-->
                <div class="form-group">
                    {{ Form::label('city', 'City', ['class' => 'col-md-4 control-label']) }}
                    <div class="col-md-6">
                        {{ Form::text('city', null, ['id' => 'city', 'class' => 'form-control', 'placeholder' => 'City']) }}
                    </div><!--col-md-6-->
                </div><!--form-group-->
                <div class="form-group">
                    {{ Form::label('Address', 'Address', ['class' => 'col-md-4 control-label']) }}
                    <div class="col-md-6">
                        {{ Form::textarea('address', null, ['id'=>'formatted_address','class' => 'form-control', 'placeholder' => 'Address']) }}
                    </div><!--col-md-6-->
                </div><!--form-group-->
                <div class="form-group">
                    {{ Form::label('Phone No', 'Phone No', ['class' => 'col-md-4 control-label']) }}
                    <div class="col-md-6">
                        {{ Form::number('phone_no', null, ['class' => 'form-control', 'placeholder' => 'Phone No']) }}
                    </div><!--col-md-6-->
                </div><!--form-group-->
                <div class="form-group">
                    {{ Form::label('Share Profile', 'Share Profile', ['class' => 'col-md-4 control-label']) }}
                    <div class="col-md-6">
                        {{ Form::radio('share_profile', config('constant.share_profile.1'), true, ['class' => 'field']) }}
                        {{ Form::radio('share_profile', config('constant.share_profile.0'), null, ['class' => 'field']) }}
                    </div><!--col-md-6-->
                </div><!--form-group-->
                <div class="form-group">
                    {{ Form::label('Loan Status', 'Loan Status', ['class' => 'col-md-4 control-label']) }}
                    <div class="col-md-6">
                        {{ Form::radio('loan_status', config('constant.loan_status.0'), true, ['class' => 'field']) }}
                        {{ Form::radio('loan_status', config('constant.loan_status.1'), null, ['class' => 'field']) }}
                        {{ Form::radio('loan_status', config('constant.loan_status.2'), null, ['class' => 'field']) }}
                    </div><!--col-md-6-->
                </div><!--form-group-->
                <div class="form-group">
                    {{ Form::label('Interests', 'Interests', ['class' => 'col-md-4 control-label']) }}
                    <div class="col-md-6">
                        {{ Form::checkbox('interest[]', config('constant.interests.0'), null, ['class' => 'field']) }}
                        {{ Form::checkbox('interest[]', config('constant.interests.1'), null, ['class' => 'field']) }}
                        {{ Form::checkbox('interest[]', config('constant.interests.2'), null, ['class' => 'field']) }}
                        {{ Form::checkbox('interest[]', config('constant.interests.3'), null, ['class' => 'field']) }}
                        {{ Form::checkbox('interest[]', config('constant.interests.4'), null, ['class' => 'field']) }}
                    </div><!--col-md-6-->
                </div><!--form-group-->
                <div class="form-group">
                    {{ Form::label('Full (Legal) Name', 'Full (Legal) Name', ['class' => 'col-md-4 control-label']) }}
                    <div class="col-md-6">
                        {{ Form::text('first_name', null, ['id'=>'fname', 'class' => 'form-control', 'placeholder' => 'First Name']) }}
                        {{ Form::text('middle_name', null, ['id'=>'mname', 'class' => 'form-control', 'placeholder' => 'Middle Name']) }}
                        {{ Form::text('last_name', null, ['id'=>'lname', 'class' => 'form-control', 'placeholder' => 'Last Name']) }}
                    </div><!--col-md-6-->
                </div><!--form-group-->
                <div class="form-group">
                    <label for="inputEmail3" class="col-md-4 control-label">Signature:</label>
                    <div class="col-md-6">
                        <input type="text" class="form-control" name="electronic_signature" id="signature" style="color: #ff0000; font-size: 18px; font-family: Segoe Script;" readonly="readonly" value="">
                    </div>
                </div>
                <div class="form-group">
                    <div class="col-md-6 col-md-offset-4">
                        {{ Form::submit(trans('labels.frontend.contact.button'), ['class' => 'btn btn-primary pull-right']) }}
                    </div><!--col-md-6-->
                </div><!--form-group-->

                {{ Form::close() }}
            </div><!-- panel body -->

        </div><!-- panel -->

    </div><!-- col-md-8 -->

</div><!-- row -->
@endsection

@section('after-scripts')
<script src="https://maps.googleapis.com/maps/api/js?region=usa&key=AIzaSyC11rgDxrNC5An9e2ez7Exq1v93PMjRSH0&libraries=places" type="text/javascript"></script>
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
</script>
@endsection
