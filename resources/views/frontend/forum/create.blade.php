@extends('frontend.layouts.app')
@section ('title', ('Topic'))
@section('after-styles')
{{ Html::style(mix('css/dashboard.css')) }}
@section('content')
{{-- dd($user->toArray()) --}}
<style>
    
</style>
<div class="login-page password signer-page create-topic">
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
                                <input id="" name="forum_topic" class="form-control" type="text" required="true" >
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="" class=" control-label">Your Details</label>
                            <div class="">
                                <textarea name="forum_detail" class="form-control text-height" required="true" ></textarea>
                            </div>
                        </div>
                        <div class="form-group">
                                <div class="col-md-12">
                                    <div class="form-group btns-green-blue text-center">
                                        <button type="submit" class="btn-green button" data-dismiss="modal">submit</button>
                                        <button type="button" id="topic-reset" class="btn-blue button" data-dismiss="modal">Reset</button>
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
<script>
    $(document).ready(function(){
       $('form').validate({
           messages: {
               forum_topic: "Please fill topic name",
               forum_detail: "Please provide some details"
           }
       });
    });
    
    $('#topic-reset').click(function(){
        $('form.form-horizontal .form-control').val('');
    })
</script>

@if (config('access.captcha.registration'))
{!! Captcha::script() !!}
@endif
@endsection