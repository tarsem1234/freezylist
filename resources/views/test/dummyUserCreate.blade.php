@extends('frontend.layouts.app')

@section('title', app_name() . ' | Contact Us')

@section('content')
<div class="row">

    <div class="col-md-8 col-md-offset-2">
        <div class="panel panel-default">
            <div class="panel-heading">User</div>
            <div class="panel-body">

                {{ Form::open(['route' => 'frontend.testUserCreate', 'class' => 'form-horizontal']) }}

                {{ Form::hidden('user_type', config('constant.user_type.0')) }}

                <div class="form-group">
                    {{ Form::label('name', trans('validation.attributes.frontend.name'), ['class' => 'col-md-4 control-label']) }}
                    <div class="col-md-6">
                        {{ Form::text('name', null, ['class' => 'form-control',  'autofocus' => 'autofocus', 'placeholder' => trans('validation.attributes.frontend.name')]) }}
                    </div><!--col-md-6-->
                </div><!--form-group-->

                <div class="form-group">
                    {{ Form::label('email', trans('validation.attributes.frontend.email'), ['class' => 'col-md-4 control-label']) }}
                    <div class="col-md-6">
                        {{ Form::email('email', null, ['class' => 'form-control', 'placeholder' => trans('validation.attributes.frontend.email')]) }}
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
                        {{ Form::number('zip_code', null, ['id' => 'zip', 'class' => 'form-control', 'placeholder' => 'Zip Code']) }}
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
                        {{ Form::text('county', null, ['class' => 'form-control', 'placeholder' => 'County']) }}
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
                        {{ Form::textarea('address', null, ['class' => 'form-control', 'placeholder' => 'Address']) }}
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
                        {{ Form::text('full_name[]', null, ['class' => 'form-control', 'placeholder' => 'first_name']) }}
                        {{ Form::text('full_name[]', null, ['class' => 'form-control', 'placeholder' => 'middle_name']) }}
                        {{ Form::text('full_name[]', null, ['class' => 'form-control', 'placeholder' => 'last_name']) }}
                    </div><!--col-md-6-->
                </div><!--form-group-->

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
@if (config('access.captcha.registration'))
{!! Captcha::script() !!}
@endif

<script>
//when the user clicks off of the zip field:
//    $('#zip').blur(function (e) {
//        var zip = $(this).val();
//        var city = '';
//        var state = '';
//        e.preventDefault();
//        //make a request to the google geocode api
//        var response = $.getJSON('http://maps.googleapis.com/maps/api/geocode/json?address=' + zip);
////
//            console.log(response);
//            //find the city and state
//            console.log(response);
//
//            var address_components = response.results[0].address_components;
//            $.each(address_components, function (index, component) {
//                var types = component.types;
//                $.each(types, function (index, type) {
//                    if (type == 'locality') {
//                        city = component.long_name;
//                    }
//                    if (type == 'administrative_area_level_1') {
//                        state = component.short_name;
//                    }
//                });
//            });
//
////            pre-fill the city and state
//            $('#city').val(city);
//            $('#state').val(state);
//        });
//    });
</script>
@endsection