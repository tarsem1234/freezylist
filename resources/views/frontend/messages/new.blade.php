@extends('frontend.layouts.app')
@section('title', app_name() . ' | Learning Center')
@section('after-styles')
{{ Html::style(mix('css/dashboard.css')) }}  
<style>#messages{ font-weight: bold;color: #000;}</style>
@endsection 
@section('content')
<div class="forum-page signer-page dashboard-page associates">    
    <div class="container">
        <div class="content">
            @include('frontend.includes.sidebar')
            <div class="col-md-9 col-sm-8">
                <div class="right-dashboard-div">
                    <div class="profile right-dashboard-div-text">
                        <div class="row">  
                            <div class="col-md-12"> 
                                <div class="col-sm-7 p-zero">
                                    <h4 class="pull-left">Compose Message</h4>   
                                </div>
                            </div>
                            <div class="col-md-12"> 
                                {{Form::open(['route' => 'frontend.messages.new', 'method' => 'POST'])}}
                                <div class="form-group col-md-6">
                                    <h4 class="control-label">To</h4>
                                    {{Form::select('id', $allAssociates, null, ['class'=>'form-control'])}}
                                </div>
                                <div class="form-group col-md-12">
                                    <h4 class="control-label">Message</h4>
                                    {{Form::textarea('message', null, ['class'=>'form-control'])}}
                                </div>
                                <div class="form-group col-md-12 btns-green-blue">
                                    <input type="submit" class="button btn btn-green" name="submit" id="inputbutton" value="Send">
                                </div>
                                {{Form::close()}}
                            </div>
                        </div>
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