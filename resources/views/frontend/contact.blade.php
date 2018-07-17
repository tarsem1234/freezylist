@extends('frontend.layouts.app')


@section ('title', ('Contact Us'))

@section('after-styles')
{{ Html::style(mix('css/contact.css')) }}
<style>
    input[type=number]::-webkit-inner-spin-button, 
input[type=number]::-webkit-outer-spin-button { 
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    margin: 0; 
}
</style>
@endsection  

@section('content')
<div class="contact-page body-color"> 
    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12">
                <div class="row">
                    <div class="contact-banner">
                        <div class="text">Contact</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container location">
        <div class="row">
            <div class="col-md-6">
                <div class="left-div">             
                    <div class="icon-text">
                        <i class="fa fa-paper-plane-o" aria-hidden="true"></i>
                        <h4>Location</h4>
                        <p>NARWHAL REALTY, INC Resident Agents Inc.8 The Green, STE R Dover, DE 19901</p>                       
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="right-div">             
                    <div class="icon-text">
                        <i class="fa fa-envelope" aria-hidden="true"></i>
                        <h4>Email</h4>
                        <p>info@freezylist.com</p>                       
                    </div>
                </div>
            </div>       
        </div>
    </div>

    <div class="row">
        <div class="container">
            <div class="col-md-12">
                <div id="form_text_main">
                    <div class="row">
                        <div class="head-img">
                        </div>
                    </div>
                    <h2>What can we help you with?</h2>
                    <h6>Send an message</h6>
                    <p> Save Money & Stress by Hiring a Broker & Listing "By Owner" Simultaneously With Freezylist! Our Owner Solutions Offer Powerful Simplicity, Confidence, and Complete Control.Realtors, Property Managers, Travel Agencies, Attorneys, and Contractors - Connect With Us</p>
                    <div class="col-md-12">
                        {{ Form::open(['route' => 'frontend.contact.send', 'class' => 'form-horizontal']) }}
                        <div class="form-group">
                            <div class="col-md-4">
                                {{ Form::text('name', null, ['class' => 'form-control', 'required' => 'required', 'autofocus' => 'autofocus', 'placeholder' => trans('validation.attributes.frontend.name')]) }}
                            </div><!--col-md-4-->
                            <div class="col-md-4">
                                {{ Form::email('email', null, ['class' => 'form-control', 'required' => 'required', 'placeholder' => trans('validation.attributes.frontend.email')]) }}
                            </div><!--col-md-4-->
                            <div class="col-md-4">
                                {{ Form::number('phone', ' ', ['class' => 'form-control',  'min="0"',  'placeholder' => trans('validation.attributes.frontend.phone')]) }}
                            </div><!--col-md-4-->
                        </div><!--form-group-->
                        <div class="form-group address">               
                            <div class="col-md-12">
                                {{ Form::text('address', null, ['class' => 'form-control', 'placeholder' => trans('validation.attributes.frontend.address')]) }}
                            </div><!--col-md-12-->
                        </div><!--form-group-->
                        <div class="form-group">               
                            <div class="col-md-12">
                                {{ Form::textarea('comment', null, ['class' => 'form-control', 'required' => 'required', 'placeholder' => trans('validation.attributes.frontend.comment')]) }}
                            </div><!--col-md-12-->
                        </div><!--form-group-->
                        @if (config('access.captcha.registration'))
                        <div class="form-group">
                            <div class="col-md-4 col-md-offset-0">
                                {!! Form::captcha() !!}
                                {{ Form::hidden('captcha_status', 'true') }}
                            </div><!--col-md-6-->
                        </div><!--form-group-->
                        @endif
                        <div class="form-group">
                            <div class="col-md-12">
                                {{ Form::submit(trans('labels.frontend.contact.button'), ['class' => 'btn btn-primary']) }}
                            </div><!--col-md-12-->
                        </div><!--form-group-->
                        {{ Form::close() }}
                    </div><!-- panel body -->
                </div><!-- panel -->
            </div><!-- col-md-12 -->
        </div><!-- con-md-12 -->
    </div><!-- row -->
</div>
@endsection

@section('after-scripts')
@if (config('access.captcha.registration'))
{!! Captcha::script() !!}
@endif
@endsection