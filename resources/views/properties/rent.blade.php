@extends('frontend.layouts.app')

@section('title', app_name() . ' | Contact Us')

@section('content')
<div class="row">

    <div class="col-md-12">
        <div class="panel panel-default">
            <div class="panel-heading">Add Property for Rent</div>
            <div class="panel-body">

                {{ Form::open(['route' => 'frontend.rentStore', 'class' => 'form-horizontal']) }}

                {{ Form::hidden('user_type', config('constant.user_type.1')) }}

                <div class="form-group">
                    {{ Form::label('company_name', 'company name', ['class' => 'col-md-1 control-label']) }}
                    <div class="col-md-2">
                        {{ Form::text('company_name', null, ['class' => 'form-control',  'autofocus' => 'autofocus', 'placeholder' => 'Company Name']) }}
                    </div><!--col-md-6-->
                    {{ Form::label('company_name', 'company name', ['class' => 'col-md-1 control-label']) }}
                    <div class="col-md-2">
                        {{ Form::text('company_name', null, ['class' => 'form-control',  'autofocus' => 'autofocus', 'placeholder' => 'Company Name']) }}
                    </div><!--col-md-6-->
                    {{ Form::label('company_name', 'company name', ['class' => 'col-md-1 control-label']) }}
                    <div class="col-md-2">
                        {{ Form::text('company_name', null, ['class' => 'form-control',  'autofocus' => 'autofocus', 'placeholder' => 'Company Name']) }}
                    </div><!--col-md-6-->
                    {{ Form::label('company_name', 'company name', ['class' => 'col-md-1 control-label']) }}
                    <div class="col-md-2">
                        {{ Form::text('company_name', null, ['class' => 'form-control',  'autofocus' => 'autofocus', 'placeholder' => 'Company Name']) }}
                    </div><!--col-md-6-->
                </div><!--form-group-->



                <div class="form-group">
                    {{ Form::label('company_name', 'company name', ['class' => 'col-md-1 control-label']) }}
                    <div class="col-md-2">
                        {{ Form::text('company_name', null, ['class' => 'form-control',  'autofocus' => 'autofocus', 'placeholder' => 'Company Name']) }}
                    </div><!--col-md-6-->
                    {{ Form::label('company_name', 'company name', ['class' => 'col-md-1 control-label']) }}
                    <div class="col-md-2">
                        {{ Form::text('company_name', null, ['class' => 'form-control',  'autofocus' => 'autofocus', 'placeholder' => 'Company Name']) }}
                    </div><!--col-md-6-->
                    {{ Form::label('company_name', 'company name', ['class' => 'col-md-1 control-label']) }}
                    <div class="col-md-5">
                        {{ Form::text('company_name', null, ['class' => 'form-control',  'autofocus' => 'autofocus', 'placeholder' => 'Company Name']) }}
                    </div><!--col-md-6-->
                </div><!--form-group-->

                <!----------------------------------------->
                <div>
                    Are Pets Welcome?

                    <div class="col-md-3 col-lg-3 col-sm-6 col-xs-6">
                        <div class="formField form-group">
                            <label class="radio-inline">
                                <input type="radio" value="Yes" id="pets_welcome" name="pets_welcome">
                                Yes
                            </label>
                        </div>
                    </div>
                    <div class="col-md-3 col-lg-3 col-sm-6 col-xs-6">
                        <div class="formField form-group">
                            <label class="radio-inline">
                                <input type="radio" value="No" id="pets_welcome" name="pets_welcome">
                                No
                            </label>
                        </div>
                    </div>
                </div>

                <!----------------------------------------->
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <h1 style="margin-left:14px;font-size:18px;">Lease Terms Available</h1>
                    <div class="col-md-4 col-lg-3 col-sm-6 col-xs-6">
                        <div class="formField form-group">
                            <label class="checkbox-inline">
                                <input type="checkbox" value="Month To Month" id="lease_term" name="lease_term[]">
                                Month-To-Month</label>
                        </div>
                    </div>
                    <div class="col-md-4 col-lg-3 col-sm-6 col-xs-6">
                        <div class="formField form-group">
                            <label class="checkbox-inline">
                                <input type="checkbox" value="Less than 6 Months" id="lease_term" name="lease_term[]">
                                &lt; 6 Months </label>
                        </div>
                    </div>
                    <div class="col-md-4 col-lg-3 col-sm-6 col-xs-6">
                        <div class="formField form-group">
                            <label class="checkbox-inline">
                                <input type="checkbox" value="6 to 12 Months" id="lease_term" name="lease_term[]">
                                6 - 12 Months</label>
                        </div>
                    </div>
                    <div class="col-md-4 col-lg-3 col-sm-6 col-xs-6">
                        <div class="formField form-group">
                            <label class="checkbox-inline">
                                <input type="checkbox" value="More than 1 Year" id="lease_term" name="lease_term[]">
                                &gt; 1 Year </label>
                        </div>
                    </div>
                </div>

                <!------------------------------------>

                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <h1 style="margin-left:14px;font-size:18px;">Price :</h1>
                    <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
                        <div class="formField form-group">
                            <label>Rent Price $/Month <span style="color: Red;"> * </span> </label>
                            <input type="text" class="form-control" data-rule-required="true" data-rule-number="true" data-msg-required="Please enter price" data-msg-number="Please enter number only." id="price" name="price" value="" aria-required="true">
                        </div>
                    </div>
                </div>
                <!------------------------->

                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <h1 style="margin-left:14px;font-size:18px;">Photos &amp; Media :</h1>
                    <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
                        <div class="formField form-group">
                            <label>Upload Photo :It's always a good idea to upload photos </label>
                            <label><span style="color: Red;"></span></label>


                            <input class="files" name="user_files[]" type="file" data-rule-required="true" data-msg-required="Please select the file for upload" aria-required="true">

                            <label><a href="javascript:void(0);" class="add">Add More</a></label>
                            <div class="contents"></div>
                            <div class="height10"></div>
                        </div>
                    </div>
                </div>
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
</script>
@if (config('access.captcha.registration'))
{!! Captcha::script() !!}
@endif
@endsection