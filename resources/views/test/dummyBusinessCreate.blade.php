@extends('frontend.layouts.app')

@section('title', app_name() . ' | Contact Us')

@section('content')
<div class="row">

    <div class="col-md-8 col-md-offset-2">
        <div class="panel panel-default">
            <div class="panel-heading">Business User</div>
            <div class="panel-body">

                {{ Form::open(['route' => 'frontend.testUserCreate', 'class' => 'form-horizontal']) }}

                {{ Form::hidden('user_type', config('constant.user_type.1')) }}

                <div class="form-group">
                    {{ Form::label('company_name', 'company name', ['class' => 'col-md-4 control-label']) }}
                    <div class="col-md-6">
                        {{ Form::text('company_name', null, ['class' => 'form-control',  'autofocus' => 'autofocus', 'placeholder' => 'Company Name']) }}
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
                        {{ Form::text('password', null, ['class' => 'form-control', 'placeholder' => 'Password']) }}
                    </div><!--col-md-6-->
                </div><!--form-group-->
                <div class="form-group">
                    {{ Form::label('password_confirmation', 'Password Confirmation', ['class' => 'col-md-4 control-label']) }}
                    <div class="col-md-6">
                        {{ Form::text('password_confirmation', null, ['class' => 'form-control', 'placeholder' => 'Verify Password']) }}
                    </div><!--col-md-6-->
                </div><!--form-group-->
                <div class="form-group">
                    {{ Form::label('Zip Code', 'Zip Code', ['class' => 'col-md-4 control-label']) }}
                    <div class="col-md-6">
                        {{ Form::number('zip_code', null, ['class' => 'form-control', 'placeholder' => 'Zip Code']) }}
                    </div><!--col-md-6-->
                </div><!--form-group-->
                <div class="form-group">
                    {{ Form::label('state', 'State', ['class' => 'col-md-4 control-label']) }}
                    <div class="col-md-6">
                        {{ Form::text('state', null, ['class' => 'form-control', 'placeholder' => 'State']) }}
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
                        {{ Form::text('city', null, ['class' => 'form-control', 'placeholder' => 'City']) }}
                    </div><!--col-md-6-->
                </div><!--form-group-->
                <div class="form-group">
                    {{ Form::label('Company Address', 'Company Address', ['class' => 'col-md-4 control-label']) }}
                    <div class="col-md-6">
                        {{ Form::textarea('company_address', null, ['class' => 'form-control', 'placeholder' => 'Company Address']) }}
                    </div><!--col-md-6-->
                </div><!--form-group-->
                <div class="form-group">
                    {{ Form::label('Phone No', 'Phone No', ['class' => 'col-md-4 control-label']) }}
                    <div class="col-md-6">
                        {{ Form::number('phone_no', null, ['class' => 'form-control', 'placeholder' => 'Phone No']) }}
                    </div><!--col-md-6-->
                </div><!--form-group-->
                <div class="form-group">
                    {{ Form::label('Company Website', 'Company Website', ['class' => 'col-md-4 control-label']) }}
                    <div class="col-md-6">
                        {{ Form::text('company_website', null, ['class' => 'form-control', 'placeholder' => 'Company Website']) }}
                    </div><!--col-md-6-->
                </div><!--form-group-->
                <div class="form-group">
                    {{ Form::label('Industry', 'Industry', ['class' => 'col-md-4 control-label']) }}
                    <div class="col-md-6">
                        <select class="form-control" data-rule-required="true" data-industry_route="{{ route('frontend.businessCreate')}}" name="industry" id="industry" aria-required="true">
                            <option value="">Select Industry</option>
                            @foreach($industries as $key => $ind)
                            <option value="{{ $key +1 }}">{{ $ind->industry }}</option>
                            @endforeach
                        </select>
                    </div><!--col-md-6-->
                </div><!--form-group-->
                <div class="form-group">
                    {{ Form::label('Services', 'Services', ['class' => 'col-md-4 control-label']) }}
                    <div class="col-md-6">
                        <select class="form-control" data-rule-required="true" data-msg-required="Please enter industry" name="services" id="services" aria-required="true">
                            <option value="" disabled selected hidden>Select Services</option>
                            <div class="overSelect"></div>
                        </select>
                        <div id="services-checkboxes" style="padding: 2px 0 0 15px; display: block; border: 1px #999 solid;">
                            <!--<input type="checkbox" name="services[]" data-rule-required="true" value="28"> Flood Insurance-->
                        </div>
                    </div><!--col-md-6-->
                </div><!--form-group-->
                <div class="form-group">
                    {{ Form::label('Area of service', 'Area of service', ['class' => 'col-md-4 control-label']) }}
                    <div class="col-md-6">
                        <select class="form-control" data-rule-required="true" name="area_of_service" id="area-of-service" aria-required="true">
                            <option value="">Miles of zip</option>
                            @foreach(config('constant.area_of_service') as $area)
                            <option value="{{ $area }}">{{ $area }}</option>
                            @endforeach
                        </select>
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
<script type="javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
@section('after-scripts')
<script>
//var getIndustryService = "{{ route('frontend.businessCreate') }}";
$(document).ready(function () {
    $("#industry").change(function (e) {
        e.preventDefault();
        var $this = $(this);
        $.ajax({
            type: "POST",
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
</script>
@if (config('access.captcha.registration'))
{!! Captcha::script() !!}
@endif
@endsection