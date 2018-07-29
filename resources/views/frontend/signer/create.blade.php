@extends ('frontend.layouts.app')
@section ('title', ('Signer Create'))
@section('after-styles')
{{ Html::style(mix('css/profile-edit.css')) }} 
{{ Html::style(mix('css/dashboard.css')) }}
@endsection
@section('content')
<div class="login-page password">
    <div class="container">
        <div class="row">
            <div class="col-md-6 col-md-offset-3">
                <div class="panel panel-default1">
                    <div class="panel-heading"><span class="black-text">Add </span>New Signers</div>
                    <div class="panel-body">
                        <div class="form-group">
                            {{ Form::open(['route' => 'frontend.signer.store', 'method'=>'post', 'class' => 'form-horizontal']) }}
                            <div id="usersignup-form">
                                <div class="form-group">
                                    <div class="col-sm-12">
                                        <label for="inputEmail3" class="control-label">Name</label>
                                        <input type="text" class="form-control" data-rule-required="true" placeholder="Please enter the name" data-rule-minlength="2" id="name" name="name" aria-required="true" required="required">
                                    </div>
                                </div>
                                <div class="form-group">                           
                                    <div class="col-sm-12">
                                        <label for="inputEmail3" class="control-label">Email</label>
                                        <input type="text" class="form-control" placeholder="Please enter email" id="email" name="email" aria-required="true" required="required">
                                        <div id="emailInfo" align="left"></div>
                                    </-+div>
                                </div>
                                <div class="signer-buttons">
                                    <input type="submit" class="btn btn-default" name="submit" id="" value="Submit">
                                    <input type="reset" class="btn btn-default" id="" value="Reset">
                                    <a href="{{ route('frontend.signer.index') }}"><button type="button" id="" class="btn btn-default">Cancel</button></a>
                                </div>  
                            </div>
                            {{ Form::close() }}
                        </div>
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
            $("#reset-comment").click(function () {
                $("#reply-comment-area").val("");
            });
        });
    </script>
    @endsection