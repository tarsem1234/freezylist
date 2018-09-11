@extends('frontend.layouts.app')
@section('title', app_name() . ' | Learning Center')
@section('after-styles')
{{ Html::style(mix('css/dashboard.css')) }}  
<style>
    #messages{ font-weight: bold;color: #000;}
    .select2-container {
        margin-bottom: 20px;
    }
</style>
@endsection 
@section('content')
<div class="dashboard-page associates para-text">     
    <div class="container">
        <div class="content">
            @include('frontend.includes.sidebar')
            <div class="col-md-9 col-sm-8">
                <div class="right-dashboard-div"> 
                    <div class="profile right-dashboard-div-text para-text"> 
                        <h4 class="pull-left">Compose Message</h4> 
                        <div class="row"> 
                            <div class="message-box">     
                                {{Form::open(['route' => 'frontend.messages.new', 'method' => 'POST'])}}
                                <div class="form-group col-md-12">
                                    <!--                                <h4 class="control-label ">To</h4>-->
                                    {{Form::select('id', $allAssociates, null, ['class'=>'form-control'])}}
                                </div>
                                <div class="form-group col-md-12">
                                    <!--                                <h4 class="control-label">Message</h4>-->
                                    {{Form::textarea('message', null, ['class'=>'form-control text-height', 'row'=>'2', 'placeholder'=>'Type A Message'])}}
                                </div>
                                <div class="form-group col-md-12 btns-green-blue pull-right">
                                    <input type="submit" class="button btn btn-blue" name="submit" id="inputbutton" value="Send">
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
<script>
    $(document).ready(function () {
        $("#industry").change(function (e) {
            e.preventDefault();
            var $this = $(this);
            $.ajax({
                type: "get",
                url: "{{ route('frontend.businessServices') }}",
                data: {
                    industry_id: parseInt($this.val()),
                },
                success: function (response) {
                    $('#services-selection').children().remove();
                    $('#services-selection').append(response.services);
                    $('.service-select').select2({
                        placeholder: "Select any option"
                    });
                },
                error: function (error) {
                }
            });
        });

        $('select').select2();
    });
</script>
@endif
@endsection