@extends ('frontend.layouts.app')

@section ('title', ('Signer Create'))

@section('content')

<div class="" style="min-height:350px;">
    <div class="">
        <div class="jumbotron" id="mydocument-box">
            <div class="container">
                <div class="col-md-12 col-md-offset-2 col-sm-12">
                    <h4>Add New Signers</h4>

                    {{ Form::open(['route' => 'frontend.signer.store', 'method'=>'post', 'class' => 'form-horizontal']) }}
                    <div id="usersignup-form">
                        <div class="form-group">
                            <label for="inputEmail3" class="col-sm-3 control-label">Name</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" data-rule-required="true" placeholder="Please enter the name" data-rule-minlength="2" id="name" name="name" aria-required="true" required="required">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="inputEmail3" class="col-sm-3 control-label">Email</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" placeholder="Please enter email" id="email" name="email" aria-required="true" required="required">
                                <div id="emailInfo" align="left"></div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-sm-offset-3 col-sm-9">
                                <input type="submit" class="btn btn-default" name="submit" id="inputbutton" value="Submit">
                                <input type="reset" class="btn btn-default" id="inputbutton" value="Reset">
                                <a href="my-partners.php"><button type="button" id="inputbutton" class="btn btn-default">Cancel</button></a>
                            </div>
                        </div>
                    </div>
                    {{ Form::close() }}
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('after-scripts')

<script>
    $(document).ready(function () {



</script>
@endsection