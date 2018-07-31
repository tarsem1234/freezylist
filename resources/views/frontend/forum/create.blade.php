@extends('frontend.layouts.app')
@section ('title', ('Topic'))
@section('after-styles')
{{ Html::style(mix('css/edit.css')) }}
{{ Html::style(mix('css/dashboard.css')) }}
@section('content')
{{-- dd($user->toArray()) --}}
<div class="login-page password signer-page">
    <div class="container">
        <div class="row">
            <div class="col-md-6 col-md-offset-3">
                <div class="panel panel-default1">
                    <div class="panel-heading"><span class="black-text">Create  </span>New Topic</div>
                    <div class="panel-body">
                        {{ Form::open(['route' => ['frontend.forum.topic.store'], 'class' => 'form-horizontal', 'role' => 'form', 'method' => 'post']) }}
                        <div class="form-group">
                            <label for="" class=" control-label">Topic</label>
                            <div class="">
                                <input id="" name="forum_topic" class="form-control" type="text">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="" class=" control-label">Your Details</label>
                            <div class="">
                                <textarea name="forum_detail" class="form-control textarea-height"></textarea>
                            </div>
                        </div>
                        <div class="form-group">
                                <div class="col-md-12">
                                    <div class="form-group btns-green-blue btns-text-align-right">
                                        <button type="submit" class="btn-green button" data-dismiss="modal">submit</button>
                                    <button type="button" class="btn-blue button" data-dismiss="modal">Reset</button>
                                    </div>
                                </div><!--col-md-12-->
                            </div><!--form-group-->
                                                                     
                        {{ Form::close() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
    @endsection
    @section('after-scripts')
    @if (config('access.captcha.registration'))
    {!! Captcha::script() !!}
    @endif
    @endsection