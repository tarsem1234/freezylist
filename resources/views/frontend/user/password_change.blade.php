@extends('frontend.layouts.app')
@section ('title', ('Change-Password'))
@section('after-styles')
{{ Html::style(mix('css/login.css')) }}
@endsection 
@section('content')

<div class="login-page password dashboard-page register-page">
    <div class="container">
        <div class="row">
            <div class="col-md-6 col-md-offset-3">

                <div class="panel panel-default1">
                    <div class="panel-heading"><span class="black-text">Change</span> Password</div>

                    <div class="panel-body">

                        <div class="form-group">

                            {{ Form::open(['route' => ['frontend.password.change'], 'class' => 'form-horizontal', 'method' => 'post']) }}

                            <!--{{ Form::label('old_password', trans('validation.attributes.frontend.old_password'), ['class' => 'col-md-4 control-label']) }}-->
                            <div class="col-md-12">
                                {{ Form::password('old_password', ['class' => 'form-control', 'required' => 'required', 'autofocus' => 'autofocus', 'placeholder' => trans('validation.attributes.frontend.old_password')]) }}
                            </div>
                        </div>

                        <div class="form-group">
                            <!--{{ Form::label('password', trans('validation.attributes.frontend.new_password'), ['class' => 'col-md-4 control-label']) }}-->
                            <div class="col-md-12">
                                {{ Form::password('password', ['class' => 'form-control', 'required' => 'required', 'placeholder' => trans('validation.attributes.frontend.new_password')]) }}
                            </div>
                        </div>

                        <div class="form-group">
                            <!--{{ Form::label('password_confirmation', trans('validation.attributes.frontend.new_password_confirmation'), ['class' => 'col-md-4 control-label']) }}-->
                            <div class="col-md-12">
                                {{ Form::password('password_confirmation', ['class' => 'form-control', 'required' => 'required', 'placeholder' => trans('validation.attributes.frontend.new_password_confirmation')]) }}
                            </div>
                        </div>

                        <div class="form-group text-center btns-green-blue">
                            <div class="col-md-12">
                                {{ Form::submit(trans('labels.general.buttons.update'), ['class' => 'button btn-blue', 'id' => 'change-password']) }}
                            </div>
                        </div>

                        {{ Form::close() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection