@extends ('frontend.layouts.app')
@section ('title', ('Signer Create'))
@section('after-styles')
{{ Html::style(mix('css/dashboard.css')) }}
@endsection 
@section('content')
<div class="login-page password signer-page">
    <div class="container">
        <div class="row">
            <div class="col-md-6 col-md-offset-3">
                <div class="panel panel-default1">
                    <div class="panel-heading"><span class="black-text">Add </span>New Signers</div>
                    <div class="">
                        {{ Form::open(['route' => 'frontend.signer.store', 'method'=>'post', 'class' => 'form-horizontal']) }}
                        <div id="usersignup-form">
                            <div class="form-group">
                                <div class="col-sm-12">
                                    <h4 class="control-label">Name</h4>
                                    <input type="text" class="form-control" data-rule-required="true" placeholder="Please enter the name" data-msg-required="Please fill your name" data-rule-minlength="2" id="name" name="name" aria-required="true" required="required">
                                </div>
                            </div> 
                            <div class="form-group">                           
                                <div class="col-sm-12">
                                    <h4 class="control-label">Email</h4>
                                    <input type="text" class="form-control" placeholder="Please enter email" data-msg-required="Please enter your email id" id="email" name="email" aria-required="true" required="required">
                                    <div id="emailInfo" align="left"></div>
                                </div>
                            </div>
			        <div class="form-group"> 
                                        <div class="col-sm-12 col-xs-12">
                                            <h4 class="control-labe">Full (Legal) Name:</h4>
                                        </div>
                                        <div class="col-sm-4 col-xs-12">
                                            <input type="text" class="form-control" id="fname" data-rule-required="true" data-msg-required="Enter first name" name="first_name" value="" aria-required="true" required="true" placeholder="First Name">
                                        </div>
                                        <div class="col-sm-4 col-xs-12">
                                            <input type="text" class="form-control" id="mname" name="middle_name" value="" placeholder="Middle Name">
                                        </div>
                                        <div class="col-sm-4 col-xs-12">
                                            <input type="text" class="form-control" id="lname" name="last_name" data-rule-required="true" data-msg-required="Enter last name" value="" aria-required="true" required="true" placeholder="Last Name">
                                        </div>
                                    </div>
                            <div class="small-buttons mr-top">
                                <div class="btns-green-blue text-center margin-bottom"> 
                                    <input type="submit" class="button btn btn-blue" name="submit" value="Submit">
                                    <input type="reset" class="button btn btn-green m-left" value="Reset">
                                    <a href="{{ route('frontend.signer.index') }}" type="button" class="btn btn-blue btn-cancel button">Cancel</a>
                                </div>
                            </div>
                            <div class="mar-top"></div>
                        </div>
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
    $(document).ready(function () {
        $('form').validate({
            rules: {
                email: {
                    email: true
                }
            },
            messages: {
                email: {
                    email: "Plese enter correct email id"
                }
            }
        });
        $("#reset-comment").click(function () {
            $("#reply-comment-area").val("");
        });
    });
</script>
@endsection
