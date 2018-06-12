@extends('frontend.layouts.app')

@section('title', app_name() . ' | Login')
@section('after-styles')
{{ Html::style(mix('css/login.css')) }}
@endsection 
@section('content')



<div class="login-page">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12">
                <div class="row">
                    <div class="login-banner">
                        <div class="text">Login</div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="container">
        <div class="row">
            <div class="col-sm-6">

                <div class="panel panel-default1">
                    <div class="panel-heading"><span class="black-text">User</span> Sign In</div>

                    <div class="panel-body">

                        {{ Form::open(['route' => 'frontend.auth.login.post', 'class' => 'form-horizontal']) }}

                        <div class="form-group">
                            <div class="col-md-12">
                                <span class="input-icon"><i class="fa fa-user" aria-hidden="true"></i></span>
                                {{ Form::email('email', null, ['class' => 'form-control', 'maxlength' => '191', 'required' => 'required', 'autofocus' => 'autofocus', 'placeholder' => trans('validation.attributes.frontend.email')]) }}
                            </div><!--col-md-12-->
                        </div><!--form-group-->



                        <div class="form-group">
                            <div class="col-md-12">
                                <span class="input-icon"><i class="fa fa-lock"></i></span>
                                {{ Form::password('password', ['class' => 'form-control', 'required' => 'required', 'placeholder' => trans('validation.attributes.frontend.password')]) }}
                            </div><!--col-md-12-->
                        </div><!--form-group-->

                        <div class="form-group">
                            <div class="col-md-12">
                                <div class="checkbox">
                                    {{ link_to_route('frontend.auth.password.reset', trans('labels.frontend.passwords.forgot_password')) }}
                                </div>
                            </div><!--col-md-12-->
                        </div><!--form-group-->

                        <div class="form-group">
                            <div class="col-md-12">
                                {{ Form::submit(trans('labels.frontend.auth.login_button'), ['class' => 'btn btn-primary', 'style' => 'margin-right:15px']) }}


                            </div><!--col-md-12-->
                        </div><!--form-group-->


                        <div class="form-group">
                            <div class="col-md-12">
                                <a class="signup-text" href="#">Sign up for a user Account</a>
                            </div><!--col-md-12-->
                        </div><!--form-group-->



                        {{ Form::close() }}

                        <div class="row text-center">
                            {!! $socialite_links !!}
                        </div>
                    </div><!-- panel body -->

                </div><!-- panel -->

            </div><!-- col-md-6 -->

            <div class="col-sm-6">

                <div class="panel panel-default1">
                    <div class="panel-heading"><span class="black-text">Business</span> Sign In</div>

                    <div class="panel-body">

                        {{ Form::open(['route' => 'frontend.auth.login.post', 'class' => 'form-horizontal']) }}

                        <div class="form-group">
                            <div class="col-md-12">
                                <span class="input-icon"><i class="fa fa-user" aria-hidden="true"></i></span>
                                {{ Form::email('email', null, ['class' => 'form-control', 'maxlength' => '191', 'required' => 'required', 'autofocus' => 'autofocus', 'placeholder' => trans('validation.attributes.frontend.email')]) }}
                            </div><!--col-md-12-->
                        </div><!--form-group-->

                        <div class="form-group">
                            <div class="col-md-12">
                                <span class="input-icon"><i class="fa fa-lock" aria-hidden="true"></i></span>
                                {{ Form::password('password', ['class' => 'form-control', 'required' => 'required', 'placeholder' => trans('validation.attributes.frontend.password')]) }}
                            </div><!--col-md-12-->
                        </div><!--form-group-->

                        <div class="form-group">
                            <div class="col-md-12">
                                <div class="checkbox">
                                    {{ link_to_route('frontend.auth.password.reset', trans('labels.frontend.passwords.forgot_password')) }}
                                </div>
                            </div><!--col-md-12-->
                        </div><!--form-group-->

                        <div class="form-group">
                            <div class="col-md-12">
                                {{ Form::submit(trans('labels.frontend.auth.login_button'), ['class' => 'btn btn-primary', 'style' => 'margin-right:15px']) }}


                            </div><!--col-md-12-->
                        </div><!--form-group-->


                        <div class="form-group">
                            <div class="col-md-12">
                                <a class="signup-text" href="#">Sign up for a Business Account</a>
                            </div><!--col-md-12-->
                        </div><!--form-group-->



                        {{ Form::close() }}

                        <div class="row text-center">
                            {!! $socialite_links !!}
                        </div>
                    </div><!-- panel body -->

                </div><!-- panel -->

            </div><!-- col-md-6 -->


        </div><!-- row -->
    </div><!-- container -->

</div>

@endsection